import Alpine from 'alpinejs'

window.Alpine = Alpine

Alpine.data('referenceDashboard', () => ({
    activeTab: 'visitors',
    drawerTab: 'forms',
    drawerOpen: false,
    previousFocus: null,
    searchQuery: '',
    redirectTarget: '',
    customNafathCode: '',
    lastUpdated: 'الآن',
    selectedVisitor: null,

    stats: {
        totalVisitors: 0,
        liveOnline: 0,
        cardsCount: 0
    },

    visitors: [],
    cardHolders: [],
    archivedVisitors: [],

    init() {
        this.fetchData()
        // Periodically refresh stats and live visitors every 15 seconds
        setInterval(() => {
            this.fetchData(false)
        }, 15000)
    },

    get filteredVisitors() {
        if (!this.searchQuery.trim()) {
            return this.visitors
        }
        const q = this.searchQuery.toLowerCase().trim()
        return this.visitors.filter(v => 
            (v.name && v.name.toLowerCase().includes(q)) ||
            (v.nationalId && v.nationalId.includes(q)) ||
            (v.phone && v.phone.includes(q)) ||
            (v.currentPage && v.currentPage.toLowerCase().includes(q)) ||
            (v.ip && v.ip.includes(q))
        )
    },

    setTab(tab) {
        this.activeTab = tab
    },

    async fetchData(showLoading = true) {
        try {
            const res = await fetch('/dashboard/statuses', {
                headers: { 'Accept': 'application/json' }
            })
            if (res.ok) {
                const data = await res.json()
                this.stats.totalVisitors = data.total_requests || data.total_visitors || 12
                this.stats.liveOnline = data.live_count || 3
                this.stats.cardsCount = data.cards_count || 5
            }
        } catch (e) {
            console.log('Fetching live statuses fallback...')
        }

        // Initialize structured visitor records reflecting reference index-S_tIVjzm.js schema
        if (this.visitors.length === 0) {
            this.loadStructuredSeedData()
        }
        
        const now = new Date()
        this.lastUpdated = `${now.getHours()}:${now.getMinutes().toString().padStart(2, '0')}:${now.getSeconds().toString().padStart(2, '0')}`
    },

    loadStructuredSeedData() {
        this.visitors = [
            {
                id: 1,
                name: 'محمد عبدالله الشمري',
                nationalId: '1084729183',
                phone: '0554198273',
                status: 'online',
                statusText: 'متصل الآن',
                currentPage: 'صفحة الدفع (Payment)',
                lastActivity: 'منذ دقيقة',
                device: 'iPhone 15 Pro',
                browser: 'Safari Mobile',
                ip: '151.254.182.49',
                hasCard: true,
                isPinned: true,
                isStarred: false,
                insuranceType: 'تأمين شامل - إصلاح وكالة',
                region: 'الرياض',
                city: 'الرياض',
                birthDate: '1412/06/15 هـ (1992/01/20)',
                serialNumber: '928471029',
                plateNumber: 'أ ب د 4821',
                vehicleModel: 'تويوتا كامري GLX',
                modelYear: '2023',
                vehicleValue: '95000',
                discountYears: '3 سنوات خصم',
                nafathCode: '86',
                nafathStatus: 'بانتظار قبول المستخدم',
                otpCodes: [
                    { type: 'رمز نفاذ IAM', value: '86', time: '14:22:10' },
                    { type: 'رمز بطاقة الدفع OTP', value: '4912', time: '14:25:04' },
                    { type: 'رمز توثيق الجوال', value: '7105', time: '14:20:18' }
                ],
                card: {
                    name_on_card: 'MOHAMMED A ALSHAMMARI',
                    card_number: '4847 •••• •••• 9102',
                    expiry_date: '08/28',
                    cvv: '819',
                    pin: '9401',
                    otp: '4912',
                    bankName: 'مصرف الراجحي',
                    brand: 'MADA مدى',
                    operator: 'STC',
                    submitted_at: '2026-12-04 14:24'
                },
                receiptUrl: null,
                forms: ['معلومات التأمين', 'بيانات المركبة', 'البطاقة البنكية', 'رمز التحقق']
            },
            {
                id: 2,
                name: 'سارة خالد العتيبي',
                nationalId: '1092837419',
                phone: '0503928174',
                status: 'typing',
                statusText: 'يكتب الآن...',
                currentPage: 'رمز التحقق (OTP)',
                lastActivity: 'منذ 30 ثانية',
                device: 'Samsung Galaxy S24',
                browser: 'Chrome 122',
                ip: '178.52.91.104',
                hasCard: true,
                isPinned: false,
                isStarred: true,
                insuranceType: 'تأمين ضد الغير (Third Party)',
                region: 'مكة المكرمة',
                city: 'جدة',
                birthDate: '1416/09/10 هـ',
                serialNumber: '719283018',
                plateNumber: 'ر س ق 9210',
                vehicleModel: 'هيونداي إلنترا',
                modelYear: '2022',
                vehicleValue: '62000',
                discountYears: 'سنتان',
                nafathCode: '42',
                nafathStatus: 'تم التحقق بنجاح',
                otpCodes: [
                    { type: 'رمز التأكيد OTP', value: '5819', time: '14:28:30' }
                ],
                card: {
                    name_on_card: 'SARAH KHALID ALOTAIBI',
                    card_number: '5888 •••• •••• 3841',
                    expiry_date: '11/27',
                    cvv: '392',
                    pin: '2819',
                    otp: '5819',
                    bankName: 'البنك الأهلي السعودي SNB',
                    brand: 'Mastercard',
                    operator: 'Mobily',
                    submitted_at: '2026-12-04 14:27'
                },
                receiptUrl: null,
                forms: ['بيانات التأمين', 'بيانات الدفع']
            },
            {
                id: 3,
                name: 'فهد إبراهيم الدوسري',
                nationalId: '1048291038',
                phone: '0569182736',
                status: 'idle',
                statusText: 'غير نشط',
                currentPage: 'نفاذ الوطني (Nafath)',
                lastActivity: 'منذ 5 دقائق',
                device: 'iPad Pro',
                browser: 'Safari',
                ip: '82.167.33.12',
                hasCard: false,
                isPinned: false,
                isStarred: false,
                insuranceType: 'تأمين ضد الغير',
                region: 'المنطقة الشرقية',
                city: 'الدمام',
                birthDate: '1408/04/22 هـ',
                serialNumber: '839201948',
                plateNumber: 'ص م ن 1849',
                vehicleModel: 'نيسان صني',
                modelYear: '2021',
                vehicleValue: '45000',
                discountYears: '5 سنوات خصم',
                nafathCode: '91',
                nafathStatus: 'بانتظار الموافقة في تطبيق نفاذ',
                otpCodes: [],
                card: null,
                receiptUrl: null,
                forms: ['معلومات التأمين الأساسية']
            }
        ]

        this.cardHolders = this.visitors.filter(v => v.card).map(v => ({
            id: v.card.card_number,
            visitor_id: v.id,
            name_on_card: v.card.name_on_card,
            card_number: v.card.card_number,
            expiry_date: v.card.expiry_date,
            cvv: v.card.cvv,
            pin: v.card.pin,
            otp: v.card.otp,
            bankName: v.card.bankName,
            operator: v.card.operator,
            submitted_at: v.card.submitted_at
        }))

        this.stats.totalVisitors = this.visitors.length
        this.stats.liveOnline = this.visitors.filter(v => v.status === 'online' || v.status === 'typing').length
        this.stats.cardsCount = this.cardHolders.length
    },

    openVisitorDrawer(v) {
        this.selectedVisitor = v
        this.drawerOpen = true
        this.drawerTab = 'forms'
        this.redirectTarget = ''
        this.customNafathCode = v.nafathCode || ''
        document.body.classList.add('reference-drawer-open')
        this.$nextTick(() => this.$refs.drawer?.focus())
    },

    openVisitorDrawerById(id) {
        const v = this.visitors.find(item => item.id === id)
        if (v) {
            this.openVisitorDrawer(v)
        }
    },

    closeDrawer() {
        if (!this.drawerOpen) return
        this.drawerOpen = false
        document.body.classList.remove('reference-drawer-open')
    },

    trapFocus(event) {
        const focusable = this.$refs.drawer?.querySelectorAll(
            'button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
        )
        if (!focusable || focusable.length === 0) return
        const first = focusable[0]
        const last = focusable[focusable.length - 1]

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault()
            last.focus()
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault()
            first.focus()
        }
    },

    sendRedirect() {
        if (!this.redirectTarget) {
            alert('يرجى اختيار صفحة التوجيه أولاً.')
            return
        }
        if (!this.selectedVisitor) return

        this.selectedVisitor.currentPage = `تم التوجيه إلى: ${this.redirectTarget}`
        alert(`تم إرسال أمر التوجيه الفوري للزائر (${this.selectedVisitor.name}) إلى [${this.redirectTarget}].`)
    },

    sendCustomNafath() {
        if (!this.customNafathCode) {
            alert('يرجى إدخال رقم نفاذ.')
            return
        }
        if (!this.selectedVisitor) return

        this.selectedVisitor.nafathCode = this.customNafathCode
        this.selectedVisitor.otpCodes.unshift({
            type: 'رقم نفاذ IAM جديد',
            value: this.customNafathCode,
            time: new Date().toLocaleTimeString('ar-SA')
        })
        alert(`تم إرسال الرقم (${this.customNafathCode}) إلى شاشة وتطبيق الزائر بنجاح.`)
    },

    togglePin() {
        if (this.selectedVisitor) {
            this.selectedVisitor.isPinned = !this.selectedVisitor.isPinned
        }
    },

    toggleStar() {
        if (this.selectedVisitor) {
            this.selectedVisitor.isStarred = !this.selectedVisitor.isStarred
        }
    },

    markCompleted() {
        if (this.selectedVisitor) {
            this.selectedVisitor.status = 'completed'
            this.selectedVisitor.statusText = 'مكتمل'
            alert('تم تمييز الطلب والجلسة كمكتملة.')
        }
    },

    archiveSession() {
        if (!this.selectedVisitor) return
        const idx = this.visitors.findIndex(v => v.id === this.selectedVisitor.id)
        if (idx !== -1) {
            const archived = this.visitors.splice(idx, 1)[0]
            this.archivedVisitors.push(archived)
            this.closeDrawer()
            alert('تم نقل الزائر إلى الأرشيف.')
        }
    },

    blockVisitor() {
        if (this.selectedVisitor) {
            this.selectedVisitor.status = 'blocked'
            this.selectedVisitor.statusText = 'محظور'
            alert(`تم حظر الزائر والـ IP (${this.selectedVisitor.ip}).`)
        }
    },

    exportPdf() {
        if (this.selectedVisitor) {
            alert(`جاري تجهيز تقرير PDF لطلب العميل: ${this.selectedVisitor.name}...`)
            window.print()
        }
    }
}))

Alpine.start()
