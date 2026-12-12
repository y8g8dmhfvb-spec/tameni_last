<?php

return [
    // How long one SSE connection stays open before the server ends it and the
    // browser reconnects (EventSource does this by itself, resuming from Last-Event-ID).
    // Keep it below the PHP max_execution_time and any proxy read timeout.
    'stream_seconds' => (int) env('CLIENT_EVENTS_STREAM_SECONDS', 25),

    // How often the open connection checks the decision log for new rows.
    'check_interval_ms' => (int) env('CLIENT_EVENTS_CHECK_INTERVAL_MS', 500),

    // Comment line sent when idle so proxies do not drop the connection.
    'heartbeat_seconds' => (int) env('CLIENT_EVENTS_HEARTBEAT_SECONDS', 15),

    // Browser reconnect delay sent in the `retry:` field.
    'retry_ms' => (int) env('CLIENT_EVENTS_RETRY_MS', 2000),
];
