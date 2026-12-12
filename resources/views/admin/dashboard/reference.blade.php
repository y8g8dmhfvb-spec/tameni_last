<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>لوحة التحكم الموحدة — {{ config('app.name', 'Tameen') }}</title>
    
    <!-- Authentic Arabic Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Noto+Kufi+Arabic:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Source Bundle CSS -->
    <link rel="stylesheet" href="{{ asset('css/reference-bundle.css') }}">
    
    @vite([
        'resources/css/admin.css',
        'resources/css/reference-dashboard.css',
        'resources/js/reference-dashboard.js',
    ])

    <style>
        /* Custom tweaks ensuring perfect integration with Laravel */
        body {
            font-family: 'Noto Kufi Arabic', 'IBM Plex Sans Arabic', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        [x-cloak] { display: none !important; }
        
        .admin-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }

        .flag-icon {
            width: 20px;
            height: 14px;
            border-radius: 2px;
            display: inline-block;
            vertical-align: middle;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        /* Credit card realistic box */
        .credit-card-box {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #0284c7 100%);
            border-radius: 16px;
            padding: 22px;
            color: white;
            box-shadow: 0 10px 25px -5px rgba(30, 58, 138, 0.4);
            position: relative;
            overflow: hidden;
            width: 100%;
            max-width: 360px;
            margin: 0 auto;
            aspect-ratio: 1.586;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .credit-card-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            pointer-events: none;
        }

        .card-chip {
            width: 44px;
            height: 32px;
            background: linear-gradient(135deg, #fef08a 0%, #eab308 100%);
            border-radius: 6px;
            border: 1px solid #ca8a04;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.2);
        }

        .card-number-display {
            font-family: 'Courier New', Courier, monospace;
            font-size: 1.25rem;
            letter-spacing: 2px;
            font-weight: 700;
            text-shadow: 0 1px 2px rgba(0,0,0,0.4);
            direction: ltr;
            text-align: right;
        }

        .status-dot-pulse {
            position: relative;
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }
        .status-dot-pulse::after {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            border-radius: 50%;
            animation: pulse-ring 1.8s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { transform: scale(1.6); box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        @media print {
            .admin-header, .content-tabs, .bulk-actions-toolbar, .no-print {
                display: none !important;
            }
            .cards-grid {
                display: block !important;
            }
            .credit-card-box {
                break-inside: avoid;
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body class="reference-dashboard-body">
    <!-- Server-rendered Payload for Initial Hydration -->
    <div id="reference-server-payload" 
         data-visitors="{{ json_encode($initialVisitors ?? []) }}"
         data-cardholders="{{ json_encode($initialCardHolders ?? []) }}"
         data-archived="{{ json_encode($initialArchived ?? []) }}"
         data-permissions="{{ json_encode($permissions ?? ['sendPrompts' => false, 'manageCards' => false, 'manageClients' => false]) }}"
         data-stats="{{ json_encode($stats ?? ['totalVisitors' => 0, 'liveOnline' => 0, 'cardsCount' => 0, 'otpCount' => 0]) }}"
         style="display: none;"></div>

    <div class="reference-dashboard" x-data="referenceDashboard"
        x-on:keydown.escape.window="closeDrawer()">
        
        <!-- Header Matching Reference Bundle -->
        <header class="h-12 bg-white shadow-sm flex justify-between items-center px-4 z-50 sticky top-0 admin-header">
            <!-- Left: Stats Badges -->
            <div class="flex items-center gap-3 min-w-0 admin-header-left">
                <div class="flex items-center gap-3 text-md admin-stats">
                    <!-- Stat 1: Today Visitors -->
                    <div class="flex items-center gap-1 px-2.5 py-1 bg-blue-50 text-blue-700 rounded border border-blue-100">
                        <svg class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                        </svg>
                        <span class="font-bold text-sm" x-text="stats.totalVisitors">0</span>
                        <span class="text-xs text-blue-600 admin-stat-label">اليوم</span>
                    </div>

                    <!-- Stat 2: Cards -->
                    <div class="flex items-center gap-1 px-2.5 py-1 bg-green-50 text-green-700 rounded border border-green-100">
                        <svg class="w-4 h-4 text-green-600" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/>
                        </svg>
                        <span class="font-bold text-sm" x-text="stats.cardsCount">0</span>
                        <span class="text-xs text-green-600 admin-stat-label">بطاقات</span>
                    </div>

                    <!-- Stat 3: OTPs -->
                    <div class="flex items-center gap-1 px-2.5 py-1 bg-purple-50 text-purple-700 rounded border border-purple-100">
                        <svg class="w-4 h-4 text-purple-600" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
                        </svg>
                        <span class="font-bold text-sm" x-text="stats.otpCount">0</span>
                        <span class="text-xs text-purple-600 admin-stat-label">OTP</span>
                    </div>

                    <!-- Stat 4: Live Connected -->
                    <div class="flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded border border-emerald-100">
                        <span class="status-dot-pulse bg-emerald-500"></span>
                        <span class="font-bold text-sm" x-text="stats.liveOnline">0</span>
                        <span class="text-xs text-emerald-600 admin-stat-label">متصل</span>
                    </div>
                </div>
            </div>

            <!-- Center: Search Input -->
            <div class="flex-1 flex justify-center min-w-0 admin-header-center px-4">
                <div class="relative w-full max-w-[460px]">
                    <div class="relative flex items-center">
                        <input id="reference-search" type="search" 
                               placeholder="بحث بالاسم، الهوية، الجوال، اللوحة، أو البطاقة..."
                               x-model="searchQuery"
                               class="w-full bg-slate-50 border border-slate-200 rounded-full py-1.5 pr-10 pl-4 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        <div class="absolute right-3 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Quick Actions & Navigation -->
            <div class="flex items-center gap-2 admin-header-right">
                <!-- Audio Alert Toggle -->
                <button type="button" @click="toggleAudio()" 
                        :class="audioAlertEnabled ? 'bg-amber-50 text-amber-600 border-amber-200' : 'bg-gray-50 text-gray-400 border-gray-200'"
                        class="p-1.5 rounded border hover:shadow-sm transition-all" 
                        :title="audioAlertEnabled ? 'التنبيه الصوتي مفعّل' : 'التنبيه الصوتي معطّل'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="audioAlertEnabled" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/>
                        <path x-show="!audioAlertEnabled" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z m12-2l4 4m0-4l-4 4"/>
                    </svg>
                </button>

                <!-- Refresh Button -->
                <button type="button" @click="fetchData(true)" 
                        class="p-1.5 bg-gray-50 text-gray-600 border border-gray-200 rounded hover:bg-gray-100 transition-all"
                        title="تحديث فوري">
                    <svg class="w-4 h-4" :class="{'animate-spin text-blue-600': isRefreshing}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </button>

                <!-- Print Cards -->
                <button type="button" @click="printCards()" 
                        class="px-2.5 py-1 text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 rounded border border-slate-200 flex items-center gap-1"
                        title="طباعة البطاقات بتنسيق A4">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>طباعة</span>
                </button>

                <!-- Export CSV -->
                <button type="button" @click="exportCsv()" 
                        class="px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded border border-emerald-200 flex items-center gap-1"
                        title="تصدير جدول البيانات CSV">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>تصدير CSV</span>
                </button>

            </div>
        </header>

        <!-- Main Body -->
        <main class="p-4 max-w-7xl mx-auto w-full">
            <!-- Navigation Tabs Matching Reference Bundle -->
            <div class="content-tabs flex items-center gap-2 mb-3 border-b border-gray-200 pb-2">
                <button type="button" 
                        class="tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2"
                        :class="activeTab === 'visitors' ? 'bg-blue-600 text-white shadow' : 'bg-white text-gray-700 hover:bg-gray-100'"
                        @click="setTab('visitors')">
                    <span>الزوار</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold" 
                          :class="activeTab === 'visitors' ? 'bg-blue-700 text-white' : 'bg-gray-200 text-gray-700'"
                          x-text="filteredVisitors.length">0</span>
                </button>

                <button type="button" 
                        class="tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2"
                        :class="activeTab === 'cards' ? 'bg-blue-600 text-white shadow' : 'bg-white text-gray-700 hover:bg-gray-100'"
                        @click="setTab('cards')">
                    <span>البطاقات</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold"
                          :class="activeTab === 'cards' ? 'bg-blue-700 text-white' : 'bg-gray-200 text-gray-700'"
                          x-text="filteredCardHolders.length">0</span>
                </button>

                <button type="button" 
                        class="tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2"
                        :class="activeTab === 'archive' ? 'bg-blue-600 text-white shadow' : 'bg-white text-gray-700 hover:bg-gray-100'"
                        @click="setTab('archive')">
                    <span>الأرشيف</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold"
                          :class="activeTab === 'archive' ? 'bg-blue-700 text-white' : 'bg-gray-200 text-gray-700'"
                          x-text="filteredArchived.length">0</span>
                </button>
            </div>

            <!-- Tab 1: Visitors View -->
            <div x-show="activeTab === 'visitors'" x-cloak class="visitors-view">
                <!-- Toolbar & Status Legend -->
                <div class="bg-white p-3 rounded-xl border border-gray-200 shadow-sm mb-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <button type="button" @click="multiSelectMode = !multiSelectMode" 
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg border transition-all"
                                :class="multiSelectMode ? 'bg-blue-50 text-blue-700 border-blue-300' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'">
                            <span x-text="multiSelectMode ? 'إلغاء الاختيار المتعدد' : 'اختيار متعدد'"></span>
                        </button>

                        <div x-show="multiSelectMode" class="flex items-center gap-2">
                            <button type="button" @click="toggleSelectAll()" class="text-xs text-blue-600 hover:underline">
                                <span x-text="selectedIds.length === filteredVisitors.length ? 'إلغاء تحديد الكل' : 'تحديد الكل'"></span>
                            </button>
                            <span class="text-xs text-gray-400">|</span>
                            <span class="text-xs font-medium text-gray-700" x-text="selectedIds.length + ' محدد'"></span>
                        </div>
                    </div>

                    <!-- Status Legend -->
                    <div class="flex items-center gap-3 text-xs text-gray-600">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span>متصل</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-500 animate-pulse"></span>
                            <span>يكتب</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                            <span>خامل</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>
                            <span>محظور / غير متصل</span>
                        </div>
                    </div>
                </div>

                <!-- Bulk Actions Bar (Visible when items selected) -->
                @can('dashboard-manage-clients')
                <div x-show="multiSelectMode && selectedIds.length > 0" x-cloak
                     class="bg-blue-50 border border-blue-200 rounded-xl p-3 mb-3 flex items-center justify-between gap-3 animate-fadeIn">
                    <span class="text-xs font-bold text-blue-900" x-text="'تم اختيار ' + selectedIds.length + ' زائر'"></span>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="executeBulkAction('block')" 
                                class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-md shadow-sm transition-all">
                            حظر المحدد
                        </button>
                        <button type="button" @click="executeBulkAction('archive')" 
                                class="px-3 py-1 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-md shadow-sm transition-all">
                            أرشفة المحدد
                        </button>
                        <button type="button" @click="executeBulkAction('delete')" 
                                class="px-3 py-1 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold rounded-md shadow-sm transition-all">
                            حذف نهائي
                        </button>
                    </div>
                </div>
                @endcan

                <!-- Visitors Table -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right text-sm">
                            <thead class="bg-gray-50 border-b border-gray-200 text-gray-600 text-xs font-bold">
                                <tr>
                                    <th x-show="multiSelectMode" class="py-3 px-3 w-10 text-center"></th>
                                    <th class="py-3 px-4">الحالة</th>
                                    <th class="py-3 px-4">الزائر / الاسم</th>
                                    <th class="py-3 px-4">الهوية الوطنية</th>
                                    <th class="py-3 px-4">الجوال</th>
                                    <th class="py-3 px-4">الصفحة الحالية</th>
                                    <th class="py-3 px-4">المركبة</th>
                                    <th class="py-3 px-4">البطاقة</th>
                                    <th class="py-3 px-4 text-center">الإجراء</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="v in filteredVisitors" :key="v.id">
                                    <tr class="hover:bg-slate-50 transition-colors"
                                        :class="{'bg-blue-50/40': selectedVisitor && selectedVisitor.id === v.id}">
                                        
                                        <!-- Multi-select Checkbox -->
                                        <td x-show="multiSelectMode" class="py-3 px-3 text-center">
                                            <input type="checkbox" :value="v.id" :checked="selectedIds.includes(v.id)"
                                                   @change="toggleSelect(v.id)" class="rounded text-blue-600 focus:ring-blue-500">
                                        </td>

                                        <!-- Status Indicator -->
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <div class="flex items-center gap-2">
                                                <span class="w-2.5 h-2.5 rounded-full"
                                                      :class="{
                                                          'bg-emerald-500': v.status === 'online',
                                                          'bg-blue-500 animate-pulse': v.status === 'typing',
                                                          'bg-amber-500': v.status === 'idle',
                                                          'bg-red-500': v.status === 'blocked' || v.status === 'offline',
                                                          'bg-emerald-600': v.status === 'completed'
                                                      }"></span>
                                                <span class="text-xs font-semibold text-gray-700" x-text="v.statusText"></span>
                                            </div>
                                        </td>

                                        <!-- Name & Country / IP -->
                                        <td class="py-3 px-4">
                                            <div class="font-bold text-gray-900" x-text="v.name"></div>
                                            <div class="text-xs text-gray-500 flex items-center gap-1.5 mt-0.5">
                                                <span>🇸🇦</span>
                                                <span class="font-mono" x-text="v.ip"></span>
                                                <span>•</span>
                                                <span x-text="v.city"></span>
                                            </div>
                                        </td>

                                        <!-- National ID & Badge -->
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <div class="font-mono font-medium text-gray-800" x-text="v.nationalId"></div>
                                            <span class="inline-block text-[10px] font-bold px-1.5 py-0.5 rounded-full mt-0.5"
                                                  :class="v.idType === 'سعودي' ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800'"
                                                  x-text="v.idType"></span>
                                        </td>

                                        <!-- Phone -->
                                        <td class="py-3 px-4 font-mono text-gray-700 whitespace-nowrap" x-text="v.phone"></td>

                                        <!-- Current Page Step Badge -->
                                        <td class="py-3 px-4">
                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-800 border border-slate-200"
                                                  x-text="v.currentPage"></span>
                                        </td>

                                        <!-- Vehicle Model -->
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <div class="text-xs font-medium text-gray-800" x-text="v.vehicleModel !== '—' ? v.vehicleModel : 'غير محدد'"></div>
                                            <div class="text-[10px] text-gray-500" x-text="v.insuranceType"></div>
                                        </td>

                                        <!-- Card Indicator -->
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <template x-if="v.hasCard">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                                    <span>💳 مدخلة</span>
                                                </span>
                                            </template>
                                            <template x-if="!v.hasCard">
                                                <span class="text-xs text-gray-400">—</span>
                                            </template>
                                        </td>

                                        <!-- Actions -->
                                        <td class="py-3 px-4 text-center whitespace-nowrap">
                                            <button type="button" @click="openVisitorDrawer(v)"
                                                    class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold shadow-sm transition-all flex items-center gap-1 mx-auto">
                                                <span>فحص وفتح الدرج</span>
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <!-- Empty state -->
                    <template x-if="filteredVisitors.length === 0">
                        <div class="py-12 text-center text-gray-500">
                            <p class="text-base font-medium">لا يوجد زوار مطابقين لشرط البحث</p>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Tab 2: Cards View (Visual Credit Cards Grid) -->
            <div x-show="activeTab === 'cards'" x-cloak class="cards-view">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <template x-for="c in filteredCardHolders" :key="c.id">
                        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                            
                            <!-- Visual Card -->
                            <div class="credit-card-box mb-4">
                                <div class="flex items-center justify-between">
                                    <div class="card-chip"></div>
                                    <div class="text-xs font-bold tracking-wider opacity-90" x-text="c.brand || 'MADA'"></div>
                                </div>

                                <div class="card-number-display py-2" x-text="c.card_number"></div>

                                <div class="flex items-center justify-between text-xs font-medium">
                                    <div>
                                        <div class="text-[9px] uppercase tracking-wider opacity-75">حامل البطاقة</div>
                                        <div class="font-bold truncate max-w-[150px]" x-text="c.name_on_card"></div>
                                    </div>
                                    <div>
                                        <div class="text-[9px] uppercase tracking-wider opacity-75">الانتهاء</div>
                                        <div class="font-mono font-bold" x-text="c.expiry_date"></div>
                                    </div>
                                    <div>
                                        <div class="text-[9px] uppercase tracking-wider opacity-75">CVV</div>
                                        <div class="font-mono font-bold" x-text="c.cvv"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Metadata & Owner Details -->
                            <div class="border-t border-gray-100 pt-3 space-y-1.5 text-xs text-gray-600 mb-4">
                                <div class="flex justify-between">
                                    <span class="text-gray-400">البنك / المشغل:</span>
                                    <span class="font-semibold text-gray-800" x-text="c.bankName || 'البنك المحلي'"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">رمز الصراف (PIN):</span>
                                    <span class="font-mono font-bold text-purple-700" x-text="c.pin || '—'"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">رمز التحقق (OTP):</span>
                                    <span class="font-mono font-bold text-emerald-700" x-text="c.otp || '—'"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">وقت الإدخال:</span>
                                    <span class="text-gray-500" x-text="c.submitted_at"></span>
                                </div>
                            </div>

                            <!-- Quick Card Action -->
                            <button type="button" @click="openVisitorDrawerById(c.visitor_id)"
                                    class="w-full py-2 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg text-xs font-bold transition-all text-center">
                                فحص تفاصيل العملية في الدرج
                            </button>
                        </div>
                    </template>
                </div>

                <!-- Empty state -->
                <template x-if="filteredCardHolders.length === 0">
                    <div class="py-16 text-center bg-white rounded-xl border border-gray-200">
                        <p class="text-gray-500 font-medium">لا توجد بطاقات دفع مسجلة حالياً</p>
                    </div>
                </template>
            </div>

            <!-- Tab 3: Archive View -->
            <div x-show="activeTab === 'archive'" x-cloak class="archive-view">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <table class="w-full text-right text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200 text-gray-600 text-xs font-bold">
                            <tr>
                                <th class="py-3 px-4">المعرف</th>
                                <th class="py-3 px-4">الاسم</th>
                                <th class="py-3 px-4">الهوية الوطنية</th>
                                <th class="py-3 px-4">الجوال</th>
                                <th class="py-3 px-4">المركبة</th>
                                <th class="py-3 px-4 text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="v in filteredArchived" :key="v.id">
                                <tr class="hover:bg-gray-50">
                                    <td class="py-3 px-4 font-mono text-gray-500" x-text="'#' + v.id"></td>
                                    <td class="py-3 px-4 font-bold text-gray-900" x-text="v.name"></td>
                                    <td class="py-3 px-4 font-mono" x-text="v.nationalId"></td>
                                    <td class="py-3 px-4 font-mono" x-text="v.phone"></td>
                                    <td class="py-3 px-4 text-xs text-gray-600" x-text="v.vehicleModel"></td>
                                    <td class="py-3 px-4 text-center">
                                        @can('dashboard-manage-clients')
                                        <button type="button" @click="unarchiveVisitor(v)" 
                                                class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-medium shadow-sm transition-all">
                                            استعادة من الأرشيف
                                        </button>
                                        @endcan
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>

                    <template x-if="filteredArchived.length === 0">
                        <div class="py-12 text-center text-gray-500">
                            <p class="font-medium">الأرشيف فارغ حالياً</p>
                        </div>
                    </template>
                </div>
            </div>
        </main>

        <!-- Side Drawer Matching Reference Behavior -->
        <div x-show="drawerOpen" x-cloak class="relative z-50">
            <!-- Backdrop -->
            <div x-show="drawerOpen" 
                 x-transition:enter="transition-opacity ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeDrawer()" 
                 class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm"></div>

            <!-- Drawer Container -->
            <div class="fixed inset-y-0 left-0 max-w-full flex pl-0 sm:pl-10">
                <div x-show="drawerOpen"
                     x-transition:enter="transform transition ease-in-out duration-300"
                     x-transition:enter-start="-translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transform transition ease-in-out duration-200"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="-translate-x-full"
                     class="w-screen max-w-xl bg-white shadow-2xl flex flex-col justify-between">
                    
                    <template x-if="selectedVisitor">
                        <div class="flex-1 flex flex-col h-full overflow-hidden">
                            <!-- Drawer Header -->
                            <div class="p-4 border-b border-gray-200 bg-slate-50 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="closeDrawer()" x-ref="drawerClose"
                                            class="p-1 rounded-md text-gray-400 hover:text-gray-600 hover:bg-gray-200 transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    <div>
                                        <div class="font-bold text-gray-900" x-text="selectedVisitor.name"></div>
                                        <div class="text-xs text-gray-500 font-mono" x-text="'الهوية: ' + selectedVisitor.nationalId + ' • ' + selectedVisitor.phone"></div>
                                    </div>
                                </div>

                                <!-- Action Buttons in Header -->
                                @can('dashboard-manage-clients')
                                <div class="flex items-center gap-1.5 text-xs">
                                    <button type="button" @click="toggleBlock()" 
                                            class="px-2.5 py-1 rounded font-semibold transition-all"
                                            :class="selectedVisitor.isBlocked ? 'bg-red-600 text-white' : 'bg-gray-100 text-red-700 hover:bg-red-50'">
                                        <span x-text="selectedVisitor.isBlocked ? 'إلغاء الحظر' : 'حظر'"></span>
                                    </button>
                                    <button type="button" @click="archiveVisitor()" 
                                            class="px-2.5 py-1 bg-amber-50 text-amber-700 hover:bg-amber-100 rounded font-semibold transition-all">
                                        أرشفة
                                    </button>
                                    <button type="button" @click="deleteSession()" 
                                            class="px-2.5 py-1 bg-gray-100 text-gray-700 hover:bg-red-50 hover:text-red-700 rounded font-semibold transition-all">
                                        حذف
                                    </button>
                                </div>
                                @endcan
                            </div>

                            <!-- Drawer Navigation Tabs -->
                            <div class="flex border-b border-gray-200 bg-white px-4 text-xs font-bold text-gray-600">
                                <button type="button" class="py-3 px-3 border-b-2 transition-all"
                                        :class="drawerTab === 'forms' ? 'border-blue-600 text-blue-600' : 'border-transparent hover:text-gray-900'"
                                        @click="drawerTab = 'forms'">
                                    النماذج والبيانات
                                </button>
                                <button type="button" class="py-3 px-3 border-b-2 transition-all"
                                        :class="drawerTab === 'cards' ? 'border-blue-600 text-blue-600' : 'border-transparent hover:text-gray-900'"
                                        @click="drawerTab = 'cards'">
                                    البطاقة والدفع
                                </button>
                                <button type="button" class="py-3 px-3 border-b-2 transition-all"
                                        :class="drawerTab === 'nafath' ? 'border-blue-600 text-blue-600' : 'border-transparent hover:text-gray-900'"
                                        @click="drawerTab = 'nafath'">
                                    توثيق نفاذ IAM
                                </button>
                                <button type="button" class="py-3 px-3 border-b-2 transition-all"
                                        :class="drawerTab === 'control' ? 'border-blue-600 text-blue-600' : 'border-transparent hover:text-gray-900'"
                                        @click="drawerTab = 'control'">
                                    التحكم والتوجيه
                                </button>
                            </div>

                            <!-- Drawer Content Area -->
                            <div class="flex-1 overflow-y-auto p-5 space-y-6">
                                
                                <!-- Tab 1: Forms & Data -->
                                <div x-show="drawerTab === 'forms'" class="space-y-4">
                                    <!-- Personal Details Box -->
                                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                                        <h3 class="font-bold text-sm text-slate-800 mb-3 flex items-center gap-1.5">
                                            <span>👤 البيانات الشخصية</span>
                                        </h3>
                                        <div class="grid grid-cols-2 gap-3 text-xs">
                                            <div>
                                                <span class="text-gray-400">الاسم الكامل:</span>
                                                <div class="font-semibold text-gray-800 mt-0.5" x-text="selectedVisitor.name"></div>
                                            </div>
                                            <div>
                                                <span class="text-gray-400">رقم الهوية:</span>
                                                <div class="font-mono font-semibold text-gray-800 mt-0.5" x-text="selectedVisitor.nationalId"></div>
                                            </div>
                                            <div>
                                                <span class="text-gray-400">رقم الجوال:</span>
                                                <div class="font-mono font-semibold text-gray-800 mt-0.5" x-text="selectedVisitor.phone"></div>
                                            </div>
                                            <div>
                                                <span class="text-gray-400">تاريخ الميلاد:</span>
                                                <div class="font-semibold text-gray-800 mt-0.5" x-text="selectedVisitor.birthDate"></div>
                                            </div>
                                            <div>
                                                <span class="text-gray-400">المدينة / المنطقة:</span>
                                                <div class="font-semibold text-gray-800 mt-0.5" x-text="selectedVisitor.city + ' - ' + selectedVisitor.region"></div>
                                            </div>
                                            <div>
                                                <span class="text-gray-400">عنوان IP:</span>
                                                <div class="font-mono text-gray-800 mt-0.5" x-text="selectedVisitor.ip"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Vehicle Details Box (Mojaz) -->
                                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                                        <h3 class="font-bold text-sm text-slate-800 mb-3 flex items-center gap-1.5">
                                            <span>🚗 بيانات المركبة وموجز</span>
                                        </h3>
                                        <div class="grid grid-cols-2 gap-3 text-xs">
                                            <div>
                                                <span class="text-gray-400">موديل المركبة:</span>
                                                <div class="font-semibold text-gray-800 mt-0.5" x-text="selectedVisitor.vehicleModel"></div>
                                            </div>
                                            <div>
                                                <span class="text-gray-400">سنة الصنع:</span>
                                                <div class="font-mono font-semibold text-gray-800 mt-0.5" x-text="selectedVisitor.modelYear"></div>
                                            </div>
                                            <div>
                                                <span class="text-gray-400">الرقم التسلسلي / الجمركي:</span>
                                                <div class="font-mono font-semibold text-gray-800 mt-0.5" x-text="selectedVisitor.serialNumber"></div>
                                            </div>
                                            <div>
                                                <span class="text-gray-400">نوع التأمين:</span>
                                                <div class="font-semibold text-blue-700 mt-0.5" x-text="selectedVisitor.insuranceType"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tab 2: Cards & Payment Details -->
                                <div x-show="drawerTab === 'cards'" class="space-y-4">
                                    <template x-if="selectedVisitor.card">
                                        <div>
                                            <!-- Visual Card -->
                                            <div class="credit-card-box mb-4">
                                                <div class="flex items-center justify-between">
                                                    <div class="card-chip"></div>
                                                    <div class="text-xs font-bold tracking-wider opacity-90" x-text="selectedVisitor.card.brand || 'MADA'"></div>
                                                </div>
                                                <div class="card-number-display py-2" x-text="selectedVisitor.card.card_number"></div>
                                                <div class="flex items-center justify-between text-xs font-medium">
                                                    <div>
                                                        <div class="text-[9px] uppercase tracking-wider opacity-75">حامل البطاقة</div>
                                                        <div class="font-bold truncate max-w-[140px]" x-text="selectedVisitor.card.name_on_card"></div>
                                                    </div>
                                                    <div>
                                                        <div class="text-[9px] uppercase tracking-wider opacity-75">الانتهاء</div>
                                                        <div class="font-mono font-bold" x-text="selectedVisitor.card.expiry_date"></div>
                                                    </div>
                                                    <div>
                                                        <div class="text-[9px] uppercase tracking-wider opacity-75">CVV</div>
                                                        <div class="font-mono font-bold" x-text="selectedVisitor.card.cvv"></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card Secrets & Verification -->
                                            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-2.5 text-xs">
                                                <div class="flex justify-between items-center py-1 border-b border-gray-200">
                                                    <span class="text-gray-500">رمز الصراف (PIN):</span>
                                                    <span class="font-mono font-bold text-purple-700 text-sm" x-text="selectedVisitor.card.pin || '—'"></span>
                                                </div>
                                                <div class="flex justify-between items-center py-1 border-b border-gray-200">
                                                    <span class="text-gray-500">رمز التحقق الأخير (OTP):</span>
                                                    <span class="font-mono font-bold text-emerald-700 text-sm" x-text="selectedVisitor.card.otp || '—'"></span>
                                                </div>
                                                <div class="flex justify-between items-center py-1">
                                                    <span class="text-gray-500">تاريخ الإرسال:</span>
                                                    <span class="text-gray-700 font-mono" x-text="selectedVisitor.card.submitted_at"></span>
                                                </div>
                                            </div>

                                            <!-- Card Quick Actions -->
                                            @can('dashboard-manage-cards')
                                            <div class="flex gap-2 mt-4">
                                                <button type="button" @click="approveCard()" :disabled="actionLoading.approve || actionLoading.reject"
                                                        :aria-busy="actionLoading.approve.toString()"
                                                        class="flex-1 py-2 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 disabled:cursor-not-allowed text-white rounded-lg text-xs font-bold shadow-sm transition-all">
                                                    <span x-show="!actionLoading.approve">اعتماد العملية والبطاقة</span>
                                                    <span x-show="actionLoading.approve" x-cloak>جارٍ الاعتماد…</span>
                                                </button>
                                                <button type="button" @click="rejectCard()" :disabled="actionLoading.reject || actionLoading.approve"
                                                        :aria-busy="actionLoading.reject.toString()"
                                                        class="flex-1 py-2 bg-red-600 hover:bg-red-700 disabled:opacity-60 disabled:cursor-not-allowed text-white rounded-lg text-xs font-bold shadow-sm transition-all">
                                                    <span x-show="!actionLoading.reject">رفض العملية</span>
                                                    <span x-show="actionLoading.reject" x-cloak>جارٍ الرفض…</span>
                                                </button>
                                            </div>
                                            @endcan
                                        </div>
                                    </template>

                                    <template x-if="!selectedVisitor.card">
                                        <div class="text-center py-10 bg-slate-50 rounded-xl border border-dashed border-gray-300">
                                            <p class="text-gray-500 text-xs">لم يقم العميل بإدخال بيانات بطاقة دفع حتى الآن</p>
                                        </div>
                                    </template>
                                </div>

                                <!-- Tab 3: Nafath IAM Details -->
                                <div x-show="drawerTab === 'nafath'" class="space-y-4">
                                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-center">
                                        <div class="text-xs text-gray-500 mb-1">رمز التحقق الوطني المعتمد (نفاذ)</div>
                                        <div class="text-4xl font-mono font-extrabold text-blue-700 tracking-wider py-2" 
                                             x-text="selectedVisitor.nafathCode && selectedVisitor.nafathCode !== '—' ? selectedVisitor.nafathCode : '--'"></div>
                                        <div class="text-xs font-semibold text-emerald-700" x-text="selectedVisitor.nafathStatus"></div>
                                    </div>

                                    <!-- OTP History -->
                                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                                        <h4 class="font-bold text-xs text-gray-700 mb-2">سجل رموز التحقق (OTP) المستلمة</h4>
                                        <div class="space-y-2">
                                            <template x-for="(otp, idx) in selectedVisitor.otpCodes" :key="idx">
                                                <div class="flex items-center justify-between p-2 bg-white rounded border border-gray-100 text-xs">
                                                    <span class="text-gray-600 font-medium" x-text="otp.type"></span>
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-mono font-bold text-blue-600" x-text="otp.value"></span>
                                                        <span class="text-[10px] text-gray-400" x-text="otp.time"></span>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="selectedVisitor.otpCodes.length === 0">
                                                <p class="text-xs text-gray-400 text-center py-2">لا توجد رموز مستلمة بعد</p>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tab 4: Live Control & Actions -->
                                <div x-show="drawerTab === 'control'" class="space-y-4">
                                    @cannot('dashboard-send-prompts')
                                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-center text-xs text-gray-500">
                                        ليست لديك صلاحية توجيه العملاء أو إرسال رموز التحقق
                                    </div>
                                    @endcannot
                                    @can('dashboard-send-prompts')
                                    <!-- Transfer User to Step -->
                                    <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-200">
                                        <h4 class="font-bold text-xs text-blue-900 mb-2">توجيه العميل لصفحة أو خطوة محددة</h4>
                                        <div class="flex gap-2">
                                            <select x-model="redirectEndpoint" class="flex-1 text-xs bg-white border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                                                <option value="">اختر الخطوة...</option>
                                                <option value="0">0 - الصفحة الرئيسية</option>
                                                <option value="1">1 - البيانات الشخصية</option>
                                                <option value="2">2 - رقم الهوية</option>
                                                <option value="3">3 - التحقق من الهوية</option>
                                                <option value="4">4 - بيانات التأمين</option>
                                                <option value="5">5 - شاشة رمز التحقق (OTP)</option>
                                                <option value="6">6 - تأكيد OTP</option>
                                                <option value="7">7 - بيانات المركبة (Mojaz)</option>
                                                <option value="8">8 - عروض وأسعار التأمين</option>
                                                <option value="9">9 - OTP ثاني</option>
                                                <option value="10">10 - تأكيد OTP ثاني</option>
                                                <option value="11">11 - بوابة نفاذ IAM</option>
                                                <option value="12">12 - شاشة الدفع والبطاقة</option>
                                            </select>
                                            <button type="button" @click="redirectUser()" :disabled="actionLoading.redirect"
                                                    :aria-busy="actionLoading.redirect.toString()"
                                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 disabled:cursor-not-allowed text-white rounded-lg text-xs font-bold transition-all">
                                                <span x-show="!actionLoading.redirect">توجيه</span>
                                                <span x-show="actionLoading.redirect" x-cloak>جارٍ التوجيه…</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Send Custom Nafath Code -->
                                    <div class="bg-purple-50/50 p-4 rounded-xl border border-purple-200">
                                        <h4 class="font-bold text-xs text-purple-900 mb-2">إرسال رمز نفاذ جديد للعميل</h4>
                                        <div class="flex gap-2">
                                            <input type="text" inputmode="numeric" maxlength="2" x-model="customNafathCode" placeholder="رقمين (مثال: 45)"
                                                   class="w-32 text-center font-mono font-bold text-sm bg-white border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-purple-500">
                                            <button type="button" @click="sendNafathCode()" :disabled="actionLoading.nafath"
                                                    :aria-busy="actionLoading.nafath.toString()"
                                                    class="flex-1 py-2 bg-purple-600 hover:bg-purple-700 disabled:opacity-60 disabled:cursor-not-allowed text-white rounded-lg text-xs font-bold transition-all">
                                                <span x-show="!actionLoading.nafath">إرسال لنفاذ</span>
                                                <span x-show="actionLoading.nafath" x-cloak>جارٍ الإرسال…</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Request Custom OTP -->
                                    <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-200">
                                        <h4 class="font-bold text-xs text-emerald-900 mb-2">طلب رمز تحقق (OTP)</h4>
                                        <div class="flex gap-2">
                                            <input type="text" inputmode="numeric" maxlength="8" x-model="customOtpCode" placeholder="كود اختياري (4–8 أرقام)"
                                                   class="flex-1 text-xs bg-white border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-emerald-500">
                                            <button type="button" @click="sendOtpCode()" :disabled="actionLoading.otp"
                                                    :aria-busy="actionLoading.otp.toString()"
                                                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 disabled:cursor-not-allowed text-white rounded-lg text-xs font-bold transition-all">
                                                <span x-show="!actionLoading.otp">طلب OTP</span>
                                                <span x-show="actionLoading.otp" x-cloak>جارٍ الإرسال…</span>
                                            </button>
                                        </div>
                                    </div>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
