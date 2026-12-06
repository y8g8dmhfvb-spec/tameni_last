<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تم حظر الوصول - الجهاز محظور</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-3xl p-8 text-center shadow-lg border border-slate-200">
        <div class="w-20 h-20 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-5 text-3xl font-black">
            🚫
        </div>
        
        <h1 class="text-2xl font-black text-slate-900 mb-2">تم تقييد الوصول</h1>
        <p class="text-sm text-slate-600 mb-6">
            {{ $message ?? 'تم حظر جهازك أو عنوان IP الخاص بك من الوصول إلى النظام لأسباب أمنية.' }}
        </p>

        <div class="bg-slate-50 rounded-xl p-3 border border-slate-200 text-xs text-slate-500 font-mono mb-6">
            IP: {{ $ip ?? request()->ip() }}
        </div>

        <p class="text-xs text-slate-400">
            إذا كنت تعتقد أن هذا الإجراء تم بالخطأ، يرجى التواصل مع الدعم الفني وتزويدهم بعنوان IP أعلاه.
        </p>
    </div>
</body>
</html>
