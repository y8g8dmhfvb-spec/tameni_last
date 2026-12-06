# دليل إدارة الأصول: متى يُستخدم `asset()` ومتى تُستخدم تكاملات Vite

## 1. المقدمة والغرض (Purpose & Scope)
يوثق هذا الدليل المعايير الهندسية الصارمة المعمول بها في مشروع **BCare / Tameni** لإدارة الأصول الرقمية (Assets)، وتحديد الحدود الواضحة بين:
1. **خط أنابيب التجميع الحديث (Vite Bundling Pipeline):** المخصص لتطوير وتجميع كود JavaScript وCSS الحديث.
2. **الأصول الثابتة المستقلة (Public Static Assets):** المخدومة مباشرة عبر خادم الويب (Nginx) باستخدام دالة المساعد `asset()`.

تم اعتماد هذا الدليل لمنع تكرار الأصول، وضمان استقرار الروابط في بيئات الإنتاج، وتفادي أخطاء 404 الناتجة عن الاعتماد الهش على أرقام التجزئة (Hashes).

---

## 2. مصفوفة القرار السريع (Asset Decision Matrix)

| نوع الأصل | مسار التخزين | طريقة الاستدعاء في Blade | المسؤول عن الخدمة | التعليل والهدف |
| :--- | :--- | :--- | :--- | :--- |
| **سكربتات تفاعلية ومكتبات JS** | `resources/js/` | `@vite(['resources/js/app.js'])` | Vite / Rollup | التحويل (ES Modules)، الضغط (Terser)، وتجزئة الحزم (Code Splitting). |
| **ملفات CSS ومكونات التصميم** | `resources/css/` | `@vite(['resources/css/app.css'])` | Vite / PostCSS | معالجة Tailwind/PostCSS، والضغط بصيغتي Gzip وBrotli. |
| **صور وشعارات الواجهة الثابتة** | `public/style_files/frontend/img/` | `{{ asset('style_files/.../file.png') }}` | خادم Nginx مباشرة | ملفات ثابتة لا تتغير مع البناء، وتُخدم بأقصى سرعة دون تجزئة. |
| **ملفات Favicon وأيقونات المتصفح** | `public/` أو `public/style_files/` | `{{ asset('favicon.ico') }}` | خادم Nginx مباشرة | معيارية المتصفحات للوصول المباشر الثابت. |
| **ملفات CSS موروثة/مستقلة** | `public/css/` | `{{ asset('css/custom.css') }}` | خادم Nginx مباشرة | ملفات معزولة لا تحتاج تجميعاً أو تحويلاً برمجياً. |
| **ملفات ومرفقات المستخدم** | `public/storage/` أو مسار DB | `{{ asset($model->image) }}` | Nginx / Local Storage | مدخلات حيوية متغيرة لا علاقة لها بحزم البناء. |

---

## 3. متى تُستخدم تكاملات Vite (`@vite`)؟

تُستخدم تكاملات Vite حصرياً لنقاط الدخول البرمجية (Entry Points) المعرفة في `vite.config.js`، والتي تحتاج إلى معالجة وبناء:

### الخصائص:
- **تحويل وتجميع الكود:** إدارة الاعتماديات (Alpine.js, Laravel Echo, Pusher/Reverb, Bootstrap 5, SweetAlert2, Fancybox, Slick Slider).
- **التحسين والضغط:** تقليص الحجم (Minification)، تقسيم الحزم (Vendor Chunks)، والتوليد التلقائي لملفات المضغوطة `.gz` و`.br`.
- **التعطيل التلقائي لـ Cache:** إضافة Hash لكل ملف في بيئة الإنتاج يتم جلبه تلقائياً عبر `manifest.json`.

### نقاط الدخول المعتمدة (`vite.config.js`):
- `resources/css/app.css` & `resources/js/app.js` (الواجهة الأمامية للموقع).
- `resources/css/admin.css` & `resources/js/admin.js` (لوحة تحكم الإدارة).
- `resources/css/reference-dashboard.css` & `resources/js/reference-dashboard.js` (لوحة المراقبة المرجعية).
- `resources/css/filament/admin/theme.css` (قالب Filament المخصص).

### أمثلة حية من قوالب Blade الحالية:

#### أ. تضمين حزمة الواجهة الأمامية الرئيسية (`resources/views/layouts/top.blade.php`):
```blade
{{-- تحميل حزمة الواجهة الأمامية المجمعة عبر Vite --}}
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

#### ب. تضمين حزمة لوحة الإدارة (`resources/views/admin/dashboard/layout/master.blade.php`):
```blade
{{-- استدعاء أصول لوحة التحكم المجمعة --}}
@vite(['resources/css/admin.css', 'resources/js/admin.js'])
```

#### ج. تضمين حزمة صفحات بيانات التأمين (`resources/views/layouts/insurance-Statements.blade.php`):
```blade
@vite(['resources/js/app.js', 'resources/css/app.css'])
```

---

## 4. متى تُستخدم دالة المساعد `asset()`؟

تُستخدم دالة `asset()` للأصول الثابتة الموجودة مباشرة داخل مجلد `public/`، والتي لا تتطلب أي معالجة عبر Node.js أو Rollup.

### الخصائص:
- تُشير تلقائياً إلى جذر مجلد `public/` في التطبيق.
- تُخدم بمرور مباشر عبر خادم الويب (Nginx/Apache) مع تفعيل التخزين المؤقت (Browser Cache Headers).
- لا تعتمد على ملف `manifest.json`، ومساراتها ثابتة وموثوقة ولا تتأثر بإعادة تشغيل `npm run build`.

### أمثلة حية من قوالب Blade الحالية:

#### أ. أيقونة التحميل في صفحة بيانات التأمين (`resources/views/insuranceInformation.blade.php`):
```blade
{{-- مسار ثابت ومستقر يخدم مباشرة من public/style_files/frontend/img/loading.png --}}
<img src="{{ asset('style_files/frontend/img/loading.png') }}" 
     alt="BCare" 
     style="width: 60px; height: 60px; object-fit: contain;">
