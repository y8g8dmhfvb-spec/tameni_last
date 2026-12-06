<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>النماذج التفاعلية اللحظية - Realtime Forms</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800">
    <div class="container mx-auto px-4 py-8 max-w-5xl">
        {{-- Header --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-sky-900 flex items-center gap-3">
                    <span>⚡</span> النماذج التفاعلية اللحظية (Realtime Forms)
                </h1>
                <p class="text-slate-500 text-sm mt-1">اختبار الإرسال المباشر وتلقي ردود WebSocket الفورية مع Laravel Reverb</p>
            </div>
            <div id="ws-status-badge" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-300">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                <span id="ws-status-text">جارٍ فحص WebSocket...</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Form Column --}}
            <div class="lg:col-span-7 space-y-6">
                {{-- Tabs Header --}}
                <div class="flex bg-slate-200 p-1 rounded-xl text-sm font-bold">
                    <button id="tab-btn-contact" onclick="switchTab('contact')" class="flex-1 py-2.5 rounded-lg bg-white text-sky-900 shadow-sm transition">
                        📩 نموذج تواصل لحظي
                    </button>
                    <button id="tab-btn-quote" onclick="switchTab('quote')" class="flex-1 py-2.5 rounded-lg text-slate-600 hover:text-slate-900 transition">
                        🚗 حاسبة عرض السعر اللحظي
                    </button>
                </div>

                {{-- Contact Form --}}
                <div id="tab-content-contact" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">إرسال استفسار مباشر</h2>
                    <form id="contactForm" onsubmit="submitForm(event, '/api/forms/contact', 'contact')" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">الاسم الكامل *</label>
                            <input type="text" name="name" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500" placeholder="محمد علي">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">البريد الإلكتروني *</label>
                                <input type="email" name="email" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500" placeholder="user@example.com">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">رقم الجوال *</label>
                                <input type="tel" name="phone" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500" placeholder="0501234567">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">الموضوع *</label>
                            <input type="text" name="subject" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500" placeholder="استفسار حول أسعار وثائق التأمين">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">الرسالة *</label>
                            <textarea name="message" rows="3" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500" placeholder="اكتب تفاصيل استفسارك هنا..."></textarea>
                        </div>
                        <button type="submit" id="contact-btn" class="w-full py-2.5 px-4 bg-sky-700 hover:bg-sky-800 text-white font-bold text-sm rounded-lg transition shadow flex items-center justify-center gap-2">
                            <span>إرسال الرسالة فورياً</span>
                        </button>
                    </form>
                </div>

                {{-- Quote Form --}}
                <div id="tab-content-quote" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hidden">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">حساب عرض سعر تقديري فوري</h2>
                    <form id="quoteForm" onsubmit="submitForm(event, '/api/forms/quote', 'quote')" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">الاسم الكامل *</label>
                            <input type="text" name="full_name" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500" placeholder="سالم الحربي">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">الرقم القومي / الهوية (14 رقماً) *</label>
                            <input type="text" name="national_id" maxlength="14" minlength="14" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500" placeholder="10000000000001">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">نوع المركبة *</label>
                                <select name="vehicle_type" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500">
                                    <option value="car">سيارة (Car)</option>
                                    <option value="motorcycle">دراجة نارية</option>
                                    <option value="truck">شاحنة</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">سنة الصنع *</label>
                                <input type="number" name="vehicle_year" value="2023" min="2000" max="2027" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">نوع التأمين *</label>
                                <select name="insurance_type" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500">
                                    <option value="comprehensive">تأمين شامل</option>
                                    <option value="third_party">ضد الغير</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" id="quote-btn" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-lg transition shadow flex items-center justify-center gap-2">
                            <span>حساب العرض اللحظي</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Live Feed & Response Console --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                            <span class="text-sky-600">📡</span> سجل الاستجابات اللحظية
                        </h3>
                        <button onclick="clearFeed()" class="text-xs text-slate-400 hover:text-slate-600">مسح</button>
                    </div>

                    <div id="events-console" class="space-y-3 min-h-[300px] max-h-[460px] overflow-y-auto pr-1 text-xs">
                        <div class="text-slate-400 text-center py-12">
                            في انتظار إرسال النماذج لاستقبال الأحداث اللحظية...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/pusher-js@8.3.0/dist/web/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>

    <script>
        function switchTab(tab) {
            const btnContact = document.getElementById('tab-btn-contact');
            const btnQuote = document.getElementById('tab-btn-quote');
            const contentContact = document.getElementById('tab-content-contact');
            const contentQuote = document.getElementById('tab-content-quote');

            if (tab === 'contact') {
                btnContact.className = 'flex-1 py-2.5 rounded-lg bg-white text-sky-900 shadow-sm transition';
                btnQuote.className = 'flex-1 py-2.5 rounded-lg text-slate-600 hover:text-slate-900 transition';
                contentContact.classList.remove('hidden');
                contentQuote.classList.add('hidden');
            } else {
                btnQuote.className = 'flex-1 py-2.5 rounded-lg bg-white text-sky-900 shadow-sm transition';
                btnContact.className = 'flex-1 py-2.5 rounded-lg text-slate-600 hover:text-slate-900 transition';
                contentQuote.classList.remove('hidden');
                contentContact.classList.add('hidden');
            }
        }

        function appendLog(type, title, detail) {
            const consoleEl = document.getElementById('events-console');
            if (consoleEl.children.length === 1 && consoleEl.children[0].classList.contains('text-center')) {
                consoleEl.innerHTML = '';
            }

            const borderColors = {
                success: 'border-emerald-500 bg-emerald-50 text-emerald-900',
                error: 'border-rose-500 bg-rose-50 text-rose-900',
                info: 'border-sky-500 bg-sky-50 text-sky-900'
            };

            const card = document.createElement('div');
            card.className = ;
            card.innerHTML = ;
            consoleEl.insertBefore(card, consoleEl.firstChild);
        }

        function clearFeed() {
            document.getElementById('events-console').innerHTML = '<div class="text-slate-400 text-center py-12">في انتظار إرسال النماذج...</div>';
        }

        async function submitForm(e, endpoint, type) {
            e.preventDefault();
            const form = e.target;
            const btn = document.getElementById();
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span>جارٍ المعالجة...</span>';

            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const res = await response.json();
                if (response.ok && res.success) {
                    appendLog('success', '✅ نجاح العملية: ' + (res.message || 'تم الإرسال'), JSON.stringify(res.data || res, null, 2));
                    form.reset();
                } else {
                    let errMsg = res.message || 'فشلت معالجة الطلب';
                    if (res.errors) {
                        errMsg += ':
' + Object.values(res.errors).flat().join('
');
                    }
                    appendLog('error', '❌ خطأ بالتحقق', errMsg);
                }
            } catch (err) {
                appendLog('error', '⚠️ خطأ شبكة', err.message);
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }

        // Setup Echo
        try {
            window.Echo = new Echo({
                broadcaster: 'reverb',
                key: '{{ config("broadcasting.connections.reverb.key") }}',
                wsHost: '{{ config("broadcasting.connections.reverb.host") }}',
                wsPort: {{ config("broadcasting.connections.reverb.port") ?? 8080 }},
                wssPort: {{ config("broadcasting.connections.reverb.port") ?? 8080 }},
                forceTLS: false,
                enabledTransports: ['ws', 'wss'],
                disableStats: true,
            });

            window.Echo.connector.pusher.connection.bind('connected', () => {
                const badge = document.getElementById('ws-status-badge');
                badge.className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300';
                document.getElementById('ws-status-text').textContent = 'WebSocket متصل ومستعد ✅';
            });

            window.Echo.connector.pusher.connection.bind('disconnected', () => {
                const badge = document.getElementById('ws-status-badge');
                badge.className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-300';
                document.getElementById('ws-status-text').textContent = 'WebSocket غير متصل';
            });
        } catch(e) {
            console.warn('Echo init bypassed', e);
        }
    </script>
</body>
</html>
