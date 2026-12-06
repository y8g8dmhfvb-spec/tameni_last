<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusher JS Compatibility Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8 text-slate-800 font-sans">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl p-6 shadow-md border border-slate-200">
        <h1 class="text-xl font-bold text-sky-900 mb-2">📡 اختبار مكتبة Pusher JS المدمجة</h1>
        <p class="text-xs text-slate-500 mb-4">التحقق من صحة مفاتيح Pusher والتوافق مع Reverb</p>
        
        <div class="space-y-3 text-xs font-mono bg-slate-50 p-4 rounded-xl border border-slate-200">
            <p><strong>App Key:</strong> {{ config('broadcasting.connections.pusher.key', 'N/A') }}</p>
            <p><strong>Cluster:</strong> {{ config('broadcasting.connections.pusher.options.cluster', 'mt1') }}</p>
            <p><strong>Driver:</strong> {{ config('broadcasting.default') }}</p>
        </div>

        <div class="mt-4 pt-4 border-t flex justify-between">
            <a href="{{ route('realtime-forms') }}" class="px-4 py-2 bg-sky-700 text-white text-xs font-bold rounded-lg">صفحة النماذج التفاعلية</a>
            <a href="{{ route('welcome') }}" class="px-4 py-2 bg-slate-200 text-slate-700 text-xs font-bold rounded-lg">الرئيسية</a>
        </div>
    </div>
</body>
</html>
