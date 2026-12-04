<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>معاينة لوحة التحكم — {{ config('app.name', 'Tameen') }}</title>
    @vite([
        'resources/css/admin.css',
        'resources/css/reference-dashboard.css',
        'resources/js/reference-dashboard.js',
    ])
</head>

<body class="reference-dashboard-body">
    <div class="reference-dashboard" x-data="referenceDashboard"
        x-on:keydown.escape.window="closeDrawer()">
        <header class="reference-header">
            <div class="reference-header__stats" aria-label="مؤشرات عامة">
                <x-admin.reference.stat label="الطلبات" />
                <x-admin.reference.stat label="قيد المراجعة" tone="green" />
                <x-admin.reference.stat label="المكتملة" tone="purple" />
            </div>

            <div class="reference-header__search">
                <label class="reference-visually-hidden" for="reference-search">البحث في اللوحة</label>
                <svg aria-hidden="true" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m16 16 4 4"></path>
                </svg>
                <input id="reference-search" type="search" placeholder="بحث في اللوحة..."
                    aria-describedby="reference-search-note" disabled>
                <span id="reference-search-note" class="reference-visually-hidden">المعاينة غير مرتبطة ببيانات فعلية.</span>
            </div>

            <div class="reference-header__actions" aria-label="أدوات عامة">
                <span class="reference-icon" role="img" aria-label="التنبيهات">
                    <svg aria-hidden="true" viewBox="0 0 24 24">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M10 21h4"></path>
                    </svg>
                </span>
                <span class="reference-icon" role="img" aria-label="الإعدادات">
                    <svg aria-hidden="true" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.7 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.7-1l-1.7.7-1.4-2.4L5.3 15a8 8 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.7-1L9 7.4h2.8l.3 1.8a8 8 0 0 1 1.7 1l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1-.1 2z"></path>
                    </svg>
                </span>
            </div>
        </header>

        <main class="reference-main">
            <nav class="reference-tabs" role="tablist" aria-label="أقسام اللوحة">
                <button class="reference-tab" id="reference-tab-overview" type="button" role="tab"
                    aria-selected="true" aria-controls="reference-panel-overview"
                    x-on:click="setTab('overview')"
                    x-bind:class="{ 'is-active': activeTab === 'overview' }"
                    x-bind:aria-selected="activeTab === 'overview'"
                    x-bind:tabindex="activeTab === 'overview' ? 0 : -1"
                    x-on:keydown.right.prevent="moveTab(1)"
                    x-on:keydown.left.prevent="moveTab(-1)"
                    x-on:keydown.home.prevent="focusTab(0)"
                    x-on:keydown.end.prevent="focusTab(2)">
                    نظرة عامة
                </button>
                <button class="reference-tab" id="reference-tab-items" type="button" role="tab"
                    aria-selected="false" aria-controls="reference-panel-items" tabindex="-1"
                    x-on:click="setTab('items')"
                    x-bind:class="{ 'is-active': activeTab === 'items' }"
                    x-bind:aria-selected="activeTab === 'items'"
                    x-bind:tabindex="activeTab === 'items' ? 0 : -1"
                    x-on:keydown.right.prevent="moveTab(1)"
                    x-on:keydown.left.prevent="moveTab(-1)"
                    x-on:keydown.home.prevent="focusTab(0)"
                    x-on:keydown.end.prevent="focusTab(2)">
                    العناصر
                </button>
                <button class="reference-tab" id="reference-tab-archive" type="button" role="tab"
                    aria-selected="false" aria-controls="reference-panel-archive" tabindex="-1"
                    x-on:click="setTab('archive')"
                    x-bind:class="{ 'is-active': activeTab === 'archive' }"
                    x-bind:aria-selected="activeTab === 'archive'"
                    x-bind:tabindex="activeTab === 'archive' ? 0 : -1"
                    x-on:keydown.right.prevent="moveTab(1)"
                    x-on:keydown.left.prevent="moveTab(-1)"
                    x-on:keydown.home.prevent="focusTab(0)"
                    x-on:keydown.end.prevent="focusTab(2)">
                    الأرشيف
                </button>
            </nav>

            <section class="reference-panel" id="reference-panel-overview" role="tabpanel"
                aria-labelledby="reference-tab-overview"
                x-show="activeTab === 'overview'" x-bind:aria-hidden="activeTab !== 'overview'">
                <div class="reference-panel__heading">
                    <div>
                        <h1>نظرة عامة</h1>
                        <p>هيكل واجهة محايد، غير متصل بمصادر بيانات.</p>
                    </div>
                    <button class="reference-button" type="button"
                        aria-controls="reference-drawer" aria-expanded="false"
                        x-on:click="openDrawer($event)" x-bind:aria-expanded="drawerOpen">
                        معاينة الدرج
                    </button>
                </div>

                <section class="reference-card" aria-labelledby="reference-items-heading">
                    <div class="reference-card__heading">
                        <div>
                            <h2 id="reference-items-heading">العناصر</h2>
                            <p>تظهر السجلات هنا عند ربط مصدر بيانات معتمد.</p>
                        </div>
                        <span class="reference-count" aria-label="لا توجد بيانات">—</span>
                    </div>

                    <div role="table" aria-label="عناصر اللوحة">
                        <div class="reference-row-grid reference-row-grid--heading" role="row">
                            <span role="columnheader">العنصر</span>
                            <span role="columnheader">الحالة</span>
                            <span role="columnheader">التصنيف</span>
                            <span role="columnheader">آخر تحديث</span>
                            <span role="columnheader">الإجراء</span>
                        </div>
                    </div>
                    <x-admin.reference.empty-state message="لا توجد بيانات للعرض في المعاينة." />
                </section>
            </section>

            <section class="reference-panel" id="reference-panel-items" role="tabpanel"
                aria-labelledby="reference-tab-items"
                x-show="activeTab === 'items'" x-bind:aria-hidden="activeTab !== 'items'" x-cloak>
                <div class="reference-panel__heading">
                    <div>
                        <h1>العناصر</h1>
                        <p>لا يوجد مصدر بيانات موصول بهذه المعاينة.</p>
                    </div>
                </div>
                <x-admin.reference.empty-state message="لا توجد بيانات للعرض في المعاينة." />
            </section>

            <section class="reference-panel" id="reference-panel-archive" role="tabpanel"
                aria-labelledby="reference-tab-archive"
                x-show="activeTab === 'archive'" x-bind:aria-hidden="activeTab !== 'archive'" x-cloak>
                <div class="reference-panel__heading">
                    <div>
                        <h1>الأرشيف</h1>
                        <p>محتوى الأرشيف غير متصل بهذه المعاينة.</p>
                    </div>
                </div>
                <x-admin.reference.empty-state message="لا توجد بيانات للعرض في المعاينة." />
            </section>
        </main>

        <button class="reference-drawer-backdrop" type="button" aria-label="إغلاق الدرج"
            x-show="drawerOpen" x-on:click="closeDrawer()" x-cloak></button>
        <aside class="reference-drawer" id="reference-drawer" role="dialog" aria-modal="true"
            aria-labelledby="reference-drawer-title" tabindex="-1" x-ref="drawer"
            x-show="drawerOpen" x-on:keydown.tab="trapFocus($event)" x-bind:aria-hidden="!drawerOpen" x-cloak>
            <div class="reference-drawer__header">
                <div>
                    <h2 id="reference-drawer-title">تفاصيل العنصر</h2>
                    <p>معاينة هيكلية بلا بيانات فعلية.</p>
                </div>
                <button class="reference-icon reference-drawer__close" type="button" aria-label="إغلاق الدرج"
                    x-ref="drawerClose" x-on:click="closeDrawer()">
                    <svg aria-hidden="true" viewBox="0 0 24 24">
                        <path d="m6 6 12 12M18 6 6 18"></path>
                    </svg>
                </button>
            </div>
            <div class="reference-drawer__content">
                <section>
                    <h3>الملخص</h3>
                    <p>لا توجد بيانات مرتبطة.</p>
                </section>
                <section>
                    <h3>البيانات الأساسية</h3>
                    <p>تُعرض الحقول المعتمدة عند ربط مصدر البيانات.</p>
                </section>
                <section>
                    <h3>سجل التحديثات</h3>
                    <p>لا يوجد سجل للعرض.</p>
                </section>
            </div>
        </aside>
    </div>
</body>

</html>
