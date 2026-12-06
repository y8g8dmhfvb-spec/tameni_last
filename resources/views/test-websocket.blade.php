<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>اختبار Reverb WebSocket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 p-6">
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <h1 class="text-2xl font-bold text-slate-900 mb-1">🔌 فحص خادم البث Reverb</h1>
            <p class="text-xs text-slate-500">فحص حالة الاتصال بقنوات dashboard و admin.live و client</p>
            
            <div id="ws-status" class="mt-4 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm font-semibold flex items-center gap-3">
                <span class="w-3 h-3 rounded-full bg-amber-500 animate-pulse"></span>
                <span>جارٍ فحص الاتصال بالخادم...</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-sm font-bold text-slate-800">الأحداث المستقبلة:</h2>
                <a href="{{ route('send-test-event') }}" target="_blank" class="text-xs bg-sky-700 text-white px-3 py-1.5 rounded-lg hover:bg-sky-800 font-bold">إرسال حدث تجريبي</a>
            </div>
            <div id="log-box" class="bg-slate-900 text-emerald-400 font-mono text-xs p-4 rounded-xl min-h-[220px] max-h-[350px] overflow-auto">
                > تم تحميل الأداة، في انتظار الاتصال...
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/pusher-js@8.3.0/dist/web/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>
    <script>
        const statusBox = document.getElementById('ws-status');
        const logBox = document.getElementById('log-box');

        function log(msg) {
            logBox.innerHTML += `\n> [${new Date().toLocaleTimeString('ar-SA')}] ${msg}`;
            logBox.scrollTop = logBox.scrollHeight;
        }

        try {
            window.Echo = new Echo({
                broadcaster: 'reverb',
                key: '{{ config("broadcasting.connections.reverb.key") }}',
                wsHost: '{{ config("broadcasting.connections.reverb.host") }}',
                wsPort: {{ config("broadcasting.connections.reverb.port") ?? 8080 }},
                wssPort: {{ config("broadcasting.connections.reverb.port") ?? 8080 }},
                forceTLS: false,
                enabledTransports: ['ws', 'wss']
            });

            window.Echo.connector.pusher.connection.bind('connected', () => {
                statusBox.className = 'mt-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-3';
                statusBox.innerHTML = '<span class="w-3 h-3 rounded-full bg-emerald-500"></span><span>متصل بنجاح بخادم WebSocket ✅</span>';
                log('تم الاتصال بنجاح بالخادم');
            });

            window.Echo.connector.pusher.connection.bind('disconnected', () => {
                statusBox.className = 'mt-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold flex items-center gap-3';
                statusBox.innerHTML = '<span class="w-3 h-3 rounded-full bg-rose-500"></span><span>انقطع الاتصال بخادم WebSocket ❌</span>';
                log('انقطع الاتصال');
            });

            window.Echo.channel('dashboard')
                .listen('.dashboard.updated', (e) => {
                    log('حدث جديد على dashboard: ' + JSON.stringify(e));
                });
        } catch(e) {
            log('استثناء في التهيئة: ' + e.message);
        }
    </script>
</body>
</html>
