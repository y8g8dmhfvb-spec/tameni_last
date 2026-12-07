<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>بطاقات المستخدمين — طباعة وتصدير</title>
    
    <!-- Authentic Arabic Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Noto+Kufi+Arabic:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Noto Kufi Arabic', 'IBM Plex Sans Arabic', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f8fafc;
            color: #111827;
            padding: 16px;
            direction: rtl;
        }

        [x-cloak] { display: none !important; }

        .admin-cards-print-page {
            min-height: 100vh;
            background: #fff;
            color: #111827;
            padding: 16px;
            max-width: 1200px;
            margin: 0 auto;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .admin-cards-print-toolbar {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 12px;
            background: #ffffff;
        }

        .admin-cards-print-toolbar .h1 {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
        }

        .admin-cards-print-toolbar .meta {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
        }

        .admin-cards-print-toolbar .actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            border: 1px solid #d1d5db;
            background: #fff;
            color: #111827;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 13px;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn:hover {
            background: #f1f5f9;
        }

        .btn.primary {
            background: #0088eb;
            border-color: #0088eb;
            color: #fff;
        }

        .btn.primary:hover {
            background: #0284c7;
        }

        .admin-cards-print-filters {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 12px 20px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 16px;
            background: #f8fafc;
        }

        .admin-cards-print-filters .filter-row {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .admin-cards-print-filters .filter-label {
            font-size: 12px;
            font-weight: 700;
            color: #374151;
        }

        .admin-cards-print-filters .filter-input {
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 13px;
            min-width: 140px;
            min-height: 44px;
            font-family: inherit;
        }

        .admin-cards-print-filters .filter-search {
            min-width: 240px;
        }

        .admin-cards-print-filters .filter-select {
            min-width: 180px;
            cursor: pointer;
            min-height: 44px;
            background: #fff;
            font-family: inherit;
        }

        .admin-cards-print-filters .filter-actions {
            margin-right: auto;
        }

        /* Cards Grid Layout */
        .cards-a4 {
            width: 100%;
            margin: 0 auto;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 16px;
        }

        .payment-card-container {
            direction: rtl;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            background: #fff;
            padding: 20px;
            page-break-inside: avoid;
        }

        /* Credit card realistic simulation */
        .credit-card-box {
            direction: ltr;
            border-radius: 14px;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #fff;
            padding: 18px;
            position: relative;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            margin-bottom: 14px;
        }

        .credit-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .card-chip {
            width: 40px;
            height: 30px;
            background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
            border-radius: 6px;
            border: 1px solid #f59e0b;
        }

        .bank-badge {
            background: rgba(255, 255, 255, 0.15);
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #f1f5f9;
        }

        .card-number-display {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 19px;
            letter-spacing: 2px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 16px;
            text-align: center;
        }

        .card-details {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .card-detail {
            display: flex;
            flex-direction: column;
        }

        .card-label {
            font-size: 10px;
            color: #94a3b8;
            text-transform: uppercase;
            font-weight: 600;
        }

        .card-value {
            font-size: 13px;
            font-weight: 800;
            color: #ffffff;
        }

        .card-footer-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
            direction: rtl;
        }

        .card-footer-info .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
        }

        .pair {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .pair .k {
            color: #64748b;
            font-weight: 700;
        }

        .pair .v {
            color: #0f172a;
            font-weight: 800;
        }

        .badge-status {
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 800;
        }

        .badge-approved { background: #dcfce7; color: #15803d; }
        .badge-pending { background: #fef9c3; color: #a16207; }
        .badge-declined { background: #fee2e2; color: #b91c1c; }

        /* Table View */
        .cards-table-wrap {
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-top: 12px;
        }

        .cards-table {
            width: 100%;
            border-collapse: collapse;
            text-align: right;
        }

        .cards-table th, .cards-table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 10px 12px;
            font-size: 12px;
        }

        .cards-table th {
            background: #f8fafc;
            font-weight: 800;
            color: #334155;
            position: sticky;
            top: 0;
        }

        .cell-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-weight: 700;
            direction: ltr;
            text-align: left;
        }

        /* Print Media Styles Matching Reference Bundle */
        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .admin-cards-print-page {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }

            .no-print {
                display: none !important;
            }

            html, body {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .payment-card-container {
                box-shadow: none;
                border: 1px solid #cbd5e1;
                page-break-inside: avoid;
            }

            .credit-card-box {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .cards-table-wrap {
                border: none;
            }
        }
    </style>
</head>
<body>

<div class="admin-cards-print-page" x-data="cardsPrintApp()">
    
    <!-- Header / Toolbar (no-print) -->
    <div class="admin-cards-print-toolbar no-print">
        <div class="title">
            <div class="h1">بطاقات المستخدمين — طباعة وتصدير</div>
            <div class="meta">
                تاريخ التصدير: {{ $exportDate }} • 
                العدد المعروض: <span x-text="filteredCards.length"></span> 
                (من إجمالي {{ count($cardHolders) }})
            </div>
        </div>
        <div class="actions">
            <a href="{{ route('dashboard') }}" class="btn">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                العودة للوحة
            </a>
            <button type="button" class="btn" @click="viewMode = (viewMode === 'grid' ? 'table' : 'grid')">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                <span x-text="viewMode === 'grid' ? 'عرض كجدول' : 'عرض كبطاقات'"></span>
            </button>
            <button type="button" class="btn primary" @click="window.print()">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                طباعة البطاقات
            </button>
        </div>
    </div>

    <!-- Filters Section (no-print) -->
    <div class="admin-cards-print-filters no-print">
        <div class="filter-row">
            <label class="filter-label">بحث سريع</label>
            <input type="text" x-model="search" placeholder="الاسم، الهوية، رقم البطاقة، البنك..." class="filter-input filter-search">
        </div>

        <div class="filter-row">
            <label class="filter-label">البنك</label>
            <select x-model="selectedBank" class="filter-input filter-select">
                <option value="">جميع البنوك</option>
                <template x-for="b in banks" :key="b">
                    <option :value="b" x-text="b"></option>
                </template>
            </select>
        </div>

        <div class="filter-row">
            <label class="filter-label">الحالة</label>
            <select x-model="selectedStatus" class="filter-input filter-select">
                <option value="">جميع الحالات</option>
                <option value="approved">مؤكد / معتمد</option>
                <option value="pending">قيد الانتظار</option>
                <option value="declined">ملغي / مرفوض</option>
            </select>
        </div>

        <div class="filter-actions">
            <button type="button" class="btn" @click="resetFilters()" x-show="search || selectedBank || selectedStatus">
                إعادة ضبط الفلاتر
            </button>
        </div>
    </div>

    <!-- View 1: Grid Mode (Visual Cards) -->
    <div class="cards-a4" x-show="viewMode === 'grid'">
        <div class="cards-grid">
            <template x-for="c in filteredCards" :key="c.id">
                <div class="payment-card-container">
                    
                    <!-- Credit Card Visual Simulation -->
                    <div class="credit-card-box">
                        <div class="credit-card-header">
                            <div class="card-chip"></div>
                            <span class="bank-badge" x-text="c.bankName || 'البنك المحلي'"></span>
                        </div>
                        
                        <div class="card-number-display" x-text="formatCardNumber(c.card_number)"></div>

                        <div class="card-details">
                            <div class="card-detail">
                                <span class="card-label">CARDHOLDER</span>
                                <span class="card-value" x-text="c.name_on_card || 'حامل البطاقة'"></span>
                            </div>
                            <div class="card-detail">
                                <span class="card-label">EXPIRES</span>
                                <span class="card-value" x-text="c.expiry_date || 'MM/YY'"></span>
                            </div>
                            <div class="card-detail">
                                <span class="card-label">CVV</span>
                                <span class="card-value" x-text="c.cvv || '***'"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Metadata & Customer Info -->
                    <div class="card-footer-info">
                        <div class="row">
                            <div class="pair">
                                <span class="k">العميل:</span>
                                <span class="v" x-text="c.visitor ? c.visitor.name : '—'"></span>
                            </div>
                            <div class="pair">
                                <span class="k">الجوال:</span>
                                <span class="v font-mono" x-text="c.visitor ? c.visitor.phone : '—'"></span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="pair">
                                <span class="k">رقم الهوية:</span>
                                <span class="v font-mono" x-text="c.visitor ? c.visitor.identity_number : '—'"></span>
                            </div>
                            <div class="pair">
                                <span class="k">رمز OTP:</span>
                                <span class="v font-mono text-red-600 font-bold" x-text="c.otp || '—'"></span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="pair">
                                <span class="k">تاريخ الإدخال:</span>
                                <span class="v" x-text="c.submitted_at || '—'"></span>
                            </div>
                            <div>
                                <span class="badge-status badge-approved" x-show="c.card_status === 'approved' || c.status === 'approved'">مؤكد</span>
                                <span class="badge-status badge-declined" x-show="c.card_status === 'declined' || c.status === 'declined'">ملغي</span>
                                <span class="badge-status badge-pending" x-show="!c.card_status || c.card_status === 'pending'">قيد الانتظار</span>
                            </div>
                        </div>
                    </div>

                </div>
            </template>
        </div>

        <template x-if="filteredCards.length === 0">
            <div style="text-align: center; padding: 48px; color: #64748b;">
                لا توجد بطاقات مطابقة لخيارات البحث المحددة.
            </div>
        </template>
    </div>

    <!-- View 2: Table Mode -->
    <div class="cards-table-wrap" x-show="viewMode === 'table'" x-cloak>
        <table class="cards-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>رقم البطاقة</th>
                    <th>اسم حامل البطاقة</th>
                    <th>الانتهاء</th>
                    <th>CVV</th>
                    <th>البنك</th>
                    <th>العميل</th>
                    <th>الجوال</th>
                    <th>الهوية</th>
                    <th>رمز التحقق</th>
                    <th>تاريخ الإدخال</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(c, idx) in filteredCards" :key="c.id">
                    <tr>
                        <td x-text="idx + 1"></td>
                        <td class="cell-mono" x-text="formatCardNumber(c.card_number)"></td>
                        <td x-text="c.name_on_card || '—'"></td>
                        <td class="cell-mono" x-text="c.expiry_date || '—'"></td>
                        <td class="cell-mono" x-text="c.cvv || '—'"></td>
                        <td x-text="c.bankName || 'البنك المحلي'"></td>
                        <td x-text="c.visitor ? c.visitor.name : '—'"></td>
                        <td class="cell-mono" x-text="c.visitor ? c.visitor.phone : '—'"></td>
                        <td class="cell-mono" x-text="c.visitor ? c.visitor.identity_number : '—'"></td>
                        <td class="cell-mono font-bold" style="color: #dc2626;" x-text="c.otp || '—'"></td>
                        <td x-text="c.submitted_at || '—'"></td>
                        <td>
                            <span class="badge-status badge-approved" x-show="c.card_status === 'approved' || c.status === 'approved'">مؤكد</span>
                            <span class="badge-status badge-declined" x-show="c.card_status === 'declined' || c.status === 'declined'">ملغي</span>
                            <span class="badge-status badge-pending" x-show="!c.card_status || c.card_status === 'pending'">قيد الانتظار</span>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

</div>

<script>
function cardsPrintApp() {
    return {
        viewMode: 'grid',
        search: '',
        selectedBank: '',
        selectedStatus: '',
        allCards: @json($cardHolders ?? []),
        
        get banks() {
            const list = new Set();
            this.allCards.forEach(c => {
                if (c.bankName) list.add(c.bankName);
            });
            return Array.from(list);
        },

        get filteredCards() {
            const q = this.search.trim().toLowerCase();
            return this.allCards.filter(c => {
                if (this.selectedBank && c.bankName !== this.selectedBank) return false;
                if (this.selectedStatus) {
                    const st = c.card_status || c.status || 'pending';
                    if (st !== this.selectedStatus) return false;
                }
                if (!q) return true;
                
                const cardNum = (c.card_number || '').replace(/\s+/g, '');
                const name = (c.name_on_card || '').toLowerCase();
                const bank = (c.bankName || '').toLowerCase();
                const clientName = (c.visitor && c.visitor.name ? c.visitor.name : '').toLowerCase();
                const clientPhone = (c.visitor && c.visitor.phone ? c.visitor.phone : '');
                const clientNID = (c.visitor && c.visitor.identity_number ? c.visitor.identity_number : '');

                return cardNum.includes(q)
                    || name.includes(q)
                    || bank.includes(q)
                    || clientName.includes(q)
                    || clientPhone.includes(q)
                    || clientNID.includes(q);
            });
        },

        formatCardNumber(num) {
            if (!num) return '•••• •••• •••• ••••';
            const clean = String(num).replace(/\D/g, '');
            return clean.replace(/(\d{4})(?=\d)/g, '$1 ');
        },

        resetFilters() {
            this.search = '';
            this.selectedBank = '';
            this.selectedStatus = '';
        }
    };
}
</script>

</body>
</html>
