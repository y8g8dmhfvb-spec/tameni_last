{{-- ⚡ Load scripts in optimal order --}}
    {{-- @vite is already loaded in top.blade.php --}}
    
    {{-- 📦 jQuery - Required BEFORE main.js --}}
        <script>
        if (typeof window.jQuery === 'undefined') {
            document.write('<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"><\/script>');
        }
    </script>

    {{-- ⚡ Performance Optimizer --}}
    <script src="{{ asset('js/performance-optimizer.js') }}"></script>

    {{-- Structured Data (JSON-LD) for SEO --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "InsuranceAgency",
        "name": "BCare Insurance",
        "alternateName": "عناية للتأمين",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('style_files/frontend/img/Bcare-logo.svg') }}",
        "description": "وسيط تأمين معتمد في المملكة العربية السعودية - تأمين المركبات، الطبي، والممتلكات",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "SA",
            "addressLocality": "الرياض",
            "addressRegion": "الرياض"
        },
        "areaServed": "SA",
        "serviceType": ["تأمين المركبات", "التأمين الطبي", "تأمين الممتلكات"],
        "priceRange": "$$",
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "Customer Service",
            "availableLanguage": ["Arabic", "English"]
        }
    }
    </script>

    {{--📦 Defer heavy libraries to improve FCP/LCP --}}
    {{-- SweetAlert2 is loaded via Vite bundle (resources/js/app.js) with both window.SWal and window.Swal exposed --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/js/all.min.js" defer></script>

    {{-- 🎯 Main.js after Vite bundle --}}
    <script src="{{ asset('style_files/frontend/js/main.js') }}" defer></script>

    {{-- 📱 Mobile Layout Fixer - High Priority --}}
    <script src="{{ asset('js/mobile-layout-fixer.js') }}"></script>

    {{-- 🍎 iOS Enhancements - Safari/iPhone/iPad Optimizations --}}
    <script src="{{ asset('js/ios-enhancements.js') }}" defer></script>

    {{-- three.min.js (558 KB) removed - not used in the application --}}

    @stack('page-vendors-js')

    <script>
    // ⚠️ DISABLE SERVICE WORKER - Clear all caches and unregister
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.getRegistrations().then(function(registrations) {
            for(let registration of registrations) {
                registration.unregister();
                console.log('✅ Service Worker unregistered:', registration.scope);
            }
        });
    }
    
    if ('caches' in window) {
        caches.keys().then(keys => {
            keys.forEach(key => {
                caches.delete(key);
                console.log('✅ Cache cleared:', key);
            });
        });
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        if (window.jQuery) {
            const datepickerScript = document.createElement('script');
            datepickerScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.5.0/js/bootstrap-datepicker.js';
            datepickerScript.onload = function() {
                window.jQuery('.date-own').datepicker({
                    minViewMode: 2,
                    format: 'yyyy'
                });
                console.log('✅ Bootstrap Datepicker initialized');
            };
            document.head.appendChild(datepickerScript);
        }

        console.log('jQuery:', window.jQuery ? window.jQuery.fn.jquery : '❌ Not loaded');
        console.log('Bootstrap:', typeof window.bootstrap !== 'undefined' ? '✅ Loaded' : '❌ Not loaded');
        console.log('Slick:', window.jQuery && window.jQuery.fn.slick ? '✅ Loaded' : '❌ Not loaded');
    });
    </script>

    {{-- 🔄 Service Worker Cleanup (deferred to not block rendering) --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.getRegistrations().then(function(registrations) {
                    for(let registration of registrations) registration.unregister();
                });
            });
        }
        if ('caches' in window) {
            window.addEventListener('load', function() {
                caches.keys().then(function(names) {
                    for (let name of names) caches.delete(name);
                });
            });
        }
    </script>

    @include('partials.overflow-detector')

    @include('partials.loading-screen')

</body>
</html>
