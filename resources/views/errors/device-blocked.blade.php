<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تم تقييد الوصول</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-lg w-full bg-slate-800/90 border border-slate-700/80 rounded-3xl p-8 sm:p-10 text-center shadow-2xl backdrop-blur-md relative overflow-hidden">
        <!-- Top accent decoration -->
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-rose-500 via-amber-500 to-rose-500"></div>

        <!-- Warning Icon -->
        <div class="w-20 h-20 bg-rose-500/10 border border-rose-500/20 text-rose-500 rounded-3xl flex items-center justify-center mx-auto mb-6 text-3xl shadow-inner">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>

        <h1 class="text-2xl sm:text-3xl font-black text-white mb-3">
            @if(($reason ?? '') === 'country_not_allowed')
                الوصول غير متاح في منطقتك
            @elseif(($reason ?? '') === 'mobile_only')
                الوصول عبر الهواتف المحمولة فقط
            @else
                تم تقييد الوصول إلى النظام
            @endif
        </h1>

        <p class="text-slate-300 text-sm sm:text-base leading-relaxed mb-6 font-medium">
            {{ $message ?? 'تم حظر جهازك أو موقعك الجغرافي من الوصول إلى هذه الخدمة لأسباب أمنية وتنظيمية.' }}
        </p>

        <!-- Technical details badge -->
        <div class="bg-slate-900/80 rounded-2xl p-4 border border-slate-700/60 text-xs text-slate-400 font-mono mb-6 space-y-1.5 text-right">
            <div class="flex justify-between items-center py-0.5 border-b border-slate-800">
                <span class="text-slate-400 font-sans">عنوان الاتصال (IP):</span>
                <span class="text-emerald-400 font-bold dir-ltr">{{ $ip ?? request()->ip() }}</span>
            </div>
            @if(!empty($country_code))
                <div class="flex justify-between items-center py-0.5 border-b border-slate-800">
                    <span class="text-slate-400 font-sans">المنطقة الجغرافية:</span>
                    <span class="text-amber-400 font-bold uppercase">{{ $country_code }}</span>
                </div>
            @endif
            <div class="flex justify-between items-center py-0.5">
                <span class="text-slate-400 font-sans">سبب التقييد:</span>
                <span class="text-rose-400 font-bold font-sans">
                    @if(($reason ?? '') === 'country_not_allowed')
                        خارج النطاق الجغرافي المصرح به
                    @elseif(($reason ?? '') === 'mobile_only')
                        يتطلب هاتف ذكي
                    @else
                        حظر أمني
                    @endif
                </span>
            </div>
        </div>

        <!-- Temporary block countdown if applicable -->
        @if(!empty($is_temporary) && ($remaining_seconds ?? 0) > 0)
            <div id="countdown-container" class="bg-amber-500/10 border border-amber-500/20 rounded-2xl p-4 mb-6">
                <p class="text-xs text-amber-300 mb-1 font-semibold">حظر إداري مؤقت</p>
                <div class="text-lg font-black text-amber-400 flex items-center justify-center gap-1">
                    <span>إعادة المحاولة التلقائية بعد:</span>
                    <span id="countdown-timer" class="font-mono text-xl">{{ $remaining_seconds }}</span>
                    <span>ثانية</span>
                </div>
            </div>
        @endif

        <div class="space-y-3">
            <button onclick="retryAccess()" class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold text-sm transition-all shadow-lg shadow-indigo-600/30 active:scale-[0.99]">
                إعادة المحاولة
            </button>
            <p class="text-xs text-slate-500 leading-normal">
                إذا كنت تعتقد أن هذا الإجراء تم بالخطأ، يرجى تزويد الدعم الفني بالبيانات الموضحة أعلاه.
            </p>
        </div>
    </div>

    <script>
        function deleteCookie(name) {
            document.cookie = name + '=; path=/; expires=Thu, 01 Jan 1970 00:00:01 GMT; SameSite=Lax';
        }

        function retryAccess() {
            // Clear temporary block cookies
            deleteCookie('salama_user_blocked');
            deleteCookie('salama_user_blocked_message');
            deleteCookie('salama_user_blocked_reason');
            deleteCookie('salama_user_blocked_at');
            deleteCookie('bcare_user_blocked');
            deleteCookie('bcare_user_blocked_message');
            deleteCookie('bcare_user_blocked_reason');
            deleteCookie('bcare_user_blocked_at');

            window.location.reload();
        }

        // Countdown timer for temporary blocks
        const timerElem = document.getElementById('countdown-timer');
        if (timerElem) {
            let seconds = parseInt(timerElem.innerText, 10) || 120;
            const interval = setInterval(function () {
                seconds--;
                if (seconds <= 0) {
                    clearInterval(interval);
                    retryAccess();
                } else {
                    timerElem.innerText = seconds;
                }
            }, 1000);
        }
    </script>
</body>
</html>
