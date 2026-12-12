{{--
    Shared waiting screen for steps 7 and 11.

    Primary transport: Server-Sent Events from GET /client-events/{client_id}
    (route client.decisionStream). The server pushes each operator decision as
    soon as it is stored, with `id: <seq>`; decisions are applied strictly in seq
    order, duplicates and stale answers are ignored, and the browser resumes from
    the last seq after a dropped connection (Last-Event-ID / ?after=).

    Fallback: if EventSource is missing or the stream keeps failing (proxy
    buffering, HTTP error), the page falls back to polling GET /getEndPoint/{client_id}
    every 5 seconds, which also explains 403/404/429 to the user.

    Status values (same for both transports):
      1 -> admin moved the client on: submit the hidden step form once.
      2 -> card rejected (verified_visa == -1): show a message, then go back to step 5.
      3 -> operator redirect: open redirect_url (any step page the operator chose).
      4 -> blocked: leave the flow (HTTP 423 from the polling endpoint means the same).
      0 -> still waiting.

    Expects: $client, and the page to contain #form, .loading-card,
    .spinner-wrapper and .loading-text.
--}}
@php(app()->instance('client.wait_listener', true))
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
        var POLL_INTERVAL_MS = 5000; // fallback only: between polling requests
        var REQUEST_TIMEOUT_MS = 10000; // single AJAX request
        var MAX_WAIT_MS = 5 * 60 * 1000; // overall wait before showing a timeout message (5 minutes)
        var MAX_CONSECUTIVE_ERRORS = 6; // polling: ~30s of failed requests in a row
        var MAX_STREAM_FAILURES = 3; // SSE: reconnects in a row without a successful open
        var RATE_LIMIT_DELAY_MS = 15000; // wait longer after HTTP 429

        var statusUrl = @json(route('client.getEndPointAjax', $client->id));
        var streamUrl = @json(route('client.decisionStream', $client->id));
        var rejectedUrl = @json(route('stepFiveView', ['id' => $client->id, 'national_number' => $client->national_number]));

        var startedAt = Date.now();
        var consecutiveErrors = 0;
        var timer = null;
        var deadlineTimer = null;
        var inFlight = false;
        var stopped = false;
        var finished = false; // form submitted or redirect started: never act again
        var pausedByPageHide = false; // page left (pagehide): resume only if restored from bfcache
        var currentXhr = null;
        var needsReload = false; // 403/404: retry must reload the page, not just resume

        var mode = (typeof window.EventSource === 'function') ? 'stream' : 'poll';
        var source = null;
        var streamFailures = 0;
        var lastSeq = null; // highest decision seq applied; null until the first snapshot/answer
        var applied = []; // seqs applied, in order (diagnostics / E2E only)

        // Exposed for diagnostics and end-to-end tests only.
        window.__waitDecisions = {
            mode: function() { return mode; },
            lastSeq: function() { return lastSeq; },
            applied: function() { return applied.slice(); }
        };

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

        function closeStream() {
            if (source) {
                source.close();
                source = null;
            }
        }

        function stop() {
            stopped = true;
            clearTimeout(timer);
            timer = null;
            clearTimeout(deadlineTimer);
            deadlineTimer = null;
            closeStream();
        }

        // The flow is over (approved, rejected or the form was submitted): stop for good.
        function finish() {
            finished = true;
            stop();
            abortInFlight();
        }

        function abortInFlight() {
            if (currentXhr && inFlight) {
                var xhr = currentXhr;
                currentXhr = null;
                xhr.abort();
            }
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

        /**
         * Apply one answer from either transport. Decisions are applied in seq order:
         * anything at or below the last applied seq is a duplicate or stale and is ignored.
         * The first non-zero status ends the flow, so a later decision can never undo
         * an earlier one the customer already acted on.
         */
        function applyStatus(status, seq, data) {
            if (finished || stopped) return;
            if (typeof seq === 'number' && !isNaN(seq)) {
                if (lastSeq !== null && seq < lastSeq) return; // stale (older than what we applied)
                if (seq !== lastSeq) applied.push(seq);
                lastSeq = seq;
            }
            $('wait-feedback').hidden = true;
            if (status === 1) return onApproved();
            if (status === 2) return onRejected();
            if (status === 3) return onRedirect(data && data.redirect_url);
            if (status === 4) return onBlocked(data && data.redirect_url);
        }

        // ── Server-Sent Events (primary) ─────────────────────────────────

        function streamUrlWithCursor() {
            if (lastSeq === null) return streamUrl;
            return streamUrl + (streamUrl.indexOf('?') === -1 ? '?' : '&') + 'after=' + encodeURIComponent(lastSeq);
        }

        function parseEvent(event) {
            try {
                return JSON.parse(event.data);
            } catch (e) {
                return null;
            }
        }

        function openStream() {
            if (stopped || finished || source) return;
            var es;
            try {
                es = source = new EventSource(streamUrlWithCursor(), { withCredentials: true });
            } catch (e) {
                return fallBackToPolling();
            }

            es.addEventListener('open', function() {
                if (source !== es) return;
                streamFailures = 0;
                consecutiveErrors = 0;
                $('wait-feedback').hidden = true;
            });

            es.addEventListener('snapshot', function(event) {
                if (source !== es) return;
                var data = parseEvent(event);
                if (!data) return;
                applyStatus(parseInt(data.status, 10), parseInt(data.seq, 10), data);
            });

            es.addEventListener('decision', function(event) {
                if (source !== es) return;
                var data = parseEvent(event);
                if (!data) return;
                var seq = parseInt(data.seq, 10);
                if (lastSeq !== null && seq <= lastSeq) return; // replayed duplicate
                applyStatus(parseInt(data.status, 10), seq, data);
            });

            es.addEventListener('error', function() {
                if (source !== es || finished || stopped) return;
                if (es.readyState === EventSource.CLOSED) {
                    // HTTP error or wrong content type: the browser will not retry.
                    closeStream();
                    return fallBackToPolling();
                }
                // CONNECTING: normal end of a stream window or a network blip; the
                // browser reconnects with Last-Event-ID. Give up after repeated failures.
                streamFailures++;
                if (streamFailures >= MAX_STREAM_FAILURES) {
                    closeStream();
                    fallBackToPolling();
                }
            });
        }

        function fallBackToPolling() {
            if (finished || stopped) return;
            mode = 'poll';
            poll();
        }

        // ── Polling (fallback) ───────────────────────────────────────────

        function schedule(delay) {
            if (stopped || finished) return;
            clearTimeout(timer);
            timer = setTimeout(poll, delay);
        }

        function poll() {
            if (stopped || finished || inFlight) return;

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
                    var status = data ? parseInt(data.status, 10) : 0;
                    var seq = data && data.seq !== undefined ? parseInt(data.seq, 10) : NaN;
                    applyStatus(status, seq, data);
                    if (!finished) schedule(POLL_INTERVAL_MS);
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

                    consecutiveErrors++;
                    if (consecutiveErrors >= MAX_CONSECUTIVE_ERRORS) {
                        return onFatal('تعذّر الاتصال بالخادم. تحقق من اتصالك بالإنترنت ثم اضغط "إعادة المحاولة".');
                    }

                    showMessage('الاتصال غير مستقر، نحاول مجدداً...', {
                        keepSpinner: true
                    });
                    schedule(xhr.status === 429 ? RATE_LIMIT_DELAY_MS : POLL_INTERVAL_MS);
                })
                .always(function() {
                    if (currentXhr === xhr) currentXhr = null;
                    inFlight = false;
                });
        }

        // ── Lifecycle ────────────────────────────────────────────────────

        function start() {
            armDeadline();
            if (mode === 'stream') openStream();
            else poll();
        }

        function restart(resetClock) {
            if (finished) return;
            if (resetClock) startedAt = Date.now();
            consecutiveErrors = 0;
            streamFailures = 0;
            stopped = false;
            setWaitingUi('جاري المعالجة يرجى الانتظار...');
            start();
        }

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

            // Phones suspend background tabs; resync right away when the user comes back.
            document.addEventListener('visibilitychange', function() {
                if (document.visibilityState !== 'visible' || stopped || finished) return;
                if (mode === 'stream') {
                    if (!source || source.readyState === EventSource.CLOSED) {
                        closeStream();
                        openStream();
                    }
                } else if (!inFlight) {
                    clearTimeout(timer);
                    poll();
                }
            });

            // Submitting the step form (by this script or any other way) ends the flow.
            var form = $('form');
            if (form) {
                form.addEventListener('submit', function() {
                    finish();
                });
            }

            // Leaving the page: close the stream / stop the timer and cancel the request in flight.
            window.addEventListener('pagehide', function() {
                if (finished || stopped) return;
                pausedByPageHide = true;
                stop();
                abortInFlight();
            });

            // Back/forward cache restore: resume from the last applied seq if the flow has not ended.
            window.addEventListener('pageshow', function(event) {
                if (!event.persisted || !pausedByPageHide || finished) return;
                pausedByPageHide = false;
                inFlight = false;
                restart(false);
            });

            start();
        });
    })();
</script>
