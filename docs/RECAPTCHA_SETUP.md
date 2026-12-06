# إعداد Google reCAPTCHA v3

يستخدم الموقع reCAPTCHA v3 كحماية خلفية من البوتات على جميع الصفحات العامة، دون أي تحدٍّ مرئي للمستخدم.

## كيف تعمل الحماية

1. عند تحميل أي صفحة عامة، يُنفَّذ reCAPTCHA بإجراء `page_view` في الخلفية (`resources/views/partials/recaptcha-v3.blade.php`).
2. يُرسَل الرمز إلى `POST /recaptcha/page-verify` (`RecaptchaPageVerifyController`) ليتحقق منه الخادم عبر Google.
3. إذا كانت النتيجة أقل من `RECAPTCHA_MIN_SCORE` تُعلَّم الجلسة كبوت لمدة 30 دقيقة.
4. يمنع `BlockRecaptchaBots` الجلسات المعلَّمة من إرسال أي طلب (POST/PUT/PATCH/DELETE). التصفح العادي (GET) يبقى متاحاً، وأي تحقق ناجح لاحق يرفع الحظر.
5. إذا تعذر الاتصال بخوادم Google لا يُحظر الزائر.

لا تُضاف reCAPTCHA إلى نماذج جديدة؛ الحماية على مستوى الصفحات فقط.

## 1. إنشاء المفاتيح (أو إعادة إنشاء المفتاح السري)

> ⚠️ إذا ظهر المفتاح السري في أي محادثة أو رسالة أو مستودع، اعتبره مكشوفاً وأعد إنشاءه فوراً.

1. افتح [لوحة Google reCAPTCHA](https://www.google.com/recaptcha/admin).
2. اختر الموقع الحالي (أو أنشئ موقعاً جديداً بنوع **reCAPTCHA v3** ونطاق `taminkom.insure`).
3. لإعادة إنشاء المفاتيح: الإعدادات ⚙️ ← **Keys / المفاتيح** ← تدوير المفاتيح أو حذف الموقع وإنشاء موقع جديد.
4. انسخ **Site key** (عام، يظهر في الصفحة) و **Secret key** (سري، للخادم فقط).
5. بعد تحديث السيرفر بالمفتاح الجديد، تأكد أن المفتاح القديم لم يعد صالحاً.

لا تضع المفتاح السري أبداً في الكود أو في `.env.example` أو في GitHub.

## 2. متغيرات `.env`

أضف إلى ملف `.env` على السيرفر:

```env
RECAPTCHA_ENABLED=true
RECAPTCHA_SITE_KEY=ضع_مفتاح_الموقع_هنا
RECAPTCHA_SECRET_KEY=ضع_المفتاح_السري_الجديد_هنا
RECAPTCHA_MIN_SCORE=0.5
```

ملاحظات:

- `config/services.php` يقرأ `RECAPTCHA_V3_SITE_KEY` و `RECAPTCHA_V3_SECRET_KEY` أولاً إن وُجدا، ثم يرجع إلى `RECAPTCHA_SITE_KEY` و `RECAPTCHA_SECRET_KEY`. إذا كانت متغيرات `V3` موجودة في `.env` فتأكد أنها تشير إلى القيم الجديدة نفسها (مثلاً `RECAPTCHA_V3_SECRET_KEY="${RECAPTCHA_SECRET_KEY}"`) أو احذفها.
- `RECAPTCHA_MIN_SCORE` بين `0.0` و `1.0`. القيمة `0.5` مناسبة للبداية؛ ارفعها لحماية أشد أو اخفضها إذا حُظر مستخدمون حقيقيون.
- لإيقاف الحماية فوراً عند أي مشكلة: `RECAPTCHA_ENABLED=false`.
- إذا كانت الواجهة (Vite/React) تستخدم `VITE_RECAPTCHA_SITE_KEY` فيجب إعادة بناء الأصول بعد تغييره (`npm run build`).

## 3. تحديث الإعدادات على السيرفر

بعد تعديل `.env`:

```bash
cd /path/to/project
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache   # إذا كان المشروع يستخدم route cache
```

ثم أعد تشغيل خدمات PHP إن لزم (مثلاً `sudo systemctl reload php8.2-fpm`) وعمّال الطوابير (`php artisan queue:restart`).

## 4. التحقق

1. افتح الصفحة الرئيسية وتأكد من ظهور شارة reCAPTCHA أسفل الصفحة.
2. في أدوات المطور ← Network، تأكد أن `POST /recaptcha/page-verify` يعيد `200` و `{"ok":true}`.
3. راجع `storage/logs/laravel.log` بحثاً عن `reCAPTCHA page check flagged session as bot` أو أخطاء التحقق.
4. من لوحة Google reCAPTCHA راقب توزيع النتائج (Scores) خلال الأيام الأولى واضبط `RECAPTCHA_MIN_SCORE` حسبها.
