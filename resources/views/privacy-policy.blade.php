@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

<!DOCTYPE html>
<html lang="{{ $isArabic ? 'ar' : 'en' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="{{ $isArabic ? 'سياسة الخصوصية - بي كير للتأمين | نحمي خصوصية بياناتك وفقاً لأعلى معايير الأمان' : 'Privacy Policy - BCare Insurance | We protect your data privacy with the highest security standards' }}">
    <meta name="keywords" content="{{ $isArabic ? 'سياسة الخصوصية, حماية البيانات, بي كير, التأمين' : 'Privacy Policy, Data Protection, BCare, Insurance' }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#146394">
    <link rel="icon" type="image/svg+xml" href="{{ asset('style_files/frontend/img/Bcare-logo.svg') }}">
    <title>{{ $isArabic ? 'سياسة الخصوصية | بي كير للتأمين' : 'Privacy Policy | BCare Insurance' }}</title>
    
    {{-- Preconnect to CDN --}}
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    
    {{-- Tailwind CSS - Local Version --}}
    <link rel="stylesheet" href="{{ asset('style_files/frontend/css/tailwind.css') }}">
    <link rel="stylesheet" href="{{ asset('style_files/frontend/css/bcare-footer.css') }}?v={{ config('app.asset_version') }}">

    {{-- Noto Sans Arabic Font - Official Typography --}}
    <link rel="stylesheet" href="{{ asset('css/noto-sans-arabic.css') }}">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    
    <style>
        * {
            font-family: 'Noto Sans Arabic', 'Cairo', 'Tajawal', sans-serif;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #146394;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #0f4570;
        }
        
        /* Accordion Animation */
        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        
        .accordion-content.active {
            max-height: 2000px;
            transition: max-height 0.5s ease-in;
        }
        
        /* Sticky Sidebar */
        .sticky-sidebar {
            position: sticky;
            top: 2rem;
            max-height: calc(100vh - 4rem);
            overflow-y: auto;
        }
        
        /* Active Link */
        .nav-link.active {
            background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
            color: white;
            font-weight: 700;
            box-shadow: 0 4px 6px rgba(20, 99, 148, 0.3);
            transform: translateX(-5px);
        }
        
        .nav-link {
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            background: linear-gradient(135deg, #0ABEC7 0%, #08a0a8 100%);
            color: white;
            transform: translateX(-5px);
            box-shadow: 0 4px 6px rgba(10, 190, 199, 0.3);
        }
        
        /* Print Styles */
        @media print {
            .no-print {
                display: none !important;
            }
            
            .accordion-content {
                max-height: none !important;
            }
        }
        
        /* Update Badge Animation */
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }
        
        .pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        /* Custom Colors - Enhanced */
        .bg-primary { background-color: #146394; }
        .text-primary { color: #146394; }
        .border-primary { border-color: #146394; }
        .bg-secondary { background-color: #0f4570; }
        .text-secondary { color: #0f4570; }
        .bg-accent { background-color: #0ABEC7; }
        .text-accent { color: #0ABEC7; }
        
        /* Enhanced gradient backgrounds */
        .bg-gradient-primary { 
            background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
        }
        .bg-gradient-accent { 
            background: linear-gradient(135deg, #0ABEC7 0%, #08a0a8 100%);
        }
        .bg-gradient-success { 
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        .bg-gradient-warning { 
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }
        .bg-gradient-danger { 
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }
        
        /* Additional Tailwind Classes - Enhanced Colors */
        .bg-gray-50 { background-color: #f9fafb; }
        .bg-white { background-color: #ffffff; }
        .bg-gray-100 { background-color: #f3f4f6; }
        .bg-gray-200 { background-color: #e5e7eb; }
        .bg-blue-50 { background-color: #eff6ff; }
        .bg-blue-100 { background-color: #dbeafe; }
        .bg-green-50 { background-color: #f0fdf4; }
        .bg-green-100 { background-color: #dcfce7; }
        .bg-yellow-50 { background-color: #fefce8; }
        .bg-yellow-100 { background-color: #fef9c3; }
        .bg-red-50 { background-color: #fef2f2; }
        .bg-red-100 { background-color: #fee2e2; }
        
        .text-white { color: #ffffff; }
        .text-gray-600 { color: #4b5563; }
        .text-gray-700 { color: #374151; }
        .text-gray-800 { color: #1f2937; }
        .text-gray-900 { color: #111827; }
        .text-blue-600 { color: #2563eb; }
        .text-blue-700 { color: #1d4ed8; }
        .text-green-600 { color: #16a34a; }
        .text-green-700 { color: #15803d; }
        .text-yellow-600 { color: #ca8a04; }
        .text-yellow-700 { color: #a16207; }
        .text-red-600 { color: #dc2626; }
        .text-red-700 { color: #b91c1c; }
        
        .border-gray-200 { border-color: #e5e7eb; }
        .border-gray-300 { border-color: #d1d5db; }
        .border-blue-200 { border-color: #bfdbfe; }
        .border-blue-300 { border-color: #93c5fd; }
        .border-green-200 { border-color: #bbf7d0; }
        .border-green-300 { border-color: #86efac; }
        .border-yellow-200 { border-color: #fef08a; }
        .border-yellow-300 { border-color: #fde047; }
        .border-red-200 { border-color: #fecaca; }
        .border-red-300 { border-color: #fca5a5; }
        
        .shadow-sm { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
        .shadow { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); }
        .shadow-md { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); }
        .shadow-lg { box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); }
        
        .rounded { border-radius: 0.25rem; }
        .rounded-md { border-radius: 0.375rem; }
        .rounded-lg { border-radius: 0.5rem; }
        .rounded-xl { border-radius: 0.75rem; }
        .rounded-full { border-radius: 9999px; }
        
        .border { border-width: 1px; }
        .border-2 { border-width: 2px; }
        .border-r { border-right-width: 1px; }
        .border-l-4 { border-left-width: 4px; }
        
        .p-2 { padding: 0.5rem; }
        .p-3 { padding: 0.75rem; }
        .p-4 { padding: 1rem; }
        .p-5 { padding: 1.25rem; }
        .p-6 { padding: 1.5rem; }
        .p-8 { padding: 2rem; }
        
        .px-2 { padding-left: 0.5rem; padding-right: 0.5rem; }
        .px-3 { padding-left: 0.75rem; padding-right: 0.75rem; }
        .px-4 { padding-left: 1rem; padding-right: 1rem; }
        .px-6 { padding-left: 1.5rem; padding-right: 1.5rem; }
        .px-8 { padding-left: 2rem; padding-right: 2rem; }
        
        .py-1 { padding-top: 0.25rem; padding-bottom: 0.25rem; }
        .py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
        .py-3 { padding-top: 0.75rem; padding-bottom: 0.75rem; }
        .py-4 { padding-top: 1rem; padding-bottom: 1rem; }
        .py-6 { padding-top: 1.5rem; padding-bottom: 1.5rem; }
        .py-8 { padding-top: 2rem; padding-bottom: 2rem; }
        .py-12 { padding-top: 3rem; padding-bottom: 3rem; }
        
        .m-2 { margin: 0.5rem; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-3 { margin-bottom: 0.75rem; }
        .mb-4 { margin-bottom: 1rem; }
        .mb-6 { margin-bottom: 1.5rem; }
        .mb-8 { margin-bottom: 2rem; }
        .ml-2 { margin-left: 0.5rem; }
        .mr-2 { margin-right: 0.5rem; }
        .mt-2 { margin-top: 0.5rem; }
        .mt-4 { margin-top: 1rem; }
        
        .gap-2 { gap: 0.5rem; }
        .gap-3 { gap: 0.75rem; }
        .gap-4 { gap: 1rem; }
        .gap-6 { gap: 1.5rem; }
        
        .flex { display: flex; }
        .grid { display: grid; }
        .hidden { display: none; }
        .block { display: block; }
        
        .flex-wrap { flex-wrap: wrap; }
        .items-center { align-items: center; }
        .items-start { align-items: flex-start; }
        .justify-between { justify-content: space-between; }
        .justify-center { justify-content: center; }
        
        .text-xs { font-size: 0.75rem; line-height: 1rem; }
        .text-sm { font-size: 0.875rem; line-height: 1.25rem; }
        .text-base { font-size: 1rem; line-height: 1.5rem; }
        .text-lg { font-size: 1.125rem; line-height: 1.75rem; }
        .text-xl { font-size: 1.25rem; line-height: 1.75rem; }
        .text-2xl { font-size: 1.5rem; line-height: 2rem; }
        .text-3xl { font-size: 1.875rem; line-height: 2.25rem; }
        
        .font-medium { font-weight: 500; }
        .font-semibold { font-weight: 600; }
        .font-bold { font-weight: 700; }
        
        .leading-relaxed { line-height: 1.625; }
        .leading-loose { line-height: 2; }
        
        .max-w-7xl { max-width: 80rem; }
        .max-w-4xl { max-width: 56rem; }
        .max-w-none { max-width: none; }
        .min-w-full { min-width: 100%; }
        
        .mx-auto { margin-left: auto; margin-right: auto; }
        
        .space-y-2 > * + * { margin-top: 0.5rem; }
        .space-y-4 > * + * { margin-top: 1rem; }
        .space-y-6 > * + * { margin-top: 1.5rem; }
        
        .divide-y > * + * { border-top-width: 1px; }
        .divide-gray-200 > * + * { border-color: #e5e7eb; }
        
        .list-disc { list-style-type: disc; }
        .list-inside { list-style-position: inside; }
        
        .prose { max-width: 65ch; }
        .prose-lg { font-size: 1.125rem; line-height: 1.75; }
        
        .sticky { position: sticky; }
        .top-0 { top: 0; }
        .top-2 { top: 0.5rem; }
        
        .z-40 { z-index: 40; }
        .z-50 { z-index: 50; }
        
        .transition { transition-property: all; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 150ms; }
        .duration-300 { transition-duration: 300ms; }
        
        .hover\:bg-gray-100:hover { background-color: #f3f4f6; }
        .hover\:bg-secondary:hover { background-color: #0f4570; }
        .hover\:text-primary:hover { color: #146394; }
        .hover\:opacity-90:hover { opacity: 0.9; }
        
        .bg-gradient-to-r { background-image: linear-gradient(to right, var(--tw-gradient-stops)); }
        .from-primary { --tw-gradient-from: #146394; --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to, rgba(20, 99, 148, 0)); }
        .to-secondary { --tw-gradient-to: #0f4570; }
        
        .cursor-pointer { cursor: pointer; }
        
        @media (min-width: 640px) {
            .sm\:px-6 { padding-left: 1.5rem; padding-right: 1.5rem; }
            .sm\:inline { display: inline; }
            .sm\:text-sm { font-size: 0.875rem; line-height: 1.25rem; }
        }
        
        @media (min-width: 768px) {
            .md\:grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .md\:grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        
        @media (min-width: 1024px) {
            .lg\:px-8 { padding-left: 2rem; padding-right: 2rem; }
            .lg\:grid-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        
        /* Responsive Table */
        @media (max-width: 640px) {
            table thead { display: none; }
            table tr { display: block; margin-bottom: 1rem; border: 1px solid #e5e7eb; border-radius: 0.5rem; }
            table td { display: block; text-align: right; padding: 0.75rem 1rem !important; }
            table td::before {
                content: attr(data-label);
                font-weight: bold;
                display: block;
                margin-bottom: 0.25rem;
                color: #146394;
            }
        }
    </style>
    @include('partials.recaptcha-v3')
</head>
<body class="bg-gray-50">
    @include('layouts.header')
    
    {{-- Alert Banner --}}
    <div class="no-print bg-gradient-primary text-white py-4 px-4 shadow-lg">
        <div class="max-w-7xl mx-auto flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <i class="fas fa-shield-alt text-2xl pulse"></i>
                <span class="font-bold text-lg">آخر تحديث: {{ date('d/m/Y') }} | نلتزم بحماية خصوصيتك وفقاً لأحدث المعايير</span>
            </div>
            <a href="{{ url('/') }}" class="bg-white text-primary px-5 py-2 rounded-lg hover:bg-accent hover:text-white transition duration-300 text-sm font-bold shadow-md">
                <i class="fas fa-home ml-2"></i>العودة للرئيسية
            </a>
        </div>
    </div>

    {{-- Header --}}
    <section class="bg-white shadow-lg no-print border-b-4 border-primary" aria-label="أدوات سياسة الخصوصية">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-primary">سياسة الخصوصية</h1>
                        <p class="text-base text-gray-700 font-medium">🔒 حماية بياناتك أولويتنا</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3">
                    <button onclick="window.print()" 
                            class="bg-gradient-primary text-white px-5 py-2 rounded-lg hover:shadow-lg transition duration-300 flex items-center gap-2 font-bold">
                        <i class="fas fa-print"></i>
                        <span class="hidden sm:inline">طباعة</span>
                    </button>
                    <button onclick="downloadPDF()" 
                            class="bg-gradient-accent text-white px-5 py-2 rounded-lg hover:shadow-lg transition duration-300 flex items-center gap-2 font-bold">
                        <i class="fas fa-download"></i>
                        <span class="hidden sm:inline">تحميل PDF</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            {{-- Sidebar Navigation --}}
            <aside class="lg:col-span-1 no-print">
                <nav class="sticky-sidebar bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-lg font-bold text-primary mb-4 flex items-center gap-2">
                        <i class="fas fa-list-ul"></i>
                        الفهرس
                    </h2>
                    <ul class="space-y-2">
                        <li><a href="#introduction" class="nav-link block px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-200">المقدمة</a></li>
                        <li><a href="#data-collection" class="nav-link block px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-200">جمع البيانات</a></li>
                        <li><a href="#data-usage" class="nav-link block px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-200">استخدام البيانات</a></li>
                        <li><a href="#data-protection" class="nav-link block px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-200">حماية البيانات</a></li>
                        <li><a href="#cookies" class="nav-link block px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-200">ملفات تعريف الارتباط</a></li>
                        <li><a href="#third-party" class="nav-link block px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-200">مشاركة البيانات</a></li>
                        <li><a href="#user-rights" class="nav-link block px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-200">حقوق المستخدم</a></li>
                        <li><a href="#children-privacy" class="nav-link block px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-200">خصوصية الأطفال</a></li>
                        <li><a href="#policy-changes" class="nav-link block px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-200">تغييرات السياسة</a></li>
                        <li><a href="#contact" class="nav-link block px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-200">اتصل بنا</a></li>
                    </ul>
                    
                    {{-- Quick Links --}}
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h3 class="font-bold text-gray-700 mb-3 text-sm">روابط سريعة</h3>
                        <ul class="space-y-2 text-sm">
                            <li>
                                <a href="#" class="text-accent hover:underline flex items-center gap-2">
                                    <i class="fas fa-file-contract text-xs"></i>
                                    الشروط والأحكام
                                </a>
                            </li>
                            <li>
                                <a href="#" class="text-accent hover:underline flex items-center gap-2">
                                    <i class="fas fa-shield-halved text-xs"></i>
                                    سياسة الأمان
                                </a>
                            </li>
                            <li>
                                <a href="#" class="text-accent hover:underline flex items-center gap-2">
                                    <i class="fas fa-question-circle text-xs"></i>
                                    الأسئلة الشائعة
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </aside>

            {{-- Content Area --}}
            <div class="lg:col-span-3">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    
                    {{-- Introduction Section --}}
                    <section id="introduction" class="mb-12 scroll-mt-24">
                        <div class="bg-gradient-to-r from-primary to-secondary text-white rounded-lg p-6 mb-6">
                            <h2 class="text-3xl font-bold mb-3 flex items-center gap-3">
                                <i class="fas fa-shield-halved"></i>
                                المقدمة
                            </h2>
                            <p class="text-lg leading-relaxed opacity-95">
                                مرحباً بك في سياسة الخصوصية الخاصة ببي كير للتأمين. نحن نقدّر ثقتك ونلتزم بحماية معلوماتك الشخصية.
                            </p>
                        </div>
                        
                        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                            <p class="mb-4">
                                تصف هذه السياسة كيفية جمع واستخدام وحماية المعلومات الشخصية التي نحصل عليها منك عند استخدام موقعنا الإلكتروني وخدماتنا. من خلال استخدام خدماتنا، فإنك توافق على الممارسات الموضحة في هذه السياسة.
                            </p>
                            
                            <div class="bg-blue-100 border-r-4 border-blue-600 p-5 rounded-lg my-6 shadow-md">
                                <h3 class="font-bold text-blue-700 mb-3 flex items-center gap-2 text-lg">
                                    <i class="fas fa-shield-alt"></i>
                                    التزامنا
                                </h3>
                                <ul class="list-disc list-inside space-y-2 text-gray-800">
                                    <li>الشفافية الكاملة في جمع واستخدام البيانات</li>
                                    <li>الامتثال لقوانين حماية البيانات السعودية والدولية</li>
                                    <li>استخدام أحدث تقنيات الأمان لحماية معلوماتك</li>
                                    <li>منحك السيطرة الكاملة على بياناتك الشخصية</li>
                                </ul>
                            </div>
                            
                            <p class="text-sm text-gray-600 mt-4">
                                <strong>آخر تحديث:</strong> {{ date('d F Y', strtotime('now')) }} | 
                                <strong>النسخة:</strong> 2.1
                            </p>
                        </div>
                    </section>

                    {{-- Data Collection Section --}}
                    <section id="data-collection" class="mb-12 scroll-mt-24">
                        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-3 border-b-2 border-primary pb-3">
                            <i class="fas fa-database"></i>
                            البيانات التي نجمعها
                        </h2>
                        
                        {{-- Accordion Items --}}
                        <div class="space-y-4">
                            {{-- Personal Information --}}
                            <div class="border border-gray-200 rounded-lg overflow-hidden">
                                <button onclick="toggleAccordion('personal-info')" 
                                        class="accordion-header w-full text-right px-6 py-4 bg-gray-50 hover:bg-gray-100 transition duration-200 flex items-center justify-between">
                                    <span class="font-bold text-gray-800 flex items-center gap-3">
                                        <i class="fas fa-user-circle text-primary"></i>
                                        البيانات الشخصية
                                    </span>
                                    <i class="fas fa-chevron-down transition-transform duration-300" id="icon-personal-info"></i>
                                </button>
                                <div id="personal-info" class="accordion-content">
                                    <div class="px-6 py-4 bg-white">
                                        <ul class="list-disc list-inside space-y-2 text-gray-700">
                                            <li><strong>الاسم الكامل:</strong> لإصدار وثائق التأمين</li>
                                            <li><strong>رقم الهوية/الإقامة:</strong> للتحقق من الهوية والامتثال التنظيمي</li>
                                            <li><strong>تاريخ الميلاد:</strong> لحساب الأقساط وتقييم المخاطر</li>
                                            <li><strong>الجنس:</strong> لأغراض التسعير الاكتواري</li>
                                            <li><strong>العنوان الوطني:</strong> للتواصل وتقديم الخدمات</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            {{-- Contact Information --}}
                            <div class="border border-gray-200 rounded-lg overflow-hidden">
                                <button onclick="toggleAccordion('contact-info')" 
                                        class="accordion-header w-full text-right px-6 py-4 bg-gray-50 hover:bg-gray-100 transition duration-200 flex items-center justify-between">
                                    <span class="font-bold text-gray-800 flex items-center gap-3">
                                        <i class="fas fa-address-book text-primary"></i>
                                        معلومات الاتصال
                                    </span>
                                    <i class="fas fa-chevron-down transition-transform duration-300" id="icon-contact-info"></i>
                                </button>
                                <div id="contact-info" class="accordion-content">
                                    <div class="px-6 py-4 bg-white">
                                        <ul class="list-disc list-inside space-y-2 text-gray-700">
                                            <li><strong>رقم الجوال:</strong> للتواصل الفوري وإرسال الإشعارات</li>
                                            <li><strong>البريد الإلكتروني:</strong> لإرسال الوثائق والمراسلات الرسمية</li>
                                            <li><strong>العنوان البريدي:</strong> لإرسال المستندات المطبوعة عند الطلب</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            {{-- Vehicle Information --}}
                            <div class="border border-gray-200 rounded-lg overflow-hidden">
                                <button onclick="toggleAccordion('vehicle-info')" 
                                        class="accordion-header w-full text-right px-6 py-4 bg-gray-50 hover:bg-gray-100 transition duration-200 flex items-center justify-between">
                                    <span class="font-bold text-gray-800 flex items-center gap-3">
                                        <i class="fas fa-car text-primary"></i>
                                        بيانات المركبة (للتأمين على السيارات)
                                    </span>
                                    <i class="fas fa-chevron-down transition-transform duration-300" id="icon-vehicle-info"></i>
                                </button>
                                <div id="vehicle-info" class="accordion-content">
                                    <div class="px-6 py-4 bg-white">
                                        <ul class="list-disc list-inside space-y-2 text-gray-700">
                                            <li><strong>رقم اللوحة:</strong> لتحديد المركبة المؤمنة</li>
                                            <li><strong>رقم الهيكل (VIN):</strong> للتحقق من مواصفات المركبة</li>
                                            <li><strong>نوع ومودِل المركبة:</strong> لتقييم المخاطر وحساب الأقساط</li>
                                            <li><strong>سنة الصنع:</strong> لتحديد قيمة المركبة</li>
                                            <li><strong>سجل الحوادث السابقة:</strong> لتقييم المخاطر</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            {{-- Technical Data --}}
                            <div class="border border-gray-200 rounded-lg overflow-hidden">
                                <button onclick="toggleAccordion('technical-data')" 
                                        class="accordion-header w-full text-right px-6 py-4 bg-gray-50 hover:bg-gray-100 transition duration-200 flex items-center justify-between">
                                    <span class="font-bold text-gray-800 flex items-center gap-3">
                                        <i class="fas fa-laptop-code text-primary"></i>
                                        البيانات التقنية
                                    </span>
                                    <i class="fas fa-chevron-down transition-transform duration-300" id="icon-technical-data"></i>
                                </button>
                                <div id="technical-data" class="accordion-content">
                                    <div class="px-6 py-4 bg-white">
                                        <ul class="list-disc list-inside space-y-2 text-gray-700">
                                            <li><strong>عنوان IP:</strong> لتحليل حركة المرور وحماية الموقع</li>
                                            <li><strong>نوع المتصفح والجهاز:</strong> لتحسين تجربة المستخدم</li>
                                            <li><strong>نظام التشغيل:</strong> للتوافق التقني</li>
                                            <li><strong>سجل التصفح على موقعنا:</strong> لتحسين الخدمات</li>
                                            <li><strong>ملفات تعريف الارتباط (Cookies):</strong> لتخصيص التجربة</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Data Usage Section --}}
                    <section id="data-usage" class="mb-12 scroll-mt-24">
                        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-3 border-b-2 border-primary pb-3">
                            <i class="fas fa-cogs"></i>
                            كيف نستخدم بياناتك
                        </h2>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-lg border border-blue-200">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="bg-primary text-white w-12 h-12 rounded-full flex items-center justify-center">
                                        <i class="fas fa-file-invoice"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">إصدار الوثائق</h3>
                                </div>
                                <p class="text-gray-700">معالجة طلبات التأمين وإصدار وثائق التأمين الخاصة بك</p>
                            </div>

                            <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-lg border border-green-200">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="bg-primary text-white w-12 h-12 rounded-full flex items-center justify-center">
                                        <i class="fas fa-headset"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">خدمة العملاء</h3>
                                </div>
                                <p class="text-gray-700">التواصل معك بخصوص استفساراتك ومطالباتك التأمينية</p>
                            </div>

                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-lg border border-purple-200">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="bg-primary text-white w-12 h-12 rounded-full flex items-center justify-center">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">تحسين الخدمات</h3>
                                </div>
                                <p class="text-gray-700">تحليل البيانات لتطوير وتحسين خدماتنا ومنتجاتنا</p>
                            </div>

                            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 p-6 rounded-lg border border-yellow-200">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="bg-primary text-white w-12 h-12 rounded-full flex items-center justify-center">
                                        <i class="fas fa-bell"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">التنبيهات والإشعارات</h3>
                                </div>
                                <p class="text-gray-700">إرسال التذكيرات والإشعارات المهمة حول وثيقتك</p>
                            </div>

                            <div class="bg-gradient-to-br from-red-50 to-red-100 p-6 rounded-lg border border-red-200">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="bg-primary text-white w-12 h-12 rounded-full flex items-center justify-center">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">الامتثال القانوني</h3>
                                </div>
                                <p class="text-gray-700">الالتزام بمتطلبات هيئة التأمين والجهات التنظيمية</p>
                            </div>

                            <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 p-6 rounded-lg border border-indigo-200">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="bg-primary text-white w-12 h-12 rounded-full flex items-center justify-center">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">منع الاحتيال</h3>
                                </div>
                                <p class="text-gray-700">اكتشاف ومنع الأنشطة الاحتيالية لحمايتك وحماية الآخرين</p>
                            </div>
                        </div>
                    </section>

                    {{-- Data Protection Section --}}
                    <section id="data-protection" class="mb-12 scroll-mt-24">
                        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-3 border-b-2 border-primary pb-3">
                            <i class="fas fa-lock"></i>
                            حماية بياناتك
                        </h2>
                        
                        <div class="bg-gradient-to-r from-green-50 to-blue-50 p-6 rounded-lg border-r-4 border-primary mb-6">
                            <p class="text-gray-700 leading-relaxed mb-4">
                                نطبق أعلى معايير الأمان لحماية معلوماتك الشخصية من الوصول غير المصرح به أو التعديل أو الكشف أو التدمير.
                            </p>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-start gap-4 p-4 bg-white border border-gray-200 rounded-lg">
                                <div class="bg-green-100 text-green-600 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-certificate"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-2">تشفير SSL/TLS</h3>
                                    <p class="text-gray-700">جميع البيانات المرسلة عبر موقعنا محمية بتشفير 256-bit SSL</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 p-4 bg-white border border-gray-200 rounded-lg">
                                <div class="bg-blue-100 text-blue-600 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-server"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-2">خوادم آمنة</h3>
                                    <p class="text-gray-700">نستخدم خوادم محمية بجدران نارية متقدمة وأنظمة كشف التسلل</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 p-4 bg-white border border-gray-200 rounded-lg">
                                <div class="bg-purple-100 text-purple-600 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-user-lock"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-2">التحكم في الوصول</h3>
                                    <p class="text-gray-700">الوصول إلى البيانات مقتصر على الموظفين المصرح لهم فقط</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 p-4 bg-white border border-gray-200 rounded-lg">
                                <div class="bg-yellow-100 text-yellow-600 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-history"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-2">النسخ الاحتياطي المنتظم</h3>
                                    <p class="text-gray-700">نقوم بعمل نسخ احتياطية دورية لحماية بياناتك من الفقدان</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 p-4 bg-white border border-gray-200 rounded-lg">
                                <div class="bg-red-100 text-red-600 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-eye-slash"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-2">سياسة عدم المشاركة</h3>
                                    <p class="text-gray-700">لا نبيع أو نؤجر معلوماتك الشخصية لأطراف ثالثة أبداً</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Cookies Section --}}
                    <section id="cookies" class="mb-12 scroll-mt-24">
                        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-3 border-b-2 border-primary pb-3">
                            <i class="fas fa-cookie-bite"></i>
                            ملفات تعريف الارتباط (Cookies)
                        </h2>
                        
                        <div class="prose prose-lg max-w-none text-gray-700 mb-6">
                            <p>
                                نستخدم ملفات تعريف الارتباط لتحسين تجربتك على موقعنا. يمكنك التحكم في هذه الملفات من إعدادات متصفحك.
                            </p>
                        </div>

                        <div class="overflow-x-auto shadow-md rounded-lg">
                            <table class="min-w-full bg-white border border-gray-300 rounded-lg overflow-hidden">
                                <thead class="bg-gradient-primary text-white">
                                    <tr>
                                        <th class="px-6 py-4 text-right font-bold text-lg">نوع الملف</th>
                                        <th class="px-6 py-4 text-right font-bold text-lg">الغرض</th>
                                        <th class="px-6 py-4 text-right font-bold text-lg">المدة</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr class="hover:bg-blue-50 transition duration-200">
                                        <td class="px-6 py-4 font-medium text-gray-800" data-label="نوع الملف">ملفات ضرورية</td>
                                        <td class="px-6 py-4 text-gray-700" data-label="الغرض">تمكين الوظائف الأساسية للموقع</td>
                                        <td class="px-6 py-4 text-gray-600" data-label="المدة">جلسة العمل</td>
                                    </tr>
                                    <tr class="hover:bg-blue-50 transition duration-200">
                                        <td class="px-6 py-4 font-medium text-gray-800" data-label="نوع الملف">ملفات الأداء</td>
                                        <td class="px-6 py-4 text-gray-700" data-label="الغرض">تحليل أداء الموقع وتحسينه</td>
                                        <td class="px-6 py-4 text-gray-600" data-label="المدة">سنة واحدة</td>
                                    </tr>
                                    <tr class="hover:bg-blue-50 transition duration-200">
                                        <td class="px-6 py-4 font-medium text-gray-800" data-label="نوع الملف">ملفات التخصيص</td>
                                        <td class="px-6 py-4 text-gray-700" data-label="الغرض">حفظ تفضيلاتك واختياراتك</td>
                                        <td class="px-6 py-4 text-gray-600" data-label="المدة">6 أشهر</td>
                                    </tr>
                                    <tr class="hover:bg-blue-50 transition duration-200">
                                        <td class="px-6 py-4 font-medium text-gray-800" data-label="نوع الملف">ملفات التسويق</td>
                                        <td class="px-6 py-4 text-gray-700" data-label="الغرض">عرض إعلانات مناسبة لاهتماماتك</td>
                                        <td class="px-6 py-4 text-gray-600" data-label="المدة">3 أشهر</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6 bg-yellow-100 border-r-4 border-yellow-600 p-5 rounded-lg shadow-md">
                            <p class="text-gray-800 flex items-start gap-3 font-medium">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mt-1 text-xl"></i>
                                <span>يمكنك رفض ملفات تعريف الارتباط من خلال إعدادات المتصفح، لكن قد يؤثر ذلك على بعض وظائف الموقع.</span>
                            </p>
                        </div>
                    </section>

                    {{-- Third Party Section --}}
                    <section id="third-party" class="mb-12 scroll-mt-24">
                        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-3 border-b-2 border-primary pb-3">
                            <i class="fas fa-handshake"></i>
                            مشاركة البيانات مع أطراف ثالثة
                        </h2>
                        
                        <div class="bg-blue-100 border-r-4 border-blue-600 p-6 rounded-lg mb-6 shadow-md">
                            <p class="text-gray-800 leading-relaxed font-medium flex items-start gap-3">
                                <i class="fas fa-lock text-blue-600 text-xl mt-1"></i>
                                <span>نحن لا نبيع معلوماتك الشخصية. قد نشارك بياناتك مع أطراف ثالثة موثوقة في الحالات التالية فقط:</span>
                            </p>
                        </div>

                        <div class="space-y-4">
                            <div class="border-r-4 border-green-500 bg-green-50 p-5 rounded-lg shadow-md">
                                <h3 class="font-bold text-green-700 mb-3 flex items-center gap-2 text-lg">
                                    <i class="fas fa-building text-green-600"></i>
                                    شركات التأمين
                                </h3>
                                <p class="text-gray-800">لمعالجة طلبك وإصدار الوثيقة (التعاونية، ميدغلف، بوبا، الراجحي تكافل)</p>
                            </div>

                            <div class="border-r-4 border-blue-500 bg-white p-4 rounded-lg shadow-sm">
                                <h3 class="font-bold text-gray-800 mb-2 flex items-center gap-2">
                                    <i class="fas fa-credit-card text-blue-500"></i>
                                    بوابات الدفع
                                </h3>
                                <p class="text-gray-700">لمعالجة المدفوعات بشكل آمن (مدى، سداد، Visa، Mastercard)</p>
                            </div>

                            <div class="border-r-4 border-purple-500 bg-white p-4 rounded-lg shadow-sm">
                                <h3 class="font-bold text-gray-800 mb-2 flex items-center gap-2">
                                    <i class="fas fa-balance-scale text-purple-500"></i>
                                    الجهات التنظيمية
                                </h3>
                                <p class="text-gray-700">عند الطلب الرسمي من هيئة التأمين أو الجهات القضائية</p>
                            </div>

                            <div class="border-r-4 border-yellow-500 bg-white p-4 rounded-lg shadow-sm">
                                <h3 class="font-bold text-gray-800 mb-2 flex items-center gap-2">
                                    <i class="fas fa-tools text-yellow-500"></i>
                                    مزودي الخدمات التقنية
                                </h3>
                                <p class="text-gray-700">لاستضافة البيانات وصيانة الأنظمة (مع اتفاقيات سرية صارمة)</p>
                            </div>
                        </div>

                        <div class="mt-6 bg-red-100 border-r-4 border-red-600 p-5 rounded-lg shadow-md">
                            <p class="text-gray-800 flex items-center gap-3 font-bold text-lg">
                                <i class="fas fa-shield-alt text-red-600 text-xl"></i>
                                <span><strong class="text-red-700">ضمانة:</strong> جميع الأطراف الثالثة ملزمة بالحفاظ على سرية معلوماتك وعدم استخدامها لأغراض أخرى.</span>
                            </p>
                        </div>
                    </section>

                    {{-- User Rights Section --}}
                    <section id="user-rights" class="mb-12 scroll-mt-24">
                        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-3 border-b-2 border-primary pb-3">
                            <i class="fas fa-user-shield"></i>
                            حقوقك كمستخدم
                        </h2>
                        
                        <div class="grid md:grid-cols-2 gap-4">
                            <div class="bg-white border-2 border-primary p-5 rounded-lg hover:shadow-lg transition duration-300">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">حق الوصول</h3>
                                </div>
                                <p class="text-gray-700">طلب نسخة من بياناتك الشخصية المخزنة لدينا</p>
                                <a href="{{ asset('forms/data-access-request.html') }}" target="_blank" class="text-accent hover:underline text-sm mt-2 inline-block">اضغط هنا للطلب →</a>
                            </div>

                            <div class="bg-white border-2 border-primary p-5 rounded-lg hover:shadow-lg transition duration-300">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center">
                                        <i class="fas fa-pen"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">حق التصحيح</h3>
                                </div>
                                <p class="text-gray-700">تحديث أو تصحيح أي معلومات غير دقيقة</p>
                                <a href="{{ asset('forms/data-correction-request.html') }}" target="_blank" class="text-accent hover:underline text-sm mt-2 inline-block">اضغط هنا للطلب →</a>
                            </div>

                            <div class="bg-white border-2 border-primary p-5 rounded-lg hover:shadow-lg transition duration-300">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center">
                                        <i class="fas fa-trash"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">حق الحذف</h3>
                                </div>
                                <p class="text-gray-700">طلب حذف بياناتك (مع مراعاة الالتزامات القانونية)</p>
                                <a href="{{ asset('forms/data-deletion-request.html') }}" target="_blank" class="text-accent hover:underline text-sm mt-2 inline-block">اضغط هنا للطلب →</a>
                            </div>

                            <div class="bg-white border-2 border-primary p-5 rounded-lg hover:shadow-lg transition duration-300">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center">
                                        <i class="fas fa-ban"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">حق الاعتراض</h3>
                                </div>
                                <p class="text-gray-700">الاعتراض على معالجة بياناتك لأغراض تسويقية</p>
                                <a href="{{ asset('forms/data-deletion-request.html') }}" target="_blank" class="text-accent hover:underline text-sm mt-2 inline-block">اضغط هنا للطلب →</a>
                            </div>

                            <div class="bg-white border-2 border-primary p-5 rounded-lg hover:shadow-lg transition duration-300">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center">
                                        <i class="fas fa-download"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">حق النقل</h3>
                                </div>
                                <p class="text-gray-700">الحصول على بياناتك بصيغة قابلة للنقل</p>
                                <a href="{{ asset('forms/data-access-request.html') }}" target="_blank" class="text-accent hover:underline text-sm mt-2 inline-block">اضغط هنا للطلب →</a>
                            </div>

                            <div class="bg-white border-2 border-primary p-5 rounded-lg hover:shadow-lg transition duration-300">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center">
                                        <i class="fas fa-pause"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">حق التقييد</h3>
                                </div>
                                <p class="text-gray-700">تقييد معالجة بياناتك في ظروف معينة</p>
                                <a href="#contact" class="text-accent hover:underline text-sm mt-2 inline-block">اضغط هنا للطلب →</a>
                            </div>
                        </div>

                        <div class="mt-6 bg-gradient-to-r from-primary to-secondary text-white p-6 rounded-lg">
                            <p class="flex items-center gap-3">
                                <i class="fas fa-clock text-2xl"></i>
                                <span class="leading-relaxed">
                                    <strong>مدة الاستجابة:</strong> سنرد على طلبك خلال 30 يوم عمل كحد أقصى.
                                </span>
                            </p>
                        </div>
                    </section>

                    {{-- Children Privacy Section --}}
                    <section id="children-privacy" class="mb-12 scroll-mt-24">
                        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-3 border-b-2 border-primary pb-3">
                            <i class="fas fa-child"></i>
                            خصوصية الأطفال
                        </h2>
                        
                        <div class="bg-red-100 border-r-4 border-red-600 p-6 rounded-lg shadow-lg">
                            <div class="flex items-start gap-4">
                                <i class="fas fa-exclamation-triangle text-red-600 text-4xl"></i>
                                <div>
                                    <h3 class="font-bold text-red-700 mb-3 text-xl">حماية خاصة للقُصّر</h3>
                                    <p class="text-gray-800 mb-3 leading-relaxed font-medium">
                                        خدماتنا غير موجهة للأطفال دون سن 18 عاماً. لا نجمع عن قصد معلومات شخصية من الأطفال.
                                    </p>
                                    <ul class="list-disc list-inside space-y-2 text-gray-800">
                                        <li>إذا كنت ولي أمر واكتشفت أن طفلك قدم معلومات، يرجى الاتصال بنا فوراً</li>
                                        <li>سنقوم بحذف أي معلومات تخص القُصّر فوراً عند اكتشافها</li>
                                        <li>يتطلب إصدار وثائق التأمين للقُصّر موافقة ولي الأمر الخطية</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Policy Changes Section --}}
                    <section id="policy-changes" class="mb-12 scroll-mt-24">
                        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-3 border-b-2 border-primary pb-3">
                            <i class="fas fa-sync-alt"></i>
                            تحديثات السياسة
                        </h2>
                        
                        <div class="prose prose-lg max-w-none text-gray-700">
                            <p class="mb-4">
                                قد نقوم بتحديث سياسة الخصوصية من وقت لآخر لتعكس التغييرات في ممارساتنا أو القوانين المعمول بها.
                            </p>
                            
                            <div class="bg-blue-50 border border-blue-200 p-6 rounded-lg">
                                <h3 class="font-bold text-primary mb-3 flex items-center gap-2">
                                    <i class="fas fa-bell"></i>
                                    كيف سنخطرك بالتحديثات؟
                                </h3>
                                <ul class="list-disc list-inside space-y-2">
                                    <li>نشر النسخة المحدثة على هذه الصفحة</li>
                                    <li>تحديث تاريخ "آخر تحديث" في أعلى الصفحة</li>
                                    <li>إرسال إشعار عبر البريد الإلكتروني للتغييرات الجوهرية</li>
                                    <li>عرض تنبيه على موقعنا عند تسجيل الدخول</li>
                                </ul>
                            </div>

                            <div class="mt-6 bg-yellow-50 border-r-4 border-yellow-400 p-4 rounded-lg">
                                <p class="flex items-start gap-2">
                                    <i class="fas fa-info-circle text-yellow-500 mt-1"></i>
                                    <span><strong>نوصي بمراجعة هذه السياسة بانتظام</strong> للبقاء على اطلاع بكيفية حماية معلوماتك.</span>
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- Contact Section --}}
                    <section id="contact" class="mb-8 scroll-mt-24">
                        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-3 border-b-2 border-primary pb-3">
                            <i class="fas fa-envelope"></i>
                            اتصل بنا
                        </h2>
                        
                        <div class="bg-gradient-to-br from-primary to-secondary text-white p-8 rounded-lg">
                            <p class="text-lg mb-6 leading-relaxed">
                                إذا كان لديك أي استفسارات أو مخاوف بشأن سياسة الخصوصية أو ممارسات حماية البيانات، لا تتردد في التواصل معنا:
                            </p>
                            
                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="bg-white bg-opacity-10 backdrop-blur-sm p-6 rounded-lg">
                                    <div class="flex items-center gap-3 mb-3">
                                        <i class="fas fa-phone text-2xl"></i>
                                        <h3 class="font-bold text-lg">الهاتف</h3>
                                    </div>
                                    <p class="text-lg" dir="ltr">+966 11 123 4567</p>
                                    <p class="text-sm opacity-90 mt-1">السبت - الخميس: 9 صباحاً - 5 مساءً</p>
                                </div>

                                <div class="bg-white bg-opacity-10 backdrop-blur-sm p-6 rounded-lg">
                                    <div class="flex items-center gap-3 mb-3">
                                        <i class="fas fa-envelope text-2xl"></i>
                                        <h3 class="font-bold text-lg">البريد الإلكتروني</h3>
                                    </div>
                                    <p class="text-lg">privacy@bcare.sa</p>
                                    <p class="text-sm opacity-90 mt-1">سنرد خلال 24 ساعة</p>
                                </div>

                                <div class="bg-white bg-opacity-10 backdrop-blur-sm p-6 rounded-lg">
                                    <div class="flex items-center gap-3 mb-3">
                                        <i class="fas fa-map-marker-alt text-2xl"></i>
                                        <h3 class="font-bold text-lg">العنوان</h3>
                                    </div>
                                    <p class="leading-relaxed">الرياض - حي الملقا<br>طريق الملك فهد، برج بي كير<br>ص.ب 12345</p>
                                </div>

                                <div class="bg-white bg-opacity-10 backdrop-blur-sm p-6 rounded-lg">
                                    <div class="flex items-center gap-3 mb-3">
                                        <i class="fas fa-user-tie text-2xl"></i>
                                        <h3 class="font-bold text-lg">مسؤول حماية البيانات</h3>
                                    </div>
                                    <p class="text-lg">dpo@bcare.sa</p>
                                    <p class="text-sm opacity-90 mt-1">للطلبات الرسمية المتعلقة بالبيانات</p>
                                </div>
                            </div>

                            <div class="mt-8 pt-6 border-t border-white border-opacity-30">
                                <h3 class="font-bold mb-4 flex items-center gap-2">
                                    <i class="fas fa-file-alt"></i>
                                    نماذج الطلبات
                                </h3>
                                <div class="flex flex-wrap gap-3">
                                    <a href="{{ asset('forms/data-access-request.html') }}" target="_blank" class="bg-white text-primary px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-300 inline-flex items-center gap-2">
                                        <i class="fas fa-download"></i>
                                        طلب الوصول للبيانات
                                    </a>
                                    <a href="{{ asset('forms/data-deletion-request.html') }}" target="_blank" class="bg-white text-primary px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-300 inline-flex items-center gap-2">
                                        <i class="fas fa-download"></i>
                                        طلب حذف البيانات
                                    </a>
                                    <a href="{{ asset('forms/data-correction-request.html') }}" target="_blank" class="bg-white text-primary px-4 py-2 rounded-lg hover:bg-gray-100 transition duration-300 inline-flex items-center gap-2">
                                        <i class="fas fa-download"></i>
                                        طلب تصحيح البيانات
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Footer Note --}}
                    <div class="bg-gray-100 border border-gray-300 p-6 rounded-lg text-center">
                        <p class="text-gray-700 mb-2">
                            <i class="fas fa-shield-alt text-primary text-xl ml-2"></i>
                            <strong>بي كير للتأمين</strong> - ملتزمون بحماية خصوصيتك وأمان معلوماتك
                        </p>
                        <p class="text-sm text-gray-600">
                            مرخص من هيئة التأمين السعودية | رقم الترخيص: 123456789
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <div class="no-print">
        @include('layouts.footer')
    </div>

    {{-- Back to Top Button --}}
    <button id="backToTop" 
            class="fixed bottom-8 left-8 bg-primary text-white w-12 h-12 rounded-full shadow-lg hover:bg-secondary transition duration-300 opacity-0 pointer-events-none no-print"
            onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
        <i class="fas fa-arrow-up"></i>
    </button>

    {{-- JavaScript --}}
    <script>
        // Accordion Toggle
        function toggleAccordion(id) {
            const content = document.getElementById(id);
            const icon = document.getElementById('icon-' + id);
            
            content.classList.toggle('active');
            icon.classList.toggle('fa-chevron-down');
            icon.classList.toggle('fa-chevron-up');
        }

        // Active Navigation Link
        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-link');
            
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= sectionTop - 200) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });

        // Back to Top Button
        window.addEventListener('scroll', () => {
            const backToTop = document.getElementById('backToTop');
            if (window.pageYOffset > 300) {
                backToTop.classList.remove('opacity-0', 'pointer-events-none');
                backToTop.classList.add('opacity-100');
            } else {
                backToTop.classList.add('opacity-0', 'pointer-events-none');
                backToTop.classList.remove('opacity-100');
            }
        });

        // Download PDF Function
        function downloadPDF() {
            alert('سيتم تحميل PDF قريباً. هذه الميزة قيد التطوير.');
            // يمكن استخدام مكتبة jsPDF أو html2pdf.js لتوليد PDF
        }

        // Smooth Scroll for All Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>

</body>
</html>