```

#### ب. الشعارات والأيقونات والملفات المرجعية في الهيدر (`resources/views/layouts/top.blade.php`):
```blade
{{-- أيقونات وشعارات المتصفح --}}
<link rel="shortcut icon" href="{{ asset('style_files/frontend/img/Logo.png') }}" type="image/x-icon">
<link rel="icon" href="{{ asset('style_files/frontend/img/Logo.png') }}" type="image/png">

{{-- ملفات CSS ثابتة معزولة مع معامل إصدار --}}
<link rel="stylesheet" href="{{ asset('css/bcare-mobile-rtl-fix.css') }}">
<link rel="stylesheet" href="{{ asset('style_files/frontend/css/bcare-footer.css') }}?v={{ config('app.asset_version') }}">
<link rel="stylesheet" href="{{ asset('css/tevnoreest-style.css') }}">
```

#### ج. شعار صفحة الدخول للوحة التحكم (`resources/views/admin/auth/login.blade.php`):
```blade
<link rel="icon" type="image/svg+xml" href="{{ asset('style_files/frontend/img/Bcare-logo.svg') }}">
<link rel="alternate icon" href="{{ asset('favicon.ico') }}">
```

#### د. الصور الافتراضية وصور المشرفين في لوحة الإدارة (`resources/views/admin/admins/create.blade.php`):
```blade
<img src="{{ asset('style_files/shared/images_default/blueray_logo.jpg') }}" alt="Default Logo">
```

---

## 5. المحاذير الهندسية والممارسات الممنوعة (Strict Anti-Patterns)

1. **حظر استيراد `public/` في ملفات JavaScript (`import.meta.glob`):**
   * **المحظور:** كتابة `import.meta.glob(['../../public/**'])` داخل `resources/js/app.js`.
   * **السبب:** يخالف معيار Vite الرسمي، ويؤدي إلى نسخ آلاف الملفات وإعادة تصديرها بأسماء مشفرة داخل `public/build/assets/`، مما أدى سابقاً لزيادة حجم البناء بأكثر من 5.4 ميجابايت ومضاعفة المانيفست.

2. **حظر كتابة مسارات الهاش التابعة لـ Vite يدوياً في Blade:**
   * **المحظور:** كتابة `src="{{ asset('build/assets/png/loading-BfnjevCH.png') }}"`.
   * **السبب:** أي تعديل طفيف أو إعادة بناء للواجهة سيعيد حساب الهاش، مما ينتج عنه أخطاء `404 Not Found` وانهيار لعناصر الواجهة.

3. **عدم إدراج كلمة `public/` داخل وسيط `asset()`:**
   * **المحظور:** `asset('public/style_files/img/logo.png')`.
   * **الصحيح:** `asset('style_files/img/logo.png')`؛ لأن دالة `asset()` تعتبر `public/` هو جذر الرابط تلقائياً.

4. **عدم وضع الأصول الثابتة الضخمة داخل `resources/` دون حاجة:**
   * ملفات الصور الثابتة، والخطوط المعزولة، والمستندات مكانها الطبيعي `public/style_files/`، ولا توضع داخل `resources/` إلا إذا كانت مستوردة ومدمجة في ملفات CSS عبر قواعد `@font-face` أو `background: url()`.

---

## 6. قائمة التحقق للمطورين (Developer Checklist)

عند إضافة أي أصل جديد للمشروع:
- [ ] **هل الأصل عبارة عن كود تفاعلي أو مكتبة JS؟**  
  ← ضعه في `resources/js/` واستدعه عبر نقطة الدخول بـ `@vite`.
- [ ] **هل الأصل عبارة عن ملف CSS حديث يحتاج Tailwind أو معالجة؟**  
  ← ضعه في `resources/css/` واستدعه عبر `@vite`.
- [ ] **هل الأصل صورة، أيقونة، شعار، أو خط ثابت للواجهة؟**  
  ← ضعه في `public/style_files/` واستدعه في Blade بـ `{{ asset('style_files/...') }}`.
- [ ] **هل الأصل ملف تم رفعه بواسطة المستخدم أو النظام؟**  
  ← تأكد من تخزينه في قرص التخزين واستدعائه بـ `{{ asset(...) }}` أو `{{ Storage::url(...) }}`.
