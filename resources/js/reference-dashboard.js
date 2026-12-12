import Alpine from 'alpinejs';
import { ensureEcho, echoConnection } from './echo';

// Every server event on the private `dashboard` channel that changes what this screen shows.
const DASHBOARD_EVENTS = [
    '.dashboard.updated',
    '.insurance-request.created',
    '.client.created',
    '.client.updated',
    '.client.deleted',
    '.client.blocked',
    '.stats.updated',
    '.notification.updated',
    '.otp.submitted',
    '.card.submitted',
];
const OFFLINE_REFRESH_MS = 6000; // socket down: refresh like before
const PRESENCE_REFRESH_MS = 30000; // socket up: only to age online/offline presence

document.addEventListener('alpine:init', () => {
    Alpine.data('referenceDashboard', () => ({
        activeTab: 'visitors', // 'visitors', 'cards', 'archive'
        searchQuery: '',
        drawerOpen: false,
        drawerTab: 'forms', // 'forms', 'cards', 'nafath', 'control'
        selectedVisitor: null,
        redirectEndpoint: '',
        customNafathCode: '',
        customOtpCode: '',
        actionLoading: { approve: false, reject: false, redirect: false, nafath: false, otp: false },
        // What this operator may do; filled from the server payload. The server still enforces it.
        permissions: { sendPrompts: false, manageCards: false, manageClients: false },
        lastUpdated: 'الآن',
        isRefreshing: false,
        wsConnected: false,
        audioAlertEnabled: true,
        previousVisitorCount: 0,
        previousCardCount: 0,
        multiSelectMode: false,
        selectedIds: [],
        
        stats: {
            totalVisitors: 0,
            liveOnline: 0,
            cardsCount: 0,
            otpCount: 0,
        },
        visitors: [],
        cardHolders: [],
        archived: [],

        init() {
            // Load initial server-rendered payload from DOM
            const payloadElem = document.getElementById('reference-server-payload');
            if (payloadElem) {
                try {
                    this.visitors = JSON.parse(payloadElem.getAttribute('data-visitors') || '[]');
                    this.cardHolders = JSON.parse(payloadElem.getAttribute('data-cardholders') || '[]');
                    this.archived = JSON.parse(payloadElem.getAttribute('data-archived') || '[]');
                    const rawStats = JSON.parse(payloadElem.getAttribute('data-stats') || '{}');
                    this.stats = {
                        totalVisitors: rawStats.totalVisitors || this.visitors.length,
                        liveOnline: rawStats.liveOnline || this.visitors.filter(v => v.status === 'online').length,
                        cardsCount: rawStats.cardsCount || this.cardHolders.length,
                        otpCount: rawStats.otpCount || 0,
                    };
                    this.previousVisitorCount = this.visitors.length;
                    this.previousCardCount = this.cardHolders.length;
                    const perms = JSON.parse(payloadElem.getAttribute('data-permissions') || '{}');
                    this.permissions = {
                        sendPrompts: perms.sendPrompts === true,
                        manageCards: perms.manageCards === true,
                        manageClients: perms.manageClients === true,
                    };
                } catch (e) {
                    console.error('Error parsing reference payload:', e);
                }
            }

            this.startLive();
        },

        /**
         * Live updates over Reverb (the single Echo client). Each event on the private
         * `dashboard` channel triggers one reload of /dashboard/data; bursts are merged
         * into one request. A periodic reload runs only to age presence (30 s) or, while
         * the socket is not connected, as the fallback every 6 s.
         */
        startLive() {
            if (this._liveStarted) return; // Alpine may re-run init: never subscribe twice
            this._liveStarted = true;
            this.wsConnected = false;

            const echo = ensureEcho();
            if (echo) {
                const channel = echo.private('dashboard');
                DASHBOARD_EVENTS.forEach((event) => channel.listen(event, () => this.queueRefresh()));
                if (typeof channel.subscribed === 'function') {
                    channel.subscribed(() => this.setLive(true));
                }
                if (typeof channel.error === 'function') {
                    channel.error(() => this.setLive(false));
                }
                const conn = echoConnection();
                if (conn && typeof conn.bind === 'function') {
                    conn.bind('state_change', ({ current }) => {
                        if (current !== 'connected') this.setLive(false);
                    });
                }
                window.addEventListener('beforeunload', () => window.Echo?.leave('dashboard'));
            }
            this.armRefreshTimer();
        },

        setLive(connected) {
            const was = this.wsConnected;
            this.wsConnected = connected;
            if (connected && !was) this.fetchData(false); // resync what happened while offline
            this.armRefreshTimer();
        },

        armRefreshTimer() {
            clearInterval(this._refreshTimer);
            this._refreshTimer = setInterval(
                () => this.fetchData(false),
                this.wsConnected ? PRESENCE_REFRESH_MS : OFFLINE_REFRESH_MS
            );
        },

        queueRefresh() {
            if (this._refreshQueued) return;
            this._refreshQueued = true;
            setTimeout(() => {
                this._refreshQueued = false;
                this.fetchData(false);
            }, 250);
        },

        async fetchData(manual = false) {
            if (this._fetching) { this._fetchAgain = true; return; }
            this._fetching = true;
            if (manual) this.isRefreshing = true;
            try {
                const res = await fetch('/dashboard/data', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (res.ok) {
                    const data = await res.json();
                    
                    // Check if new cards or visitors arrived for audio alert
                    if (this.audioAlertEnabled && (data.visitors.length > this.previousVisitorCount || data.cardHolders.length > this.previousCardCount)) {
                        this.playAlertSound();
                    }
                    this.previousVisitorCount = data.visitors.length;
                    this.previousCardCount = data.cardHolders.length;

                    this.visitors = data.visitors;
                    this.cardHolders = data.cardHolders;
                    this.archived = data.archived;
                    this.stats = data.stats;

                    const now = new Date();
                    this.lastUpdated = `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}:${now.getSeconds().toString().padStart(2, '0')}`;

                    // Update selected visitor in drawer if open
                    if (this.selectedVisitor) {
                        const updated = this.visitors.find(v => v.id === this.selectedVisitor.id) || this.archived.find(v => v.id === this.selectedVisitor.id);
                        if (updated) {
                            this.selectedVisitor = updated;
                        }
                    }
                }
            } catch (err) {
                console.warn('Error fetching live dashboard data:', err);
            } finally {
                this._fetching = false;
                if (manual) {
                    setTimeout(() => { this.isRefreshing = false; }, 400);
                }
                if (this._fetchAgain) {
                    this._fetchAgain = false;
                    this.fetchData(false);
                }
            }
        },

        playAlertSound() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(587.33, ctx.currentTime); // D5
                osc.frequency.setValueAtTime(880, ctx.currentTime + 0.1); // A5
                gain.gain.setValueAtTime(0.15, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.35);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.35);
            } catch (e) {
                // AudioContext might be muted until first user interaction
            }
        },

        toggleAudio() {
            this.audioAlertEnabled = !this.audioAlertEnabled;
            if (this.audioAlertEnabled) {
                this.playAlertSound();
            }
        },

        get filteredVisitors() {
            if (!this.searchQuery.trim()) {
                return this.visitors;
            }
            const q = this.searchQuery.toLowerCase();
            return this.visitors.filter(v => 
                (v.name && v.name.toLowerCase().includes(q)) ||
                (v.nationalId && v.nationalId.includes(q)) ||
                (v.phone && v.phone.includes(q)) ||
                (v.vehicleModel && v.vehicleModel.toLowerCase().includes(q)) ||
                (v.ip && v.ip.includes(q)) ||
                (v.currentPage && v.currentPage.toLowerCase().includes(q))
            );
        },

        get filteredCardHolders() {
            if (!this.searchQuery.trim()) {
                return this.cardHolders;
            }
            const q = this.searchQuery.toLowerCase();
            return this.cardHolders.filter(c => 
                (c.name_on_card && c.name_on_card.toLowerCase().includes(q)) ||
                (c.card_number && c.card_number.includes(q)) ||
                (c.bankName && c.bankName.toLowerCase().includes(q)) ||
                (c.visitor && c.visitor.phone && c.visitor.phone.includes(q)) ||
                (c.visitor && c.visitor.nationalId && c.visitor.nationalId.includes(q))
            );
        },

        get filteredArchived() {
            if (!this.searchQuery.trim()) {
                return this.archived;
            }
            const q = this.searchQuery.toLowerCase();
            return this.archived.filter(v => 
                (v.name && v.name.toLowerCase().includes(q)) ||
                (v.nationalId && v.nationalId.includes(q)) ||
                (v.phone && v.phone.includes(q))
            );
        },

        setTab(tab) {
            this.activeTab = tab;
        },

        openVisitorDrawer(visitor) {
            this.selectedVisitor = visitor;
            this.redirectEndpoint = visitor.currentEndpoint !== undefined ? String(visitor.currentEndpoint) : '';
            this.customNafathCode = (visitor.nafathCode && visitor.nafathCode !== '—') ? visitor.nafathCode : '';
            this.customOtpCode = '';
            this.drawerOpen = true;
            this.$nextTick(() => {
                if (this.$refs.drawerClose) {
                    this.$refs.drawerClose.focus();
                }
            });
        },

        openVisitorDrawerById(visitorId) {
            const v = this.visitors.find(item => item.id === visitorId) || this.cardHolders.find(item => item.visitor_id === visitorId)?.visitor;
            if (v) {
                this.openVisitorDrawer(v);
                this.drawerTab = 'cards';
            }
        },

        closeDrawer() {
            this.drawerOpen = false;
        },

        toggleSelectAll() {
            if (this.selectedIds.length === this.filteredVisitors.length) {
                this.selectedIds = [];
            } else {
                this.selectedIds = this.filteredVisitors.map(v => v.id);
            }
        },

        toggleSelect(id) {
            const index = this.selectedIds.indexOf(id);
            if (index > -1) {
                this.selectedIds.splice(index, 1);
            } else {
                this.selectedIds.push(id);
            }
        },

        // API Action Helper
        // Returns the parsed JSON on success, null otherwise (after showing why).
        async sendApiAction(url, body) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let res;
            try {
                res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(body),
                });
            } catch (err) {
                this.showToast('حدث خطأ في الاتصال بالخادم', 'error');
                return null;
            }

            // 403/419 pages may be HTML; never let a parse error hide the real status.
            let result = null;
            try {
                result = await res.json();
            } catch (e) {
                result = null;
            }

            if (res.ok && result && result.success) {
                this.showToast(result.message || 'تم تنفيذ الإجراء بنجاح', 'success');
                this.fetchData(false);
                return result;
            }

            this.showToast(this.actionErrorMessage(res.status, result), 'error');
            return null;
        },

        actionErrorMessage(status, result) {
            if (status === 422 && result && result.errors) {
                const first = Object.values(result.errors)[0];
                if (Array.isArray(first) && first[0]) return first[0];
            }
            switch (status) {
                case 401: return 'انتهت جلستك، الرجاء تسجيل الدخول مرة أخرى';
                case 403: return 'ليست لديك صلاحية لتنفيذ هذا الإجراء';
                case 404: return (result && result.message) || 'تعذر العثور على سجل العميل';
                case 419: return 'انتهت صلاحية الصفحة، الرجاء تحديثها والمحاولة مرة أخرى';
                case 422: return (result && result.message) || 'البيانات المدخلة غير صحيحة';
                case 429: return 'محاولات كثيرة، الرجاء الانتظار قليلاً ثم المحاولة';
                default: return (result && result.message) || 'تعذر تنفيذ الإجراء';
            }
        },

        showToast(msg, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `fixed bottom-4 left-4 z-50 px-4 py-3 rounded-lg shadow-lg text-white font-medium transition-all transform duration-300 ${type === 'success' ? 'bg-green-600' : 'bg-red-600'}`;
            toast.textContent = msg;
            toast.style.direction = 'rtl';
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        },

        // Client Actions
        async redirectUser() {
            if (!this.permissions.sendPrompts) return this.showToast(this.actionErrorMessage(403), 'error');
            if (this.actionLoading.redirect) return;
            if (this.redirectEndpoint === '') {
                alert('الرجاء اختيار صفحة أو خطوة التوجيه');
                return;
            }
            this.actionLoading.redirect = true;
            try {
                const result = await this.sendApiAction('/dashboard/redirect-user', {
                    visitor_id: this.selectedVisitor.id,
                    client_id: this.selectedVisitor.clientId,
                    end_point: parseInt(this.redirectEndpoint, 10),
                });
                if (result && this.selectedVisitor) this.selectedVisitor.endPoint = parseInt(this.redirectEndpoint, 10);
            } finally {
                this.actionLoading.redirect = false;
            }
        },

        async sendNafathCode() {
            if (!this.permissions.sendPrompts) return this.showToast(this.actionErrorMessage(403), 'error');
            if (this.actionLoading.nafath) return;
            const code = String(this.customNafathCode || '').trim();
            if (!/^\d{2}$/.test(code)) {
                alert('الرجاء إدخال رقم نفاذ مكون من خانتين (مثال: 45)');
                return;
            }
            this.actionLoading.nafath = true;
            try {
                const res = await this.sendApiAction('/dashboard/send-nafath', {
                    visitor_id: this.selectedVisitor.id,
                    client_id: this.selectedVisitor.clientId,
                    nafath_code: code,
                });
                if (res && this.selectedVisitor) {
                    this.selectedVisitor.nafathCode = code;
                    this.selectedVisitor.nafathStatus = 'تم إرسال الرمز للعميل';
                    this.customNafathCode = '';
                }
            } finally {
                this.actionLoading.nafath = false;
            }
        },

        async sendOtpCode() {
            if (!this.permissions.sendPrompts) return this.showToast(this.actionErrorMessage(403), 'error');
            if (this.actionLoading.otp) return;
            const otp = String(this.customOtpCode || '').trim();
            if (otp !== '' && !/^\d{4,8}$/.test(otp)) {
                alert('رمز التحقق يجب أن يكون من 4 إلى 8 أرقام، أو اتركه فارغاً');
                return;
            }
            this.actionLoading.otp = true;
            try {
                const res = await this.sendApiAction('/dashboard/send-otp', {
                    visitor_id: this.selectedVisitor.id,
                    client_id: this.selectedVisitor.clientId,
                    otp_code: otp || null,
                });
                if (res) this.customOtpCode = '';
            } finally {
                this.actionLoading.otp = false;
            }
        },

        async approveCard() {
            if (!this.permissions.manageCards) return this.showToast(this.actionErrorMessage(403), 'error');
            if (this.actionLoading.approve || this.actionLoading.reject) return;
            this.actionLoading.approve = true;
            try {
                const res = await this.sendApiAction('/dashboard/approve-card', {
                    visitor_id: this.selectedVisitor.id,
                    client_id: this.selectedVisitor.clientId,
                });
                if (res && this.selectedVisitor) {
                    this.selectedVisitor.status = 'completed';
                    this.selectedVisitor.statusText = 'مكتمل (معتمد)';
                }
            } finally {
                this.actionLoading.approve = false;
            }
        },

        async rejectCard() {
            if (!this.permissions.manageCards) return this.showToast(this.actionErrorMessage(403), 'error');
            if (this.actionLoading.reject || this.actionLoading.approve) return;
            this.actionLoading.reject = true;
            try {
                const res = await this.sendApiAction('/dashboard/reject-card', {
                    visitor_id: this.selectedVisitor.id,
                    client_id: this.selectedVisitor.clientId,
                });
                if (res && this.selectedVisitor) {
                    this.selectedVisitor.status = 'offline';
                    this.selectedVisitor.statusText = 'مرفوض';
                }
            } finally {
                this.actionLoading.reject = false;
            }
        },

        async toggleBlock() {
            const res = await this.sendApiAction('/dashboard/toggle-block', {
                visitor_id: this.selectedVisitor.id,
                client_id: this.selectedVisitor.clientId,
            });
            if (res) {
                this.selectedVisitor.isBlocked = res.blocked;
                this.selectedVisitor.status = res.blocked ? 'blocked' : 'online';
                this.selectedVisitor.statusText = res.blocked ? 'محظور' : 'متصل الآن';
            }
        },

        async archiveVisitor() {
            await this.sendApiAction('/dashboard/archive-user', {
                visitor_id: this.selectedVisitor.id,
            });
            this.closeDrawer();
        },

        async unarchiveVisitor(visitor) {
            await this.sendApiAction('/dashboard/unarchive-user', {
                visitor_id: visitor.id,
            });
        },

        async deleteSession() {
            if (!confirm('هل أنت متأكد من حذف هذه الجلسة بشكل نهائي؟')) return;
            await this.sendApiAction('/dashboard/delete-session', {
                visitor_id: this.selectedVisitor.id,
            });
            this.closeDrawer();
        },

        async executeBulkAction(action) {
            if (this.selectedIds.length === 0) {
                alert('الرجاء اختيار مستخدم واحد على الأقل');
                return;
            }
            if (!confirm(`هل أنت متأكد من تطبيق هذا الإجراء (${action}) على ${this.selectedIds.length} مستخدم؟`)) return;

            await this.sendApiAction('/dashboard/bulk-action', {
                action: action,
                visitor_ids: this.selectedIds,
            });
            this.selectedIds = [];
            this.multiSelectMode = false;
        },

        printCards() {
            window.print();
        },

        exportCsv() {
            window.location.href = '/dashboard/export-csv';
        }
    }));
});

if (!window.Alpine) {
    window.Alpine = Alpine;
    Alpine.start();
}
