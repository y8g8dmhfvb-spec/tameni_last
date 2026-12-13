{{--
    شاشة الانتظار التفاعلية اللحظية للخطوة 6 (Blade + Alpine.js)
    - معايير إمكانية الوصول الكاملة (WCAG 2.1 AA / ARIA).
    - إعلانات قارئ شاشة دقيقة ومقتصرة على تغيرات الحالة لتجنب الإزعاج والتكرار.
    - دعم كامل لشاشات الهواتف بعرض 320px والوضع الأفقي (Landscape).
    - أهداف لمس قياسية (Touch Targets >= 48px) وتنقل سلس بلوحة المفاتيح.
    - احترام تام لتفضيل تقليل الحركة (prefers-reduced-motion).
--}}

@once
    <script>
        if (typeof window.Alpine === 'undefined') {
            document.write('<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"><\/script>');
        }
    </script>
@endonce

<div
    x-data="step6WaitingHandler({
        clientId: {{ (int) $client->id }},
        statusUrl: @json(route('client.getEndPointAjax', $client->id)),
        rejectedUrl: @json(route('stepFiveView', ['id' => $client->id, 'national_number' => $client->national_number]))
    })"
    class="step6-waiting-container my-2 my-sm-3 my-md-4"
    dir="rtl"
    role="region"
    aria-label="حالة معالجة الدفع والتحقق"
>
    <!-- منطقة إعلانات قارئ الشاشة الحصرية لتغيرات حالة الطلب فقط (تمنع التكرار المزعج لنسبة التقدم) -->
    <div
        class="step6-sr-live"
        role="status"
        aria-live="polite"
        aria-atomic="true"
        x-text="statusAnnouncement"
    ></div>

    <div class="step6-card text-center p-3 p-sm-3 p-md-4">
        <!-- صف علوي مدمج للوضع الأفقي والعمودي -->
        <div class="step6-header-flow">
            <!-- مؤشر نبض التحميل الدائري مع مراعاة تقليل الحركة -->
            <div class="step6-spinner-wrapper" aria-hidden="true">
                <span class="step6-ping"></span>
                <div class="step6-icon-circle">
                    <svg class="step6-spin-svg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                </div>
            </div>

            <!-- رسائل الطمأنة التفاعلية البصرية (محجوبة عن قارئ الشاشة لتفادي التشويش المستمر) -->
            <div class="step6-reassurance-box" aria-hidden="true">
                <h5
                    class="step6-message mb-1 mb-sm-2 font-weight-bold"
                    x-text="messages[messageIndex]"
                >
                    تم استلام بيانات البطاقة بنجاح، جاري التحقق من الصلاحية...
                </h5>
            </div>
        </div>

        <p class="step6-subtext text-muted mb-2 mb-sm-3" aria-hidden="true">
            يرجى عدم إغلاق هذه الصفحة أو الرجوع للخلف؛ سيتم المتابعة تلقائياً فور اعتماد العملية.
        </p>

        <!-- شريط التقدم التقديري مع دعم معايير ARIA بالكامل (خارج منطقة aria-live لمنع القراءة المتكررة المزعجة) -->
        <div class="step6-progress-box mb-2 mb-sm-3">
            <div class="d-flex justify-content-between text-muted mb-1" style="font-size: 0.78rem; font-weight: 600;">
                <span id="step6-progress-label">مستوى المعالجة</span>
                <span x-text="Math.round(progress) + '%'" aria-hidden="true"></span>
            </div>
            <div
                class="step6-progress-track"
                role="progressbar"
                id="step6-progressbar"
                aria-labelledby="step6-progress-label"
                aria-valuemin="0"
                aria-valuemax="100"
                :aria-valuenow="Math.round(progress)"
                :aria-valuetext="'مستوى المعالجة ' + Math.round(progress) + ' بالمئة'"
            >
                <div
                    class="step6-progress-bar"
                    :style="'width: ' + progress + '%'"
                ></div>
            </div>
        </div>

        <!-- صندوق التنبيهات والأخطاء (عند الرفض أو تعثر الاتصال يُنطق فوراً بـ role=alert) -->
        <div
            x-show="errorMessage"
            x-cloak
            class="alert alert-danger step6-alert-box py-2 px-3 mt-2 mb-2"
            role="alert"
            aria-live="assertive"
            aria-atomic="true"
        >
            <p class="mb-2 font-weight-bold" x-text="errorMessage"></p>
            <button
                type="button"
                x-show="canRetry"
                @click="retryCheck()"
                class="btn btn-sm btn-outline-danger step6-retry-btn px-4 py-2"
                aria-label="إعادة محاولة فحص حالة البطاقة وتصحيح البيانات"
            >
                إعادة المحاولة وتصحيح البيانات
            </button>
        </div>

        <!-- مؤشر حالة الاتصال اللحظي (Reverb / Polling) -->
        <div class="step6-connection-status pt-2 pt-sm-3 mt-2 border-top d-flex align-items-center justify-content-center">
            <span
                class="step6-dot"
                :class="wsConnected ? 'bg-success' : 'bg-warning step6-blink'"
                aria-hidden="true"
            ></span>
            <span
                class="text-muted"
                style="font-size: 0.78rem;"
                x-text="wsConnected ? 'اتصال مباشر فوري بنظام العمليات' : 'جاري المزامنة عبر الاتصال الاحتياطي...'"
            ></span>
            <span
                class="step6-sr-live"
                aria-hidden="true"
                x-text="wsConnected ? 'الاتصال المباشر نشط' : 'الاتصال الاحتياطي نشط'"
            ></span>
        </div>
    </div>
