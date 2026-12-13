// resources/js/app.js

import './bootstrap';

// ========== Laravel Echo & Reverb WebSocket ==========
import './echo';

// ========== Live Visitor Tracking & Reverb Overrides ==========
import './visitor-tracker';

// ========== BCare Custom Styles ==========
import '../css/bcare-core.css';
import '../css/bcare-components.css';
import '../css/bcare-footer.css';

// ========== jQuery ==========
// One copy per page, loaded by Blade as a classic script (partials/jquery.blade.php).
// Bundled imports of `jquery` (slick-carousel) resolve to that same window.jQuery
// through the alias in vite.config.js.
import $ from 'jquery';

// ========== js-cookie (Modern Cookie Management) ==========
import Cookies from 'js-cookie';
window.Cookies = Cookies;

// ========== Cookie Manager (إدارة تفضيلات المستخدم) ==========
import { initializeCookieManager } from './cookie-manager';

// ========== Passive Events Fix (After jQuery) ==========
import './passive-listeners';

// ========== Alpine ==========
import Alpine from 'alpinejs';
window.Alpine = Alpine;

// ========== Bootstrap 5 ==========
import 'bootstrap/dist/css/bootstrap.min.css';
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

// ========== Slick ==========
import 'slick-carousel/slick/slick.css';
import 'slick-carousel/slick/slick-theme.css';
import 'slick-carousel';

// ========== AOS ==========
import 'aos/dist/aos.css';
import AOS from 'aos';

// ========== Fancybox v4 (بدون jQuery) ==========
import '@fancyapps/ui/dist/fancybox/fancybox.css';
import { Fancybox } from '@fancyapps/ui';


// ========== تهيئة بعد جاهزية DOM ==========
$(function () {
  // AOS
  AOS.init({ duration: 1000, once: true });

  // Fancybox v4
  Fancybox.bind('[data-fancybox]', {});

        // Slick Slider مع تحسينات الأداء
  if ($.fn.slick) {
    const $hero = $('.heroSlider');
    if ($hero.length && !$hero.hasClass('slick-initialized')) {
      $hero.slick({
      infinite: false,
      dots: true,
      rtl: true,
      autoplay: true,
      autoplaySpeed: 3000,
      speed: 500,
      cssEase: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)',
      useCSS: true,
      useTransform: true,
      waitForAnimate: false,
      lazyLoad: 'progressive',
      touchThreshold: 10,
      });
    }

    const $partners = $('.partnersSlider');
    if ($partners.length && !$partners.hasClass('slick-initialized')) {
      $partners.slick({
      dots: true,
      infinite: false,
      speed: 400,
      slidesToShow: 4,
      slidesToScroll: 1,
      rtl: true,
      cssEase: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)',
      useCSS: true,
      useTransform: true,
      waitForAnimate: false,
      lazyLoad: 'progressive',
      touchThreshold: 10,
      responsive: [
        { breakpoint: 1024, settings: { slidesToShow: 3, slidesToScroll: 3, infinite: true, dots: true } },
        { breakpoint: 600,  settings: { slidesToShow: 2, slidesToScroll: 2 } },
        { breakpoint: 480,  settings: { slidesToShow: 2, slidesToScroll: 1 } },
      ],
      });
    }

    console.log('✅ Slick Slider initialized with performance optimizations');
  } else {
    console.warn('⚠️ Slick غير محمّل.');
  }

  // Datepicker (لو موجود عبر npm أو سكربت منفصل)
  if ($.fn.datepicker) {
    $('.date-own').datepicker({ minViewMode: 2, format: 'yyyy' });
  }

  console.log('jQuery via Vite (using existing):', window.jQuery?.fn?.jquery || 'from page');
  
  // تهيئة Cookie Manager
  initializeCookieManager();
});

// شغّل Alpine في النهاية
Alpine.start();

// ========== SweetAlert2 ==========
// The only SweetAlert2 on pages that use this bundle (no CDN copy, no fallback).
// Page scripts use both spellings, so expose both.
import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';
window.Swal = Swal;
window.SWal = Swal;

console.log('SweetAlert2 via Vite:', Swal.fire);

// ========== DEBUG: trace unknown console messages ==========
(function () {
  const tag = '[TRACE]';
  const originalWarn = console.warn.bind(console);
  const originalError = console.error.bind(console);
  const originalLog = console.log.bind(console);
  
  const wrap = (fn, kind) => function (...args) {
    try {
      console.groupCollapsed(`${tag} ${kind}`);
      originalLog(...args);
      console.trace();
    } finally {
      console.groupEnd();
    }
    return fn.apply(this, args);
  };
  
  try {
    console.warn = wrap(originalWarn, 'warn');
    console.error = wrap(originalError, 'error');
  } catch (_) {}

  window.addEventListener('error', e => {
    try {
      console.groupCollapsed(`${tag} window.error`);
      originalError(e.message, e.filename, e.lineno + ':' + e.colno);
      if (e.error) originalError(e.error);
      console.trace();
    } finally { console.groupEnd(); }
  }, { passive: true });

  window.addEventListener('unhandledrejection', e => {
    try {
      console.groupCollapsed(`${tag} unhandledrejection`);
      originalError(e.reason);
      console.trace();
    } finally { console.groupEnd(); }
  }, { passive: true });
})();
