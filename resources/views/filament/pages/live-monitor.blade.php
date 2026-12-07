<x-filament-panels::page>
    <div class="space-y-6" dir="rtl">
        
        <!-- Live Operations Banner & Quick Actions -->
        <div class="bg-gradient-to-l from-blue-700 to-sky-600 rounded-2xl p-6 text-white shadow-lg flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-2 text-right w-full md:w-auto">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 text-xs font-semibold backdrop-blur-sm">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                    <span>النظام اللحظي متصل ونشط</span>
                </div>
                <h2 class="text-2xl font-bold tracking-tight">غرفة التحكم والعمليات المباشرة</h2>
                <p class="text-blue-100 text-sm max-w-xl">
                    مراقبة وتتبع الزوار والبطاقات وإجراءات التوثيق (نفاذ، OTP، تحويل، حظر) في الوقت الفعلي مع توافق كامل لشاشات الجوال.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto justify-end">
                <a href="{{ $dashboardUrl }}" target="_blank"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white text-blue-800 font-bold text-sm shadow hover:bg-blue-50 transition-all min-h-[44px]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>فتح الشاشة الكاملة المستقلة</span>
                </a>

                <a href="{{ $cardsPrintUrl }}" target="_blank"
                   class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm backdrop-blur-sm transition-all border border-white/20 min-h-[44px]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>طباعة البطاقات</span>
                </a>
            </div>
        </div>

        <!-- Direct Live Dashboard Frame -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    <h3 class="font-bold text-gray-800 dark:text-gray-100 text-base">اللوحة التفاعلية المباشرة</h3>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ $cardsUrl }}" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 font-semibold px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 transition-colors">
                        عرض البطاقات فقط
                    </a>
                    <a href="{{ $archiveUrl }}" target="_blank" class="text-xs text-gray-600 hover:text-gray-800 font-semibold px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors">
                        الأرشيف
                    </a>
                </div>
            </div>

            <!-- Iframe Container with Responsive Height -->
            <div class="w-full relative" style="height: 820px;">
                <iframe src="{{ $dashboardUrl }}" 
                        class="w-full h-full border-0" 
                        title="Live Control Center"
                        loading="lazy"></iframe>
            </div>
        </div>

    </div>
</x-filament-panels::page>
