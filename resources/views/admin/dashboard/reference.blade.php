<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>لوحة التحكم المرجعية المتطابقة — {{ config('app.name', 'Tameen') }}</title>
    @vite([
        'resources/css/admin.css',
        'resources/css/reference-dashboard.css',
        'resources/js/reference-dashboard.js',
    ])
</head>

<body class="reference-dashboard-body">
    {{-- Initial server-rendered payload from InsuranceRequest, Client, and Cards database --}}
    <div id="reference-server-payload" 
         data-visitors='@json($initialVisitors ?? [])'
         data-cardholders='@json($initialCardHolders ?? [])'
         data-stats='@json($stats ?? ["totalVisitors" => 0, "liveOnline" => 0, "cardsCount" => 0])'
         style="display: none;"></div>

    <div class="reference-dashboard" x-data="referenceDashboard"
        x-on:keydown.escape.window="closeDrawer()">
        
        <!-- Header -->
        <header class="reference-header">
            <div class="reference-header__stats" aria-label="مؤشرات الزوار والبطاقات">
                <div class="reference-stat reference-stat--blue">
                    <span class="reference-stat__label">إجمالي الزوار</span>
                    <strong class="reference-stat__value" x-text="stats.totalVisitors">0</strong>
                </div>
                <div class="reference-stat reference-stat--green">
                    <span class="reference-stat__label">المتصلون الآن</span>
                    <strong class="reference-stat__value" x-text="stats.liveOnline">0</strong>
                </div>
                <div class="reference-stat reference-stat--purple">
                    <span class="reference-stat__label">بطاقات الدفع</span>
                    <strong class="reference-stat__value" x-text="stats.cardsCount">0</strong>
                </div>
            </div>

            <div class="reference-header__search">
                <label class="reference-visually-hidden" for="reference-search">البحث في الزوار والنماذج</label>
                <svg aria-hidden="true" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m16 16 4 4"></path>
                </svg>
                <input id="reference-search" type="search" placeholder="بحث بالاسم، الهوية، الجوال، أو نوع النموذج..."
                    x-model="searchQuery">
            </div>

            <div class="reference-header__actions">
                <button class="reference-icon" type="button" aria-label="تحديث البيانات" x-on:click="fetchData()" :title="'تحديث فوري'">
                    <svg aria-hidden="true" viewBox="0 0 24 24">
                        <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                        <path d="M3 3v5h5"></path>
                        <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"></path>
                        <path d="M16 21h5v-5"></path>
                    </svg>
                </button>
                <span class="reference-count" x-text="'تحديث: ' + lastUpdated"></span>
            </div>
        </header>

        <!-- Main Body -->
        <main class="reference-main">
            <!-- Navigation Tabs Matching Reference Bundle -->
            <div class="reference-tabs" role="tablist" aria-label="أقسام لوحة التحكم">
                <button class="reference-tab" id="reference-tab-visitors" role="tab" type="button"
                    x-bind:class="{ 'is-active': activeTab === 'visitors' }"
                    x-bind:aria-selected="activeTab === 'visitors'"
                    aria-controls="reference-panel-visitors"
                    x-on:click="setTab('visitors')">
                    الزوار
                    <span class="reference-badge" x-text="filteredVisitors.length"></span>
                </button>
                <button class="reference-tab" id="reference-tab-cards" role="tab" type="button"
                    x-bind:class="{ 'is-active': activeTab === 'cards' }"
                    x-bind:aria-selected="activeTab === 'cards'"
                    aria-controls="reference-panel-cards"
                    x-on:click="setTab('cards')">
                    البطاقات
                    <span class="reference-badge reference-badge--purple" x-text="cardHolders.length"></span>
                </button>
                <button class="reference-tab" id="reference-tab-archive" role="tab" type="button"
                    x-bind:class="{ 'is-active': activeTab === 'archive' }"
                    x-bind:aria-selected="activeTab === 'archive'"
                    aria-controls="reference-panel-archive"
                    x-on:click="setTab('archive')">
                    الأرشيف
                    <span class="reference-badge reference-badge--gray" x-text="archivedVisitors.length"></span>
                </button>
            </div>

            <!-- Tab 1: Visitors Panel -->
            <section class="reference-panel" id="reference-panel-visitors" role="tabpanel"
                aria-labelledby="reference-tab-visitors"
                x-show="activeTab === 'visitors'" x-cloak>
                <div class="reference-card">
                    <div class="reference-card__heading">
                        <div>
                            <h1>قائمة الزوار المتصلين وطلبات التأمين الفعلية</h1>
                            <p>مراقبة حية لنشاط الزوار وحالة النماذج المدخلة من صفحات التأمين</p>
                        </div>
                    </div>

                    <!-- Visitors List Table -->
                    <div class="reference-table-wrapper" x-show="filteredVisitors.length > 0">
                        <table class="reference-table">
                            <thead>
                                <tr>
                                    <th>الحالة</th>
                                    <th>الزائر / الاسم</th>
                                    <th>الهوية / الإقامة</th>
                                    <th>الجوال</th>
                                    <th>الصفحة الحالية / النموذج</th>
                                    <th>الجهاز والمتصفح</th>
                                    <th>البطاقة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="v in filteredVisitors" :key="v.id">
                                    <tr class="reference-table-row" :class="{'is-selected': selectedVisitor && selectedVisitor.id === v.id}">
                                        <td>
                                            <span class="reference-status-dot" :class="'status--' + v.status" :title="v.statusText"></span>
                                            <span class="reference-status-text" x-text="v.statusText"></span>
                                        </td>
                                        <td>
                                            <strong x-text="v.name || 'عميل #' + v.id"></strong>
                                            <div class="reference-meta" x-text="'IP: ' + (v.ip || '—')"></div>
                                        </td>
                                        <td>
                                            <span class="reference-tag" x-text="v.nationalId || '—'"></span>
                                        </td>
                                        <td dir="ltr" class="text-right" x-text="v.phone || '—'"></td>
                                        <td>
                                            <span class="reference-badge reference-badge--blue" x-text="v.currentPage || 'صفحة التأمين'"></span>
                                            <div class="reference-meta" x-text="'آخر نشاط: ' + v.lastActivity"></div>
                                        </td>
                                        <td>
                                            <span x-text="v.device || 'هاتف محمول'"></span>
                                            <div class="reference-meta" x-text="v.browser || 'متصفح الزائر'"></div>
                                        </td>
                                        <td>
                                            <template x-if="v.hasCard">
                                                <span class="reference-badge reference-badge--success">مسجلة</span>
                                            </template>
                                            <template x-if="!v.hasCard">
                                                <span class="reference-meta">لا توجد</span>
                                            </template>
                                        </td>
                                        <td>
                                            <button class="reference-btn reference-btn--sm" type="button" x-on:click="openVisitorDrawer(v)">
                                                عرض التفاصيل
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div x-show="filteredVisitors.length === 0">
                        <x-admin.reference.empty-state message="لا يوجد زوار أو طلبات تأمين مسجلة حالياً." />
                    </div>
                </div>
            </section>

            <!-- Tab 2: Cards Panel -->
            <section class="reference-panel" id="reference-panel-cards" role="tabpanel"
                aria-labelledby="reference-tab-cards"
                x-show="activeTab === 'cards'" x-cloak>
                <div class="reference-card">
                    <div class="reference-card__heading">
                        <div>
                            <h1>حاملو البطاقات البنكية الفعلية</h1>
                            <p>استعراض بطاقات الدفع ومدى المرتبطة بطلبات التأمين مباشرة</p>
                        </div>
                    </div>

                    <div class="reference-table-wrapper" x-show="cardHolders.length > 0">
                        <table class="reference-table">
                            <thead>
                                <tr>
                                    <th>اسم حامل البطاقة</th>
                                    <th>رقم البطاقة</th>
                                    <th>تاريخ الانتهاء</th>
                                    <th>رمز الأمان CVV</th>
                                    <th>رمز الصراف PIN</th>
                                    <th>رمز التحقق OTP</th>
                                    <th>مشغل الجوال</th>
                                    <th>تاريخ الإدخال</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="c in cardHolders" :key="c.id">
                                    <tr>
                                        <td><strong x-text="c.name_on_card || 'غير محدد'"></strong></td>
                                        <td dir="ltr" class="text-right font-mono font-bold" x-text="c.card_number"></td>
                                        <td dir="ltr" x-text="c.expiry_date"></td>
                                        <td class="font-mono text-danger font-bold" x-text="c.cvv"></td>
                                        <td class="font-mono text-primary font-bold" x-text="c.pin || '—'"></td>
                                        <td class="font-mono text-success font-bold" x-text="c.otp || '—'"></td>
                                        <td><span class="reference-badge" x-text="c.operator || 'STC'"></span></td>
                                        <td class="reference-meta" x-text="c.submitted_at"></td>
                                        <td>
                                            <button class="reference-btn reference-btn--sm" type="button" x-on:click="openVisitorDrawerById(c.visitor_id)">
                                                فتح السجل
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div x-show="cardHolders.length === 0">
                        <x-admin.reference.empty-state message="لا توجد بطاقات مسجلة في قاعدة البيانات حالياً." />
                    </div>
                </div>
            </section>

            <!-- Tab 3: Archive Panel -->
            <section class="reference-panel" id="reference-panel-archive" role="tabpanel"
                aria-labelledby="reference-tab-archive"
                x-show="activeTab === 'archive'" x-cloak>
                <div class="reference-card">
                    <div class="reference-card__heading">
                        <div>
                            <h1>أرشيف الزوار والطلبات السابقة</h1>
                            <p>الجلسات والطلبات المنتهية والمؤرشفة</p>
                        </div>
                    </div>
                    <div class="reference-table-wrapper" x-show="archivedVisitors.length > 0">
                        <table class="reference-table">
                            <thead>
                                <tr>
                                    <th>الاسم</th>
                                    <th>الهوية</th>
                                    <th>نوع التأمين</th>
                                    <th>تاريخ الأرشفة</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="arc in archivedVisitors" :key="arc.id">
                                    <tr>
                                        <td x-text="arc.name"></td>
                                        <td x-text="arc.nationalId"></td>
                                        <td x-text="arc.insuranceType"></td>
                                        <td x-text="arc.lastActivity"></td>
                                        <td>
                                            <button class="reference-btn reference-btn--sm" x-on:click="restoreVisitor(arc)">
                                                استرجاع
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div x-show="archivedVisitors.length === 0">
                        <x-admin.reference.empty-state message="لا توجد سجلات مؤرشفة في الوقت الحالي." />
                    </div>
                </div>
            </section>
        </main>

        <!-- Drawer Backdrop -->
        <button class="reference-drawer-backdrop" type="button" aria-label="إغلاق الدرج"
            x-show="drawerOpen" x-on:click="closeDrawer()" x-cloak></button>

        <!-- Comprehensive Detail Drawer Matching index-S_tIVjzm.js -->
        <aside class="reference-drawer reference-drawer--wide" id="reference-drawer" role="dialog" aria-modal="true"
            aria-labelledby="reference-drawer-title" tabindex="-1" x-ref="drawer"
            x-show="drawerOpen" x-on:keydown.tab="trapFocus($event)" x-bind:aria-hidden="!drawerOpen" x-cloak>
            
            <template x-if="selectedVisitor">
                <div class="reference-drawer__inner">
                    <!-- Drawer Top Bar -->
                    <div class="reference-drawer__header">
                        <div>
                            <div class="reference-drawer__title-row">
                                <h2 id="reference-drawer-title" x-text="selectedVisitor.name || 'عميل #' + selectedVisitor.id"></h2>
                                <span class="reference-status-pill" :class="'status--' + selectedVisitor.status" x-text="selectedVisitor.statusText"></span>
                                <span class="reference-tag" x-text="'الهوية: ' + (selectedVisitor.nationalId || 'غير مدخلة')"></span>
                            </div>
                            <p class="reference-meta" x-text="'رقم الجوال: ' + (selectedVisitor.phone || '—') + ' | ' + selectedVisitor.device + ' | IP: ' + selectedVisitor.ip"></p>
                        </div>
                        <button class="reference-icon reference-drawer__close" type="button" aria-label="إغلاق الدرج"
                            x-ref="drawerClose" x-on:click="closeDrawer()">
                            <svg aria-hidden="true" viewBox="0 0 24 24">
                                <path d="m6 6 12 12M18 6 6 18"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Quick Admin Actions & Redirection Bar -->
                    <div class="reference-drawer__control-bar">
                        <div class="reference-control-group">
                            <label for="visitor-redirect-select">توجيه الزائر إلى:</label>
                            <select id="visitor-redirect-select" x-model="redirectTarget" class="reference-select">
                                <option value="">-- اختر صفحة التوجيه --</option>
                                <option value="0">الرئيسية (Home)</option>
                                <option value="1">البيانات الشخصية</option>
                                <option value="2">رقم الهوية</option>
                                <option value="3">التحقق من الهوية</option>
                                <option value="4">بيانات التأمين</option>
                                <option value="5">رمز التحقق (OTP)</option>
                                <option value="6">تأكيد OTP</option>
                                <option value="7">بيانات المركبة (Mojaz)</option>
                                <option value="8">اختيار العروض والأسعار</option>
                                <option value="9">OTP ثاني</option>
                                <option value="10">تأكيد OTP ثاني</option>
                                <option value="11">بوابة نفاذ (Nafath)</option>
                                <option value="12">الدفع والبطاقة (Payment)</option>
                            </select>
                            <button class="reference-btn reference-btn--primary" type="button" x-on:click="sendRedirect()">
                                توجيه فوري
                            </button>
                        </div>

                        <div class="reference-action-buttons">
                            <button class="reference-btn reference-btn--sm" :class="{'is-active': selectedVisitor.isPinned}" x-on:click="togglePin()">
                                📌 تثبيت
                            </button>
                            <button class="reference-btn reference-btn--sm" :class="{'is-active': selectedVisitor.isStarred}" x-on:click="toggleStar()">
                                ⭐ تمييز
                            </button>
                            <button class="reference-btn reference-btn--sm reference-btn--success" x-on:click="markCompleted()">
                                ✔ قبول واعتماد
                            </button>
                            <button class="reference-btn reference-btn--sm reference-btn--warning" x-on:click="archiveSession()">
                                📦 أرشفة
                            </button>
                            <button class="reference-btn reference-btn--sm reference-btn--danger" x-on:click="blockVisitor()">
                                ⛔ حظر
                            </button>
                            <button class="reference-btn reference-btn--sm" x-on:click="exportPdf()">
                                📄 تصدير PDF
                            </button>
                        </div>
                    </div>

                    <!-- Drawer Sub-Tabs: النماذج | طلبات SP | الدردشة -->
                    <div class="reference-drawer__tabs">
                        <button class="reference-subtab" :class="{'is-active': drawerTab === 'forms'}" x-on:click="drawerTab = 'forms'">
                            النماذج والمدخلات
                            <span class="reference-badge" x-text="selectedVisitor.forms ? selectedVisitor.forms.length : 0"></span>
                        </button>
                        <button class="reference-subtab" :class="{'is-active': drawerTab === 'cards'}" x-on:click="drawerTab = 'cards'">
                            البطاقة والدفع
                            <template x-if="selectedVisitor.card">
                                <span class="reference-badge reference-badge--success">1</span>
                            </template>
                        </button>
                        <button class="reference-subtab" :class="{'is-active': drawerTab === 'sp'}" x-on:click="drawerTab = 'sp'">
                            نفاذ و SP (IAM)
                        </button>
                        <button class="reference-subtab" :class="{'is-active': drawerTab === 'chat'}" x-on:click="drawerTab = 'chat'">
                            المحادثة المباشرة
                        </button>
                    </div>

                    <!-- Drawer Content Panels -->
                    <div class="reference-drawer__content">
                        
                        <!-- Panel A: Forms & Inquiry Details -->
                        <div x-show="drawerTab === 'forms'">
                            <!-- Booking & Personal Details Card -->
                            <div class="reference-detail-card">
                                <h3>معلومات طلب التأمين والبيانات الشخصية</h3>
                                <div class="reference-grid-2">
                                    <div><strong>الاسم الكامل:</strong> <span x-text="selectedVisitor.name || '—'"></span></div>
                                    <div><strong>رقم الهوية / الإقامة:</strong> <span x-text="selectedVisitor.nationalId || '—'"></span></div>
                                    <div><strong>رقم الجوال:</strong> <span dir="ltr" x-text="selectedVisitor.phone || '—'"></span></div>
                                    <div><strong>تاريخ الميلاد:</strong> <span x-text="selectedVisitor.birthDate || '—'"></span></div>
                                    <div><strong>نوع التأمين:</strong> <span x-text="selectedVisitor.insuranceType || 'ضد الغير'"></span></div>
                                    <div><strong>المنطقة والمدينة:</strong> <span x-text="(selectedVisitor.region || 'الرياض') + ' - ' + (selectedVisitor.city || 'الرياض')"></span></div>
                                </div>
                            </div>

                            <!-- Vehicle & Mojaz Details Card -->
                            <div class="reference-detail-card">
                                <h3>بيانات المركبة واستعلام المرور (موجز Mojaz)</h3>
                                <div class="reference-grid-2">
                                    <div><strong>الرقم التسلسلي / الجمركي:</strong> <span x-text="selectedVisitor.serialNumber || '—'"></span></div>
                                    <div><strong>رقم اللوحة / النوع:</strong> <span x-text="selectedVisitor.plateNumber || '—'"></span></div>
                                    <div><strong>الماركة والموديل:</strong> <span x-text="selectedVisitor.vehicleModel || '—'"></span></div>
                                    <div><strong>سنة الصنع:</strong> <span x-text="selectedVisitor.modelYear || '—'"></span></div>
                                    <div><strong>قيمة المركبة التقديرية:</strong> <span x-text="selectedVisitor.vehicleValue ? selectedVisitor.vehicleValue + ' ر.س' : '—'"></span></div>
                                    <div><strong>سنوات عدم وجود مطالبات:</strong> <span x-text="selectedVisitor.discountYears || 'سنة واحدة'"></span></div>
                                </div>
                            </div>

                            <!-- Verification Codes History -->
                            <div class="reference-detail-card">
                                <h3>رموز التحقق المدخلة من العميل (OTP & SMS)</h3>
                                <div class="reference-codes-list">
                                    <template x-if="selectedVisitor.otpCodes && selectedVisitor.otpCodes.length > 0">
                                        <div class="reference-grid-3">
                                            <template x-for="code in selectedVisitor.otpCodes" :key="code.time + code.value">
                                                <div class="reference-code-box">
                                                    <span class="reference-code-type" x-text="code.type"></span>
                                                    <strong class="reference-code-val" x-text="code.value"></strong>
                                                    <span class="reference-meta" x-text="code.time"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                    <template x-if="!selectedVisitor.otpCodes || selectedVisitor.otpCodes.length === 0">
                                        <p class="reference-meta">لم يتم إدخال رموز تحقق لهذا الطلب بعد.</p>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Panel B: Cards & Payment Details -->
                        <div x-show="drawerTab === 'cards'">
                            <template x-if="selectedVisitor.card">
                                <div class="reference-payment-details">
                                    <!-- Visual Credit Card Display -->
                                    <div class="reference-credit-card">
                                        <div class="reference-credit-card__chip"></div>
                                        <div class="reference-credit-card__number" x-text="selectedVisitor.card.card_number"></div>
                                        <div class="reference-credit-card__bottom">
                                            <div>
                                                <div class="reference-credit-card__label">حامل البطاقة</div>
                                                <div class="reference-credit-card__val" x-text="selectedVisitor.card.name_on_card"></div>
                                            </div>
                                            <div>
                                                <div class="reference-credit-card__label">الانتهاء</div>
                                                <div class="reference-credit-card__val" dir="ltr" x-text="selectedVisitor.card.expiry_date"></div>
                                            </div>
                                            <div>
                                                <div class="reference-credit-card__label">CVV</div>
                                                <div class="reference-credit-card__val text-danger" x-text="selectedVisitor.card.cvv"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bank & Card Parameters Grid -->
                                    <div class="reference-detail-card mt-4">
                                        <h3>تفاصيل عملية الدفع والبطاقة</h3>
                                        <div class="reference-grid-2">
                                            <div><strong>اسم البنك:</strong> <span x-text="selectedVisitor.card.bankName || 'البنك المحلي'"></span></div>
                                            <div><strong>نوع البطاقة:</strong> <span class="reference-badge reference-badge--purple" x-text="selectedVisitor.card.brand || 'MADA مدى'"></span></div>
                                            <div><strong>رمز سري الصراف (PIN):</strong> <strong class="text-primary font-mono" x-text="selectedVisitor.card.pin || '—'"></strong></div>
                                            <div><strong>رمز التحقق البنكي (OTP):</strong> <strong class="text-success font-mono" x-text="selectedVisitor.card.otp || '—'"></strong></div>
                                            <div><strong>مشغل شبكة الجوال:</strong> <span x-text="selectedVisitor.card.operator || 'STC'"></span></div>
                                            <div><strong>وقت تقديم البطاقة:</strong> <span x-text="selectedVisitor.card.submitted_at || '—'"></span></div>
                                        </div>
                                    </div>

                                    <!-- Bank Transfer Receipt (if available) -->
                                    <template x-if="selectedVisitor.receiptUrl">
                                        <div class="reference-detail-card">
                                            <h3>إيصال التحويل البنكي</h3>
                                            <div class="reference-receipt-preview">
                                                <img :src="selectedVisitor.receiptUrl" alt="إيصال التحويل">
                                                <a :href="selectedVisitor.receiptUrl" target="_blank" class="reference-btn reference-btn--sm mt-2">فتح الإيصال بالحجم الكامل</a>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <template x-if="!selectedVisitor.card">
                                <div class="reference-empty">
                                    <p>لم يقم هذا الزائر بإدخال بيانات بطاقة دفع أو تحويل بنكي حتى الآن.</p>
                                </div>
                            </template>
                        </div>

                        <!-- Panel C: Nafath / IAM / SP -->
                        <div x-show="drawerTab === 'sp'">
                            <div class="reference-detail-card">
                                <h3>خدمة النفاذ الوطني الموحد (نفاذ IAM / SP)</h3>
                                <p class="reference-meta">التحكم في خطوات تسجيل الدخول عبر تطبيق نفاذ ومتابعة التأكيد للعميل</p>
                                
                                <div class="reference-nafath-box mt-3">
                                    <div class="reference-nafath-number">
                                        <span>رقم التأكيد المرتبط بنفاذ:</span>
                                        <strong class="display-number" x-text="selectedVisitor.nafathCode || '—'"></strong>
                                    </div>
                                    <div class="reference-nafath-actions">
                                        <input type="number" placeholder="أدخل رقماً جديداً (مثلاً: 25)" x-model="customNafathCode" class="reference-input">
                                        <button class="reference-btn reference-btn--primary" type="button" x-on:click="sendCustomNafath()">
                                            تحديث الرقم في النظام
                                        </button>
                                    </div>
                                </div>

                                <div class="reference-grid-2 mt-4">
                                    <div><strong>حالة الطلب في نفاذ:</strong> <span class="reference-badge reference-badge--warning" x-text="selectedVisitor.nafathStatus || 'بانتظار قبول المستخدم'"></span></div>
                                    <div><strong>اسم المستخدم / الهوية:</strong> <span x-text="selectedVisitor.nationalId || '—'"></span></div>
                                </div>
                            </div>
                        </div>

                        <!-- Panel D: Live Chat -->
                        <div x-show="drawerTab === 'chat'">
                            <div class="reference-detail-card">
                                <h3>الدردشة والدعم اللحظي مع الزائر</h3>
                                <div class="reference-chat-window">
                                    <div class="reference-chat-messages">
                                        <div class="reference-chat-bubble reference-chat-bubble--system">بدأت الجلسة تلقائياً للطلب #<span x-text="selectedVisitor.id"></span></div>
                                        <div class="reference-chat-bubble reference-chat-bubble--visitor">مرحباً، أتابع طلب التأمين الخاص بي</div>
                                        <div class="reference-chat-bubble reference-chat-bubble--admin">أهلاً بك، تم استلام بياناتك وجاري معالجة الطلب</div>
                                    </div>
                                    <div class="reference-chat-input-bar">
                                        <input type="text" placeholder="اكتب رداً مباشراً للزائر..." class="reference-input">
                                        <button class="reference-btn reference-btn--primary" type="button">إرسال</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </template>
        </aside>
    </div>
</body>

</html>
