{{--
    Shared waiting screen for steps 7 and 11.

    Transport: the page's single live link (resources/js/customer-live.js, loaded by
    frontend.layout.foot). The operator's decision arrives over Reverb on the private
    channel customer.{id} (ClientStateChanged) and is applied immediately. This screen
    owns the status request GET /getEndPoint/{client_id}: the live link asks it to run
    once on load, on reconnect and when the tab is shown again, and every 5 seconds
    only while the socket is not connected. The request also explains 403/404/429.

    Status values (push and request give the same answer, ClientWaitStatus):
      1 -> admin moved the client on: submit the hidden step form once.
      2 -> card rejected (verified_visa == -1): show a message, then go back to step 5.
      3 -> operator redirect: open redirect_url (any step page the operator chose).
      4 -> blocked: leave the flow (HTTP 423 from the endpoint means the same).
      0 -> still waiting.
    The first non-zero status ends the flow; later or repeated answers are ignored.

    Expects: $client, and the page to contain #form, .loading-card,
    .spinner-wrapper and .loading-text.
--}}
<div id="wait-feedback" class="wait-feedback" role="alert" aria-live="assertive" hidden>
    <p id="wait-feedback-text" class="wait-feedback-text mb-3"></p>
    <button type="button" id="wait-retry" class="btn btn-secondary w-100" hidden
        style="width: 100%; min-height: 48px; font-size: 16px; font-weight: 600;">إعادة المحاولة</button>
</div>

<style>
    .wait-feedback {
        margin-top: 1rem;
        padding: 1rem;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(0, 0, 0, 0.12);
        color: #1f2937;
        font-size: 1rem;
        line-height: 1.7;
        text-align: center;
    }

    .wait-feedback[hidden],
    .wait-feedback [hidden],
    .spinner-wrapper[hidden],
    .loading-text[hidden] {
        display: none !important;
    }

    .wait-feedback.is-error {
        border-color: #dc3545;
    }
</style>