</div>

<style>
    /* أسلوب قارئات الشاشة (مخفي بصرياً ومتاح حصراً للتقنيات المساعدة) */
    .step6-sr-live {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        padding: 0 !important;
        margin: -1px !important;
        overflow: hidden !important;
        clip: rect(0, 0, 0, 0) !important;
        white-space: nowrap !important;
        border: 0 !important;
    }

    .step6-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: all 0.25s ease;
    }

    .step6-header-flow {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .step6-spinner-wrapper {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        margin-bottom: 0.75rem;
    }

    .step6-ping {
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background-color: #10b981;
        opacity: 0.25;
        animation: step6Ping 1.8s cubic-bezier(0, 0, 0.2, 1) infinite;
    }

    @keyframes step6Ping {
        75%, 100% {
            transform: scale(1.6);
            opacity: 0;
        }
    }

    .step6-icon-circle {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #ecfdf5;
        color: #059669;
    }

    .step6-spin-svg {
        width: 24px;
        height: 24px;
        animation: step6Spin 1s linear infinite;
    }

    @keyframes step6Spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .step6-reassurance-box {
        width: 100%;
    }

    .step6-message {
        min-height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1e293b;
        font-size: 1rem;
        line-height: 1.45;
        transition: opacity 0.3s ease;
    }

    .step6-subtext {
        font-size: 0.82rem;
        line-height: 1.4;
    }

    .step6-progress-track {
        height: 8px;
        width: 100%;
        background: #f1f5f9;
        border-radius: 999px;
        overflow: hidden;
    }

    .step6-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #10b981 0%, #0d9488 100%);
        border-radius: 999px;
        transition: width 0.5s ease-out;
    }

    .step6-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-left: 6px;
    }

    .step6-blink {
        animation: step6Blink 1.2s ease-in-out infinite alternate;
    }

    @keyframes step6Blink {
        from { opacity: 0.3; }
        to { opacity: 1; }
    }

    .step6-retry-btn {
        min-height: 48px;
        min-width: 48px;
        font-weight: 600;
        font-size: 0.92rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: background-color 0.2s, box-shadow 0.2s;
    }

    .step6-retry-btn:focus-visible {
        outline: 3px solid #dc2626 !important;
        outline-offset: 2px !important;
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.25) !important;
    }

    [x-cloak] { display: none !important; }

    /* تفضيل تقليل الحركة (prefers-reduced-motion) */
    @media (prefers-reduced-motion: reduce) {
        .step6-ping {
            display: none !important;
            animation: none !important;
        }
        .step6-spin-svg {
            animation: none !important;
            transform: none !important;
        }
        .step6-progress-bar {
            transition: none !important;
        }
        .step6-blink {
            animation: none !important;
            opacity: 1 !important;
        }
        .step6-card {
            transition: none !important;
        }
    }

    /* تحسينات الشاشات الصغيرة بعرض 320px إلى 360px */
    @media (max-width: 360px) {
        .step6-card {
            padding: 0.75rem 0.65rem !important;
            border-radius: 12px;
        }
        .step6-spinner-wrapper {
            width: 42px;
            height: 42px;
            margin-bottom: 0.4rem !important;
        }
        .step6-icon-circle {
            width: 36px;
            height: 36px;
        }
        .step6-spin-svg {
            width: 18px;
            height: 18px;
        }
        .step6-message {
            font-size: 0.88rem !important;
            min-height: 36px;
            line-height: 1.35;
        }
        .step6-subtext {
            font-size: 0.74rem !important;
            margin-bottom: 0.5rem !important;
        }
        .step6-progress-box {
            margin-bottom: 0.5rem !important;
        }
        .step6-progress-track {
            height: 6px;
        }
        .step6-retry-btn {
            width: 100% !important;
            font-size: 0.86rem !important;
        }
        .step6-connection-status {
            padding-top: 0.5rem !important;
            margin-top: 0.35rem !important;
            font-size: 0.72rem !important;
        }
    }

    /* تحسينات الوضع الأفقي (Landscape) على الهواتف والأجهزة ذات الارتفاع المنخفض (<= 520px) */
    @media (max-height: 520px) and (orientation: landscape) {
        .step6-waiting-container {
            margin-top: 0.25rem !important;
            margin-bottom: 0.5rem !important;
        }
        .step6-card {
            padding: 0.5rem 0.85rem !important;
            border-radius: 12px;
        }
        .step6-header-flow {
            flex-direction: row !important;
            gap: 10px;
            margin-bottom: 0.25rem;
        }
        .step6-spinner-wrapper {
            width: 32px !important;
            height: 32px !important;
            margin-bottom: 0 !important;
            flex-shrink: 0;
        }
        .step6-ping {
            display: none !important;
        }
        .step6-icon-circle {
            width: 32px !important;
            height: 32px !important;
        }
        .step6-spin-svg {
            width: 16px !important;
            height: 16px !important;
        }
        .step6-reassurance-box {
            text-align: right;
            flex: 1;
        }
        .step6-message {
            min-height: auto !important;
            font-size: 0.88rem !important;
            margin-bottom: 0 !important;
            justify-content: flex-start !important;
        }
        .step6-subtext {
            display: none !important; /* إخفاء النص الطويل بالوضع الأفقي لإفساح المجال لحقل OTP */
        }
        .step6-progress-box {
            margin-bottom: 0.35rem !important;
        }
        .step6-progress-track {
            height: 5px !important;
        }
        .step6-connection-status {
            padding-top: 0.35rem !important;
            margin-top: 0.25rem !important;
            font-size: 0.7rem !important;
        }
    }
