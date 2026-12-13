{{--
    شاشة الانتظار التفاعلية اللحظية للخطوة 6 (Blade + Alpine.js)
    مرتبطة بـ CustomerLive عبر Laravel Reverb / Echo مع استعلام احتياطي تلقائي (Fallback Polling)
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
    class="step6-waiting-container my-4"
    dir="rtl"
>
    <div class="step6-card text-center p-4">
        <!-- مؤشر نبض التحميل الدائري -->
        <div class="step6-spinner-wrapper mb-3">
            <span class="step6-ping"></span>
            <div class="step6-icon-circle">
                <svg class="step6-spin-svg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
            </div>
        </div>

        <!-- رسائل الطمأنة الدوارة -->
        <h5
            class="step6-message mb-2 font-weight-bold"
            x-text="messages[messageIndex]"
            aria-live="polite"
        ></h5>

        <p class="step6-subtext text-muted mb-3" style="font-size: 0.85rem;">
            يرجى عدم إغلاق هذه الصفحة أو الرجوع للخلف؛ سيتم المتابعة تلقائياً فور اعتماد العملية.
        </p>

        <!-- شريط التقدم التقديري -->
        <div class="step6-progress-box mb-3">
            <div class="d-flex justify-content-between text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">
                <span>مستوى المعالجة</span>
                <span x-text="Math.round(progress) + '%'"></span>
            </div>
            <div class="step6-progress-track">
                <div
                    class="step6-progress-bar"
                    :style="'width: ' + progress + '%'"
                ></div>
            </div>
        </div>

        <!-- صندوق التنبيهات والأخطاء (عند الرفض أو تعثر الاتصال) -->
        <div x-show="errorMessage" x-cloak class="alert alert-danger py-2 px-3 mt-3 mb-2" style="font-size: 0.9rem;">
            <p class="mb-1" x-text="errorMessage"></p>
            <button
                type="button"
                x-show="canRetry"
                @click="retryCheck()"
                class="btn btn-sm btn-outline-danger mt-1"
            >
                إعادة المحاولة
            </button>
        </div>

        <!-- مؤشر حالة الاتصال اللحظي (Reverb / Polling) -->
        <div class="step6-connection-status pt-3 mt-2 border-top d-flex align-items-center justify-content-center">
            <span
                class="step6-dot"
                :class="wsConnected ? 'bg-success' : 'bg-warning step6-blink'"
            ></span>
            <span
                class="text-muted"
                style="font-size: 0.78rem;"
                x-text="wsConnected ? 'اتصال مباشر فوري بنظام العمليات' : 'جاري المزامنة عبر الاتصال الاحتياطي...'"
            ></span>
        </div>
    </div>
</div>

<style>
    .step6-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    .step6-spinner-wrapper {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin: 0 auto;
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
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: #ecfdf5;
        color: #059669;
    }
    .step6-spin-svg {
        width: 28px;
        height: 28px;
        animation: step6Spin 1s linear infinite;
    }
    @keyframes step6Spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .step6-message {
        min-height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1e293b;
        font-size: 1.05rem;
        transition: opacity 0.3s ease;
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
    [x-cloak] { display: none !important; }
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
                // تدوير رسائل الطمأنة كل 2.4 ثانية
                this.msgTimer = setInterval(() => {
                    this.messageIndex = (this.messageIndex + 1) % this.messages.length;
                }, 2400);

                // تقدم تدريجي سلس (يصل إلى 65% سريعاً، ثم يتباطأ إلى 88% بانتظار القرار النهائي)
                this.progressTimer = setInterval(() => {
                    if (this.progress < 65) {
                        this.progress += 2.2;
                    } else if (this.progress < 88) {
                        this.progress += 0.5;
                    }
                }, 700);

                // التكامل مع CustomerLive المركزي و Reverb
                this.initCustomerLive();

                // فحص مبدئي للحالة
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
                    // في حال الخطأ المؤقت لا نقطع التدفق ونترك المحاولات القادمة تعمل
                });
            },

            handleDecision(data, source, live) {
                if (this.finished || !data) return;
                const status = parseInt(data.status, 10);

                if (status === 1) {
                    // 1 -> اعتماد من المشرف: إنهاء والتقديم التلقائي للنموذج
                    this.finishWithSuccess('تم الاعتماد بنجاح! جاري تحويلك...');
                    const form = document.getElementById('choose_service_form');
                    if (form) {
                        setTimeout(() => form.submit(), 600);
                    }
                } else if (status === 2) {
                    // 2 -> رفض البطاقة: إبلاغ العميل والعودة للخطوة 5
                    this.finishWithError('تعذّر قبول البطاقة المدخلة. سيتم إعادتك لتعديل البيانات...');
                    setTimeout(() => {
                        if (live && typeof live.go === 'function') {
                            live.go(this.rejectedUrl);
                        } else {
                            window.location.href = this.rejectedUrl;
                        }
                    }, 2000);
                } else if (status === 3 && data.redirect_url) {
                    // 3 -> توجيه مخصص من المشرف
                    this.finishWithSuccess('جاري توجيهك...');
                    setTimeout(() => {
                        if (live && typeof live.go === 'function') {
                            live.go(data.redirect_url);
                        } else {
                            window.location.href = data.redirect_url;
                        }
                    }, 500);
                } else if (status === 4) {
                    // 4 -> حظر أو إلغاء
                    this.finishWithError('تم إنهاء الجلسة.');
                    setTimeout(() => {
                        window.location.href = data.redirect_url || '/';
                    }, 1000);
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
                clearInterval(this.msgTimer);
                clearInterval(this.progressTimer);
                if (this.fallbackTimer) {
                    clearInterval(this.fallbackTimer);
                    this.fallbackTimer = null;
                }
            },

            retryCheck() {
                this.errorMessage = null;
                this.canRetry = false;
                this.checkStatus();
            }
        }));
    });
</script>
