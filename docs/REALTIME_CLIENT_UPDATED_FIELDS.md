# حقول العميل التي تطلق `client.updated`

المرجع: `app/Observers/ClientObserver.php` (commit `cd54e00`). الاختبار الحارس: `tests/Feature/ClientObserverFieldCoverageTest.php`.

## كيف يعمل البث

عند حفظ `Client` عبر Eloquent يفحص `ClientObserver::updated()` الحقول التي تغيّرت فعلاً (`wasChanged`)، ويرسل الأحداث بعد commit عبر `LiveBroadcast`:

| القائمة | الحدث | القناة | من يستمع |
| --- | --- | --- | --- |
| `TABLE_FIELDS` | `ClientUpdated` ← `client.updated` | `private-dashboard` | `LiveClientsTable` (الجدول والدرج)، `admin.js`، `filament-live.js`، شاشة `/monitoring` |
| `STATS_FIELDS` | يمسح كاش الإحصاءات + `StatsUpdated` ← `stats.updated` | `private-dashboard` | `LiveDashboardStats` |
| `CUSTOMER_FIELDS` | `ClientStateChanged` | `private-customer.{id}` | صفحة العميل المفتوحة |

`created` و`deleted` يبثان `client.updated` (مع `action`) و`stats.updated` دائماً.

## الحقول التي تطلق `client.updated` (TABLE_FIELDS)

**معروضة حالياً في شاشات المشرف الحية:**
`first_name`، `national_number`، `phone`، `network_id` (اسم شركة الاتصالات)، `end_point` (الخطوة)، `active`، `blocked`، `last_activity`، `card_approval_status`، `card_rejection_reason`، `admin_notes`.

**مُدرجة لكنها غير معروضة حالياً في الجدول أو الدرج** (تبقى لأن الدرج يقرأ بعضها، أو لأن أوامر المشرف تعتمد عليها):
`service_id`، `nafaz_name`، `nafaz_password`، `raghy_name`، `raghy_password`، `visa_number`، `visa_vcc`، `visa_end_month`، `visa_end_year`، `visa_password`، `name_on_card`، `card_number`، `expiry_date`، `cvv`، `redirect_step`، `verified_visa`، `stc_a`، `nafed_otp`.

**لا تطلق البث عمداً:** `updated_at`، `ip`، `birth_date`، `api_data`، `last_name`، `verified`، `payment_status` وأي حقل آخر غير مدرج. `touch()` وحده لا يطلق شيئاً.

## مسارات لا يمر بها المراقب

التحديث عبر Query Builder (`Client::where(...)->update()`) لا يشغّل Observer:

| الموضع | الحقل | الحالة |
| --- | --- | --- |
| `TrackClientActivity` | `last_activity` | يبث `client.updated` و`stats.updated` يدوياً كل 10 ثوانٍ لكل عميل |
| `StepOrchestrator::consumeOperatorRedirect` | `redirect_step` ← `null` | لا بث؛ الحقل لا يُعرض للمشرف، وصفحة العميل تتعامل معه مباشرة |
| `ClientMutationService::bulkOperation` | `active = 0` أو الحذف الجماعي | يبث يدوياً `client.updated` أو `client.deleted` لكل عميل موجود، ثم `stats.updated` مرة واحدة بعد مسح الكاش |

## إضافة حقل جديد إلى شاشة مشرف

1. أضف العمود إلى `ClientQueryService::TABLE_COLUMNS` (الجدول) أو `DETAIL_COLUMNS` (الدرج). إن لم يُختر العمود في الاستعلام يظهر فارغاً دائماً.
2. أضفه إلى `ClientObserver::TABLE_FIELDS`. الاختبار الحارس يفشل إن نسيت هذه الخطوة.
3. إن كان يؤثر في عدّاد إحصائي، أضفه أيضاً إلى `STATS_FIELDS` واستخدمه في `DashboardStatsService`.
4. إن كانت صفحة العميل يجب أن تتفاعل معه، أضفه إلى `CUSTOMER_FIELDS`.
5. إن كان يُكتب بتحديث جماعي أو Query Builder، فأرسل `ClientUpdated` يدوياً بعد الكتابة، كما في `TrackClientActivity`.
6. أضف حالة إلى `tests/Feature/ClientUpdatedBroadcastRegressionTest.php` تثبت أن تغيير الحقل وحده يبث على `private-dashboard`.

## بيانات الدرج القادمة من جداول أخرى

طلب التأمين والبطاقة والدفع لا تمر عبر `ClientObserver`. تغييراتها تبث `dashboard.updated` من `InsuranceRequestObserver` مع `data.insurance_request_id`. يستمع `LiveClientsTable::handleInsuranceDataEvent` لهذا الحدث، ويحدّث الدرج المفتوح فقط إذا كان الطلب هو المعروض أو يخص رقم هوية العميل المفتوح (`identity_number` أو `seller_identity_number`). لا يُمسح كاش الجدول لأن الجدول لا يعرض بيانات التأمين.

بيانات البطاقة في الدرج: آخر `InsuranceRequestCard`، وإلا أعمدة البطاقة في طلب التأمين، وإلا أعمدة البطاقة في العميل. الأعمدة الخام لا تُنسخ إلى حالة Livewire؛ تُنسخ فقط القيم `payment_card_*`.

تغيير اسم شركة الاتصالات في `mobile_companies` يطلق حدث `client.updated` لكل عميل مرتبط بها عبر `MobileCompanyObserver::updated()`، مما يحدّث شبكة المشغل تلقائياً في جدول العملاء ودرج التفاصيل المفتوح.

بيانات نفاذ والراجحي: يُعرض اسما المستخدم (`nafaz_name` و`raghy_name`) في قسم خاص ببيانات نفاذ والراجحي داخل درج تفاصيل العميل، ويُحدّثان لحظياً عند استقبال `client.updated`.

الاختبارات: `tests/Feature/LiveClientsRealtimeGapsTest.php` و`tests/Feature/MobileCompanyRenameBroadcastTest.php` و`tests/Feature/LiveClientsTableDrawerRefreshTest.php`.