</style>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('step6WaitingHandler', ({ clientId, statusUrl, rejectedUrl }) => ({
            clientId: clientId,
            statusUrl: statusUrl,
            rejectedUrl: rejectedUrl,
            progress: 15,
            messageIndex: 0,
            wsConnected: true,
            errorMessage: null,
            canRetry: false,
            finished: false,

            // منطقة إعلانات قارئ الشاشة: تُحدّث فقط عند التحول الفعلي لحالة الطلب لمنع التكرار المزعج
            statusAnnouncement: 'تم استلام بيانات البطاقة بنجاح، جاري التحقق من الصلاحية والتفويض.',

            msgTimer: null,
            progressTimer: null,
            fallbackTimer: null,

            messages: [
                'تم استلام بيانات البطاقة بنجاح، جاري التحقق من الصلاحية...',
                'يتم الآن التواصل مع مصرفك لتأكيد عملية التفويض...',
                'مطابقة بيانات التوثيق واعتماد الطلب من المشرف...',
                'أوشكنا على الانتهاء، نقدّر انتظارك وسننقلك فوراً...'
            ],

            init() {
                const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                // تدوير رسائل الطمأنة البصرية: تعطيل التدوير السريع إذا كان المستخدم يفضل تقليل الحركة
                if (!prefersReducedMotion) {
                    this.msgTimer = setInterval(() => {
                        this.messageIndex = (this.messageIndex + 1) % this.messages.length;
                    }, 3000);
                }

                // تقدم تدريجي سلس مع التباطؤ بانتظار المشرف
                const progressInterval = prefersReducedMotion ? 1200 : 700;
                const progressStep = prefersReducedMotion ? 4.0 : 2.2;

                this.progressTimer = setInterval(() => {
                    if (this.progress < 65) {
                        this.progress += progressStep;
                    } else if (this.progress < 88) {
                        this.progress += prefersReducedMotion ? 0.8 : 0.5;
                    }
                }, progressInterval);

                // التكامل مع CustomerLive المركزي و Reverb
                this.initCustomerLive();

                // استعلام مبدئي فوري
                this.checkStatus();
            },

            initCustomerLive() {
                const self = this;
                (window.CustomerLiveQueue = window.CustomerLiveQueue || []).push((live) => {
                    self.wsConnected = typeof live.isConnected === 'function' ? live.isConnected() : true;

                    live.onState((data, source) => {
                        self.handleDecision(data, source, live);
                    });
                });

                // مراقبة اتصال Echo مباشرة إذا كان متوفراً في الصفحة
                if (window.Echo && window.Echo.connector && window.Echo.connector.pusher) {
                    const conn = window.Echo.connector.pusher.connection;
                    this.wsConnected = conn.state === 'connected';

                    conn.bind('state_change', (states) => {
                        self.wsConnected = states.current === 'connected';
                        if (!self.wsConnected && !self.fallbackTimer) {
                            self.fallbackTimer = setInterval(() => self.checkStatus(), 4500);
                        } else if (self.wsConnected && self.fallbackTimer) {
                            clearInterval(self.fallbackTimer);
                            self.fallbackTimer = null;
                        }
                    });
                }
            },

            checkStatus() {
                if (this.finished) return;

                fetch(this.statusUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.json())
                .then(data => {
                    if (data && data.status !== undefined && parseInt(data.status, 10) !== 0) {
                        this.handleDecision(data, 'poll');
                    }
                })
                .catch(() => {
                    // استمرار المزامنة بالخلفية
                });
            },

            handleDecision(data, source, live) {
                if (this.finished || !data) return;
                const status = parseInt(data.status, 10);

                if (status === 1) {
                    // 1 -> اعتماد من المشرف: إعلان واضح ومحدد والانتقال التلقائي للخطوة التالية
                    this.statusAnnouncement = 'تم اعتماد البطاقة بنجاح! جاري تحويلك لتأكيد العملية.';
                    this.finishWithSuccess('تم الاعتماد بنجاح! جاري تحويلك...');
                    const form = document.getElementById('choose_service_form');
                    if (form) {
                        setTimeout(() => form.submit(), 600);
                    }
                } else if (status === 2) {
                    // 2 -> رفض البطاقة: إعلان سبب الرفض وإعادة العميل إلى الخطوة 5
                    const err = data.message || 'تعذّر إتمام العملية عبر هذه البطاقة، يرجى إعادة المحاولة وتصحيح البيانات أو استخدام بطاقة أخرى.';
                    this.statusAnnouncement = err;
                    this.finishWithError(err);
                    this.canRetry = true;
                    this.rejectedUrl = data.redirect_url || this.rejectedUrl;
                } else if (status === 3 && data.redirect_url) {
                    // 3 -> توجيه مخصص من المشرف (نفاذ أو صفحة بنك)
                    this.statusAnnouncement = 'جاري توجيهك إلى صفحة المتابعة لإكمال التحقق.';
                    this.finishWithSuccess('جاري توجيهك...');
                    setTimeout(() => {
                        if (live && typeof live.go === 'function') {
                            live.go(data.redirect_url);
                        } else {
                            window.location.href = data.redirect_url;
                        }
                    }, 500);
                } else if (status === 4) {
                    // 4 -> حظر أو إلغاء الجلسة
                    const err = 'عذراً، تعذّر إكمال طلبك في الوقت الحالي. يرجى التواصل مع خدمة العملاء.';
                    this.statusAnnouncement = err;
                    this.finishWithError(err);
                    this.canRetry = false;
                    setTimeout(() => {
                        window.location.href = data.redirect_url || '/';
                    }, 1200);
                }
            },

            finishWithSuccess(msg) {
                this.finished = true;
                this.progress = 100;
                this.clearTimers();
                if (msg) this.messages[this.messageIndex] = msg;
            },

            finishWithError(msg) {
                this.finished = true;
                this.clearTimers();
                this.errorMessage = msg;
            },

            clearTimers() {
                if (this.msgTimer) clearInterval(this.msgTimer);
                if (this.progressTimer) clearInterval(this.progressTimer);
                if (this.fallbackTimer) {
                    clearInterval(this.fallbackTimer);
                    this.fallbackTimer = null;
                }
            },

            retryCheck() {
                this.errorMessage = null;
                this.canRetry = false;
                window.location.href = this.rejectedUrl;
            }
        }));
    });
</script>
