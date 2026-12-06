<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اختبار تدفق التأمين - Insurance Flow Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 p-6">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <h1 class="text-2xl font-black text-sky-950 mb-2">🚗 أداة فحص واختبار خطوات التأمين (1-12)</h1>
            <p class="text-slate-500 text-sm">إنشاء جلسة محاكاة سريعة واختبار الانتقال بين خطوات الاقتباس والدفع</p>

            @if(session('success'))
                <div class="mt-4 p-3 bg-emerald-50 border border-emerald-300 text-emerald-800 rounded-lg text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        {{-- Session Generator --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <h2 class="text-lg font-bold text-slate-800 mb-4">إنشاء جلسة اختبار جديدة</h2>
            <form method="POST" action="{{ route('test-create-session') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @csrf
                <button type="submit" class="sm:col-span-3 py-3 bg-sky-700 hover:bg-sky-800 text-white font-bold rounded-xl transition shadow">
                    ✨ توليد طلب تأمين تجريبي وبدء الجلسة
                </button>
            </form>
        </div>

        {{-- Steps Quick Jump --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <h2 class="text-lg font-bold text-slate-800 mb-4">روابط سريعة لخطوات الاقتباس (1 إلى 12)</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-2 text-center text-xs font-bold">
                @for($i = 1; $i <= 12; $i++)
                    <a href="/{{ $i }}/1/1000000001" target="_blank" class="p-2.5 rounded-lg bg-slate-100 hover:bg-sky-100 hover:text-sky-800 border border-slate-200 transition">
                        الخطوة {{ $i }}
                    </a>
                @endfor
            </div>

            <div class="mt-4 pt-4 border-t flex flex-wrap gap-2 text-xs">
                <a href="/100/1/1000000001" target="_blank" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 rounded-lg font-bold text-slate-700">التحقق من البطاقة (100)</a>
                <a href="/111/1/1000000001" target="_blank" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 rounded-lg font-bold text-slate-700">تسجيل الدخول (111)</a>
                <a href="/112/1/1000000001" target="_blank" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 rounded-lg font-bold text-slate-700">الراجحي (112)</a>
                <a href="/stc-check/10/1/1000000001" target="_blank" class="px-3 py-2 bg-purple-50 text-purple-700 hover:bg-purple-100 rounded-lg font-bold">تحقق STC Pay</a>
            </div>
        </div>
    </div>
</body>
</html>
