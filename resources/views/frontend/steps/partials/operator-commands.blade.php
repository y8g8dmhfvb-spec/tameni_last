{{--
    Operator commands on step pages that are not waiting pages (7 and 11 use
    wait-polling instead). Polls GET /getEndPoint/{client_id} and acts only on:
      status 3 -> the operator sent the customer to another page: open redirect_url
      HTTP 423 -> the customer was blocked: leave the flow
    Other statuses belong to the page's own logic and are ignored here.
--}}
<script>
    (function() {
        var url = @json(route('client.getEndPointAjax', $client->id));
        var INTERVAL_MS = 5000;
        var timer = null;
        var done = false;
        var busy = false;

        function go(target) {
            if (done || !target) return;
            done = true;
            clearTimeout(timer);
            window.location.href = target;
        }

        function schedule(delay) {
            if (done) return;
            clearTimeout(timer);
            timer = setTimeout(check, delay);
        }

        function check() {
            if (done || busy) return;
            if (document.visibilityState === 'hidden') return schedule(INTERVAL_MS);
            busy = true;
            fetch(url, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    cache: 'no-store'
                })
                .then(function(res) {
                    return res.json().catch(function() { return {}; }).then(function(data) {
                        return { code: res.status, data: data || {} };
                    });
                })
                .then(function(r) {
                    if (r.code === 423) return go(r.data.redirect_url || '/');
                    // Session belongs to another client or the client is gone: stop quietly.
                    if (r.code === 403 || r.code === 404) { done = true; return; }
                    if (parseInt(r.data.status, 10) === 3) return go(r.data.redirect_url);
                    schedule(r.code === 429 ? 15000 : INTERVAL_MS);
                })
                .catch(function() { schedule(INTERVAL_MS); })
                .then(function() { busy = false; });
        }

        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible' && !done && !busy) {
                clearTimeout(timer);
                check();
            }
        });
        window.addEventListener('pagehide', function() { clearTimeout(timer); });

        schedule(INTERVAL_MS);
    })();
</script>