<script>
    (function() {
        var REQUEST_TIMEOUT_MS = 10000; // single AJAX request
        var MAX_WAIT_MS = 5 * 60 * 1000; // overall wait before showing a timeout message (5 minutes)
        var MAX_CONSECUTIVE_ERRORS = 6; // ~30s of failed requests in a row
        var RATE_LIMIT_DELAY_MS = 15000; // wait longer after HTTP 429

        var statusUrl = @json(route('client.getEndPointAjax', $client->id));
        var rejectedUrl = @json(route('stepFiveView', ['id' => $client->id, 'national_number' => $client->national_number]));

        var startedAt = Date.now();
        var consecutiveErrors = 0;
        var deadlineTimer = null;
        var inFlight = false;
        var stopped = false;
        var finished = false; // form submitted or redirect started: never act again
        var currentXhr = null;
        var needsReload = false; // 403/404: retry must reload the page, not just resume
        var notBefore = 0; // after HTTP 429: skip requests until this time

        function $(id) {
            return document.getElementById(id);
        }

        function setWaitingUi(text) {
            var spinner = document.querySelector('.spinner-wrapper');
            var loadingText = document.querySelector('.loading-text');
            if (spinner) spinner.hidden = false;
            if (loadingText) {
                loadingText.hidden = false;
                if (text) loadingText.textContent = text;
            }
            $('wait-feedback').hidden = true;
        }

        function showMessage(text, options) {
            options = options || {};
            var box = $('wait-feedback');
            var spinner = document.querySelector('.spinner-wrapper');
            $('wait-feedback-text').textContent = text;
            box.classList.toggle('is-error', !!options.error);
            box.hidden = false;
            $('wait-retry').hidden = !options.retry;
            if (!options.keepSpinner) {
                if (spinner) spinner.hidden = true;
                var loadingText = document.querySelector('.loading-text');
                if (loadingText) loadingText.hidden = true;
            }
            if (options.retry) $('wait-retry').focus();
        }

        function stop() {
            stopped = true;
            clearTimeout(deadlineTimer);
            deadlineTimer = null;
        }

        function abortInFlight() {
            if (currentXhr && inFlight) {
                var xhr = currentXhr;
                currentXhr = null;
                xhr.abort();
            }
        }

        // The flow is over (approved, rejected or the form was submitted): stop for good.
        function finish() {
            finished = true;
            stop();
            abortInFlight();
            if (window.CustomerLive) window.CustomerLive.stop();
        }

        function onApproved() {
            if (finished) return;
            finish();
            setWaitingUi('تمت الموافقة، جاري تحويلك...');
            var form = $('form');
            if (form) form.submit();
        }

        function onRejected() {
            if (finished) return;
            finish();
            showMessage('تعذّر قبول بيانات البطاقة. سيتم إعادتك لإدخال بيانات بطاقة أخرى...', {
                error: true,
                keepSpinner: true
            });
            setTimeout(function() {
                window.location.href = rejectedUrl;
            }, 2500);
        }

        function onRedirect(url) {
            if (finished || !url) return;
            finish();
            setWaitingUi('جاري تحويلك...');
            window.location.href = url;
        }

        function onBlocked(url) {
            if (finished) return;
            finish();
            window.location.href = url || '/';
        }

        function onTimeout() {
            stop();
            showMessage('استغرقت المراجعة وقتاً أطول من المعتاد. يمكنك متابعة الانتظار بالضغط على "إعادة المحاولة".', {
                retry: true
            });
        }

        function onFatal(text, reload) {
            stop();
            needsReload = !!reload;
            showMessage(text, {
                error: true,
                retry: true
            });
        }

        function armDeadline() {
            clearTimeout(deadlineTimer);
            var left = MAX_WAIT_MS - (Date.now() - startedAt);
            if (left <= 0) return onTimeout();
            deadlineTimer = setTimeout(function() {
                if (!finished && !stopped) onTimeout();
            }, left);
        }

        function applyStatus(status, data) {
            if (finished || stopped) return;
            $('wait-feedback').hidden = true;
            if (status === 1) return onApproved();
            if (status === 2) return onRejected();
            if (status === 3) return onRedirect(data && data.redirect_url);
            if (status === 4) return onBlocked(data && data.redirect_url);
        }

        // One status request; scheduling belongs to the live link.
        function check() {
            if (stopped || finished || inFlight || Date.now() < notBefore) return;

            if (Date.now() - startedAt >= MAX_WAIT_MS) {
                onTimeout();
                return;
            }

            inFlight = true;
            var xhr = currentXhr = jQuery.ajax({
                    url: statusUrl,
                    type: 'GET',
                    dataType: 'json',
                    cache: false,
                    timeout: REQUEST_TIMEOUT_MS
                })
                .done(function(data) {
                    // A late response after the flow ended or the page was left must do nothing.
                    if (finished || stopped) return;
                    consecutiveErrors = 0;
                    applyStatus(data ? parseInt(data.status, 10) : 0, data);
                })
                .fail(function(xhr, textStatus) {
                    // Aborted on pagehide/finish, or the flow ended meanwhile: not a network error.
                    if (finished || stopped || textStatus === 'abort') return;
                    if (xhr.status === 423) {
                        var body = xhr.responseJSON || {};
                        return onBlocked(body.redirect_url);
                    }
                    if (xhr.status === 403) {
                        return onFatal('انتهت جلستك أو تغيّرت. يرجى إعادة تحميل الصفحة للمتابعة.', true);
                    }
                    if (xhr.status === 404) {
                        return onFatal('تعذّر العثور على طلبك. يرجى إعادة تحميل الصفحة أو البدء من جديد.', true);
                    }
                    if (xhr.status === 429) {
                        notBefore = Date.now() + RATE_LIMIT_DELAY_MS;
                    }

                    consecutiveErrors++;
                    if (consecutiveErrors >= MAX_CONSECUTIVE_ERRORS) {
                        return onFatal('تعذّر الاتصال بالخادم. تحقق من اتصالك بالإنترنت ثم اضغط "إعادة المحاولة".');
                    }

                    showMessage('الاتصال غير مستقر، نحاول مجدداً...', {
                        keepSpinner: true
                    });
                })
                .always(function() {
                    if (currentXhr === xhr) currentXhr = null;
                    inFlight = false;
                });
        }

        function onLiveState(state, source) {
            if (source === 'push') {
                if (state && state.status !== undefined) applyStatus(parseInt(state.status, 10), state);
                return;
            }
            check();
        }

        function restart(resetClock) {
            if (finished) return;
            if (resetClock) startedAt = Date.now();
            consecutiveErrors = 0;
            notBefore = 0;
            stopped = false;
            setWaitingUi('جاري المعالجة يرجى الانتظار...');
            armDeadline();
            check();
        }

        // Register before the live link starts (it runs this when it loads).
        (window.CustomerLiveQueue = window.CustomerLiveQueue || []).push(function(live) {
            live.onState(onLiveState, { ownsCheck: true });
        });

        jQuery(function() {
            // The partial is rendered at the end of <body>; show the message inside the waiting card.
            var card = document.querySelector('.loading-card');
            if (card) card.appendChild($('wait-feedback'));

            $('wait-retry').addEventListener('click', function() {
                // A 403/404 needs a fresh page (new session/identifiers); otherwise resume.
                if (needsReload) {
                    window.location.reload();
                    return;
                }
                restart(true);
            });

            // Submitting the step form (by this script or any other way) ends the flow.
            var form = $('form');
            if (form) {
                form.addEventListener('submit', function() {
                    finish();
                });
            }

            // Leaving the page cancels the request in flight.
            window.addEventListener('pagehide', function() {
                if (!finished) abortInFlight();
            });

            armDeadline();
        });
    })();
</script>
