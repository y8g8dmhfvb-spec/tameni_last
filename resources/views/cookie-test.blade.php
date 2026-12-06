<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فحص ملفات تعريف الارتباط (Cookie Diagnostics)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl p-6 shadow-md border border-slate-200 space-y-4">
        <h1 class="text-xl font-bold text-sky-900">🍪 فحص ملفات تعريف الارتباط (Cookie Inspector)</h1>
        <p class="text-xs text-slate-500">فحص الكوكيز الحالية في الطلب (بما في ذلك visitor_sid ومعرف الجلسة)</p>

        <div class="bg-slate-50 rounded-xl p-4 border border-slate-200">
            <h2 class="text-xs font-bold text-slate-700 mb-2">الكوكيز المقروءة في هذا الطلب:</h2>
            <div class="space-y-1 text-xs font-mono">
                @forelse(request()->cookies->all() as $name => $value)
                    <div class="flex justify-between py-1 border-b border-slate-200">
                        <span class="font-bold text-sky-800">{{ $name }}</span>
                        <span class="text-slate-600 truncate max-w-md">{{ is_string($value) ? Str::limit($value, 40) : json_encode($value) }}</span>
                    </div>
                @empty
                    <p class="text-slate-400">لا توجد ملفات كوكيز مسجلة حالياً.</p>
                @endforelse
            </div>
        </div>

        <div class="text-center pt-2">
            <a href="{{ route('welcome') }}" class="px-5 py-2 bg-sky-700 text-white rounded-lg text-xs font-bold">العودة للرئيسية</a>
        </div>
    </div>
</body>
</html>
