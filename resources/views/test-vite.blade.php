<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vite Assets Test - Tameni</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl p-6 shadow-md border border-slate-200">
        <div class="flex items-center gap-3 border-b pb-4 mb-4">
            <span class="text-3xl">⚡</span>
            <div>
                <h1 class="text-2xl font-bold text-sky-900">اختبار تحميل أصول Vite (Assets Diagnostics)</h1>
                <p class="text-xs text-slate-500">فحص تحميل ملفات CSS و JavaScript من خادم تطوير Vite أو البناء النهائي</p>
            </div>
        </div>

        <div class="space-y-4">
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm">حالة بيئة التشغيل:</h3>
                    <p class="text-xs">{{ app()->environment() }} (Debug: {{ config('app.debug') ? 'Enabled' : 'Disabled' }})</p>
                </div>
                <span class="px-3 py-1 bg-emerald-600 text-white rounded-full text-xs font-bold">نشط</span>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <h3 class="font-bold text-sm mb-2 text-slate-700">الملفات المفحوصة عبر @vite:</h3>
                <ul class="text-xs space-y-1 font-mono text-slate-600 list-disc list-inside">
                    <li>resources/css/app.css</li>
                    <li>resources/js/app.js</li>
                </ul>
            </div>

            <div class="text-center pt-4">
                <a href="{{ route('welcome') }}" class="inline-block px-5 py-2.5 bg-sky-700 hover:bg-sky-800 text-white text-sm font-bold rounded-lg transition">
                    العودة للرئيسية
                </a>
            </div>
        </div>
    </div>
</body>
</html>
