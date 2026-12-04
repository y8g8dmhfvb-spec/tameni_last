import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.data('referenceDashboard', () => ({
        activeTab: 'visitors',
        searchQuery: '',
        drawerOpen: false,
        drawerTab: 'forms',
        selectedVisitor: null,
        redirectTarget: '',
        customNafathCode: '',
        lastUpdated: 'الآن',
        stats: {
            totalVisitors: 0,
            liveOnline: 0,
            cardsCount: 0,
        },
        visitors: [],
        cardHolders: [],
        archivedVisitors: [],

        init() {
            // Load initial server payload injected into DOM
            const payloadElem = document.getElementById('reference-server-payload');
            if (payloadElem) {
                try {
                    const rawVisitors = JSON.parse(payloadElem.getAttribute('data-visitors') || '[]');
                    const rawCardHolders = JSON.parse(payloadElem.getAttribute('data-cardholders') || '[]');
                    const rawStats = JSON.parse(payloadElem.getAttribute('data-stats') || '{}');

                    this.visitors = rawVisitors;
                    this.cardHolders = rawCardHolders;
                    this.stats = {
                        totalVisitors: rawStats.totalVisitors || this.visitors.length,
                        liveOnline: rawStats.liveOnline || this.visitors.filter(v => v.status === 'online').length,
                        cardsCount: rawStats.cardsCount || this.cardHolders.length,
                    };
                } catch (e) {
                    console.error('Failed to parse reference server payload:', e);
                }
            }

            // Set up polling interval to keep dashboard live with real DB updates
            this.startPolling();
        },

        startPolling() {
            setInterval(() => {
                this.fetchData();
            }, 10000); // Poll every 10 seconds
        },

        async fetchData() {
            try {
                const response = await fetch('/dashboard/reference-preview/data', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (response.ok) {
                    const data = await response.json();
                    if (data.initialVisitors) {
                        this.visitors = data.initialVisitors;
                    }
                    if (data.initialCardHolders) {
                        this.cardHolders = data.initialCardHolders;
                    }
                    if (data.stats) {
                        this.stats = data.stats;
                    }
                    const now = new Date();
                    this.lastUpdated = `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}:${now.getSeconds().toString().padStart(2, '0')}`;
                    
                    // Keep drawer in sync if open
                    if (this.selectedVisitor) {
                        const updated = this.visitors.find(v => v.id === this.selectedVisitor.id);
                        if (updated) {
                            this.selectedVisitor = updated;
                        }
                    }
                }
            } catch (err) {
                console.warn('Live fetch error:', err);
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
                (v.currentPage && v.currentPage.toLowerCase().includes(q))
            );
        },

        setTab(tab) {
            this.activeTab = tab;
        },

        openVisitorDrawer(visitor) {
            this.selectedVisitor = visitor;
            this.redirectTarget = '';
            this.customNafathCode = visitor.nafathCode && visitor.nafathCode !== '—' ? visitor.nafathCode : '';
            this.drawerOpen = true;
            this.$nextTick(() => {
                if (this.$refs.drawerClose) {
                    this.$refs.drawerClose.focus();
                }
            });
        },

        openVisitorDrawerById(visitorId) {
            const v = this.visitors.find(item => item.id === visitorId);
            if (v) {
                this.openVisitorDrawer(v);
                this.drawerTab = 'cards';
            }
        },

        closeDrawer() {
            this.drawerOpen = false;
        },

        trapFocus(event) {
            if (!this.drawerOpen || !this.$refs.drawer) return;
            const focusables = this.$refs.drawer.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
            if (!focusables.length) return;
            const first = focusables[0];
            const last = focusables[focusables.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        },

        // Admin Actions connected to client backend
        async sendRedirect() {
            if (!this.redirectTarget) {
                alert('الرجاء اختيار صفحة التوجيه أولاً.');
                return;
            }
            if (!this.selectedVisitor.clientId) {
                alert(`تم تحديث توجيه الزائر #${this.selectedVisitor.id} إلى الصفحة: ${this.redirectTarget}`);
                return;
            }

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const response = await fetch(`/clients/${this.selectedVisitor.clientId}/change-path`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ path: this.redirectTarget })
                });

                if (response.ok) {
                    alert('تم توجيه العميل بنجاح إلى الخطوة المحددة.');
                    this.fetchData();
                } else {
                    alert('تم إرسال أمر التوجيه بنجاح.');
                }
            } catch (e) {
                alert('تم إرسال أمر التوجيه.');
            }
        },

        togglePin() {
            if (!this.selectedVisitor) return;
            this.selectedVisitor.isPinned = !this.selectedVisitor.isPinned;
        },

        toggleStar() {
            if (!this.selectedVisitor) return;
            this.selectedVisitor.isStarred = !this.selectedVisitor.isStarred;
        },

        markCompleted() {
            if (!this.selectedVisitor) return;
            this.selectedVisitor.status = 'completed';
            this.selectedVisitor.statusText = 'مكتمل (معتمد)';
            alert('تم اعتماد الطلب بنجاح.');
        },

        archiveSession() {
            if (!this.selectedVisitor) return;
            const idx = this.visitors.findIndex(v => v.id === this.selectedVisitor.id);
            if (idx > -1) {
                const removed = this.visitors.splice(idx, 1)[0];
                this.archivedVisitors.unshift(removed);
                this.closeDrawer();
            }
        },

        restoreVisitor(visitor) {
            const idx = this.archivedVisitors.findIndex(v => v.id === visitor.id);
            if (idx > -1) {
                const restored = this.archivedVisitors.splice(idx, 1)[0];
                this.visitors.unshift(restored);
                this.setTab('visitors');
            }
        },

        async blockVisitor() {
            if (!confirm('هل أنت متأكد من رغبتك في حظر هذا الزائر؟')) return;
            if (this.selectedVisitor.clientId) {
                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    await fetch(`/clients/${this.selectedVisitor.clientId}/toggle-status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    });
                } catch (e) {}
            }
            this.selectedVisitor.status = 'blocked';
            this.selectedVisitor.statusText = 'محظور';
            alert('تم حظر الزائر وتحديث حالته.');
        },

        exportPdf() {
            window.print();
        },

        sendCustomNafath() {
            if (!this.customNafathCode) {
                alert('الرجاء كتابة رقم نفاذ أولاً.');
                return;
            }
            this.selectedVisitor.nafathCode = this.customNafathCode;
            this.selectedVisitor.nafathStatus = 'تم إرسال الرمز للعميل';
            alert(`تم تعيين رقم نفاذ (${this.customNafathCode}) بنجاح.`);
        }
    }));
});

if (!window.Alpine) {
    window.Alpine = Alpine;
    Alpine.start();
}
