@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

<!DOCTYPE html>
<html lang="{{ $isArabic ? 'ar' : 'en' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isArabic ? 'شروط وأحكام الدفع الإلكتروني | بي كير' : 'Electronic Payment Terms & Conditions | BCare' }}</title>

    {{-- Noto Sans Arabic Font --}}
    <link rel="stylesheet" href="{{ asset('css/noto-sans-arabic.css') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Noto Sans Arabic', 'Cairo', 'Tajawal', sans-serif;
        }

        body {
            background: #f5f7fa;
            padding: 20px;
            line-height: 1.8;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header p {
            opacity: 0.9;
            font-size: 14px;
        }

        .content {
            padding: 40px;
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 20px;
            color: #146394;
            font-weight: 700;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }

        .section-content {
            color: #333;
            font-size: 15px;
        }

        .section-content ul {
            {{ $isArabic ? 'margin-right: 20px;' : 'margin-left: 20px;' }}
            margin-top: 10px;
        }

        .section-content li {
            margin-bottom: 8px;
        }

        .highlight-box {
            background: #f0f8ff;
            {{ $isArabic ? 'border-right: 4px solid #146394;' : 'border-left: 4px solid #146394;' }}
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }

        .warning-box {
            background: #fff3cd;
            {{ $isArabic ? 'border-right: 4px solid #ffc107;' : 'border-left: 4px solid #ffc107;' }}
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }

        .success-box {
            background: #d4edda;
            {{ $isArabic ? 'border-right: 4px solid #28a745;' : 'border-left: 4px solid #28a745;' }}
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }

        .footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            color: #666;
            font-size: 13px;
        }

        .print-btn {
            background: #146394;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            font-weight: 600;
        }

        .print-btn:hover {
            background: #0f4570;
        }

        .back-btn {
            display: inline-block;
            background: #6c757d;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            {{ $isArabic ? 'margin-left: 10px;' : 'margin-right: 10px;' }}
            font-weight: 600;
        }

        .back-btn:hover {
            background: #5a6268;
        }

        @media print {
            .print-btn, .back-btn {
                display: none;
            }
        }
    </style>
    @include('partials.recaptcha-v3')
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $isArabic ? 'شروط وأحكام الدفع الإلكتروني' : 'Electronic Payment Terms & Conditions' }}</h1>
            <p>{{ $isArabic ? 'آخر تحديث:' : 'Last Updated:' }} {{ now()->format('Y/m/d') }}</p>
        </div>

        <div class="content">
            <div class="highlight-box">
                <strong>{{ $isArabic ? '⚠️ تنويه هام:' : '⚠️ Important Notice:' }}</strong><br>
                {{ $isArabic
                    ? 'باستخدام خدمة الدفع الإلكتروني، فإنك تقر بأنك قد قرأت وفهمت ووافقت على جميع الشروط والأحكام المذكورة أدناه.'
                    : 'By using the electronic payment service, you acknowledge that you have read, understood, and agreed to all the terms and conditions mentioned below.'
                }}
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '1. قبول الشروط' : '1. Acceptance of Terms' }}</div>
                <div class="section-content">
                    <ul>
                        <li>{{ $isArabic ? 'بتقديم طلب الدفع، فإنك توافق على هذه الشروط والأحكام' : 'By submitting a payment request, you agree to these terms and conditions' }}</li>
                        <li>{{ $isArabic ? 'يجب أن تكون بالغاً ولديك الأهلية القانونية للدخول في عقود ملزمة' : 'You must be an adult and have legal capacity to enter into binding contracts' }}</li>
                        <li>{{ $isArabic ? 'يجب أن تكون مالك البطاقة أو مفوض رسمياً باستخدامها' : 'You must be the cardholder or officially authorized to use it' }}</li>
                        <li>{{ $isArabic ? 'جميع البيانات المدخلة يجب أن تكون صحيحة ودقيقة' : 'All entered data must be accurate and correct' }}</li>
                    </ul>
                </div>
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '2. طرق الدفع المقبولة' : '2. Accepted Payment Methods' }}</div>
                <div class="section-content">
                    {{ $isArabic ? 'نقبل الدفع من خلال البطاقات التالية:' : 'We accept payment through the following cards:' }}
                    <ul>
                        <li><strong>{{ $isArabic ? 'مدى:' : 'Mada:' }}</strong> {{ $isArabic ? 'بطاقات الخصم المباشر السعودية' : 'Saudi direct debit cards' }}</li>
                        <li><strong>{{ $isArabic ? 'فيزا:' : 'Visa:' }}</strong> {{ $isArabic ? 'بطاقات الائتمان والخصم الدولية' : 'International credit and debit cards' }}</li>
                        <li><strong>{{ $isArabic ? 'ماستركارد:' : 'Mastercard:' }}</strong> {{ $isArabic ? 'بطاقات الائتمان والخصم' : 'Credit and debit cards' }}</li>
                        <li><strong>{{ $isArabic ? 'أمريكان إكسبريس:' : 'American Express:' }}</strong> {{ $isArabic ? 'بطاقات الائتمان المميزة' : 'Premium credit cards' }}</li>
                    </ul>
                </div>
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '3. أمن المعلومات والتشفير' : '3. Information Security & Encryption' }}</div>
                <div class="section-content">
                    <div class="success-box">
                        <strong>{{ $isArabic ? '🔒 الأمان أولوية قصوى:' : '🔒 Security is Top Priority:' }}</strong>
                        <ul style="margin-top: 10px;">
                            <li>{{ $isArabic ? 'جميع المعاملات محمية بتشفير SSL 256-bit' : 'All transactions are protected with 256-bit SSL encryption' }}</li>
                            <li>{{ $isArabic ? 'نحن ملتزمون بمعايير PCI DSS لأمان بيانات البطاقات' : 'We comply with PCI DSS standards for card data security' }}</li>
                            <li>{{ $isArabic ? 'لا نحتفظ بأرقام CVV في قواعد بياناتنا' : 'We do not store CVV numbers in our databases' }}</li>
                            <li>{{ $isArabic ? 'جميع البيانات الحساسة يتم ترميزها (Tokenization)' : 'All sensitive data is tokenized' }}</li>
                            <li>{{ $isArabic ? 'نستخدم نظام 3D Secure للتحقق الإضافي' : 'We use 3D Secure system for additional verification' }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '4. عملية الدفع' : '4. Payment Process' }}</div>
                <div class="section-content">
                    <ul>
                        <li><strong>{{ $isArabic ? 'الخطوة 1:' : 'Step 1:' }}</strong> {{ $isArabic ? 'إدخال بيانات البطاقة في النموذج الآمن' : 'Enter card details in the secure form' }}</li>
                        <li><strong>{{ $isArabic ? 'الخطوة 2:' : 'Step 2:' }}</strong> {{ $isArabic ? 'التحقق من صحة البطاقة تلقائياً (Luhn Algorithm)' : 'Automatic card validation (Luhn Algorithm)' }}</li>
                        <li><strong>{{ $isArabic ? 'الخطوة 3:' : 'Step 3:' }}</strong> {{ $isArabic ? 'إرسال البيانات المشفرة إلى بوابة الدفع' : 'Send encrypted data to payment gateway' }}</li>
                        <li><strong>{{ $isArabic ? 'الخطوة 4:' : 'Step 4:' }}</strong> {{ $isArabic ? 'التحقق من الأموال المتاحة مع البنك' : 'Verify available funds with the bank' }}</li>
                        <li><strong>{{ $isArabic ? 'الخطوة 5:' : 'Step 5:' }}</strong> {{ $isArabic ? 'إرسال رمز OTP للتحقق (إن وجد)' : 'Send OTP code for verification (if applicable)' }}</li>
                        <li><strong>{{ $isArabic ? 'الخطوة 6:' : 'Step 6:' }}</strong> {{ $isArabic ? 'تأكيد الدفع وإصدار الوثيقة' : 'Confirm payment and issue policy' }}</li>
                    </ul>
                </div>
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '5. رسوم المعاملات' : '5. Transaction Fees' }}</div>
                <div class="section-content">
                    <ul>
                        <li>{{ $isArabic ? 'نحن لا نفرض رسوم إضافية على المعاملات' : 'We do not charge additional fees on transactions' }}</li>
                        <li>{{ $isArabic ? 'قد يفرض البنك المُصدر للبطاقة رسوم تحويل عملة (للبطاقات الدولية)' : 'The card issuing bank may charge currency conversion fees (for international cards)' }}</li>
                        <li>{{ $isArabic ? 'السعر المعروض يشمل ضريبة القيمة المضافة (15%)' : 'The displayed price includes VAT (15%)' }}</li>
                        <li>{{ $isArabic ? 'المبلغ المخصوم هو نفسه المبلغ المعروض في صفحة الملخص' : 'The deducted amount is the same as displayed on the summary page' }}</li>
                    </ul>
                </div>
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '6. سياسة الاسترجاع والإلغاء' : '6. Refund & Cancellation Policy' }}</div>
                <div class="section-content">
                    <div class="warning-box">
                        <strong>{{ $isArabic ? '⚠️ يرجى القراءة بعناية:' : '⚠️ Please Read Carefully:' }}</strong>
                        <ul style="margin-top: 10px;">
                            <li><strong>{{ $isArabic ? 'فترة التراجع:' : 'Cooling-off Period:' }}</strong> {{ $isArabic ? '3 أيام من تاريخ الشراء' : '3 days from purchase date' }}</li>
                            <li><strong>{{ $isArabic ? 'شرط الاسترجاع:' : 'Refund Condition:' }}</strong> {{ $isArabic ? 'عدم استخدام الوثيقة أو تقديم مطالبات' : 'Policy not used or claims submitted' }}</li>
                            <li><strong>{{ $isArabic ? 'مدة الاسترجاع:' : 'Refund Duration:' }}</strong> {{ $isArabic ? '7-14 يوم عمل إلى نفس البطاقة' : '7-14 business days to the same card' }}</li>
                            <li><strong>{{ $isArabic ? 'رسوم الإلغاء:' : 'Cancellation Fees:' }}</strong> {{ $isArabic ? 'لا توجد رسوم خلال فترة التراجع' : 'No fees during cooling-off period' }}</li>
                            <li><strong>{{ $isArabic ? 'الاسترجاع الجزئي:' : 'Partial Refund:' }}</strong> {{ $isArabic ? 'غير متاح - استرجاع كامل فقط' : 'Not available - full refund only' }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '7. حالات رفض الدفع' : '7. Payment Rejection Cases' }}</div>
                <div class="section-content">
                    {{ $isArabic ? 'قد يتم رفض عملية الدفع في الحالات التالية:' : 'Payment may be rejected in the following cases:' }}
                    <ul>
                        <li><strong>{{ $isArabic ? 'رصيد غير كافٍ:' : 'Insufficient Balance:' }}</strong> {{ $isArabic ? 'عدم توفر المبلغ المطلوب' : 'Required amount not available' }}</li>
                        <li><strong>{{ $isArabic ? 'بيانات خاطئة:' : 'Incorrect Data:' }}</strong> {{ $isArabic ? 'إدخال رقم بطاقة أو CVV غير صحيح' : 'Incorrect card number or CVV entered' }}</li>
                        <li><strong>{{ $isArabic ? 'بطاقة منتهية:' : 'Expired Card:' }}</strong> {{ $isArabic ? 'تجاوز تاريخ الانتهاء' : 'Expiration date exceeded' }}</li>
                        <li><strong>{{ $isArabic ? 'حد الإنفاق:' : 'Spending Limit:' }}</strong> {{ $isArabic ? 'تجاوز الحد المسموح به يومياً/شهرياً' : 'Daily/monthly limit exceeded' }}</li>
                        <li><strong>{{ $isArabic ? 'بطاقة محظورة:' : 'Blocked Card:' }}</strong> {{ $isArabic ? 'قيود من البنك أو نظام مكافحة الاحتيال' : 'Bank restrictions or fraud prevention system' }}</li>
                        <li><strong>{{ $isArabic ? 'فشل 3D Secure:' : '3D Secure Failure:' }}</strong> {{ $isArabic ? 'عدم إتمام التحقق الإضافي' : 'Additional verification not completed' }}</li>
                        <li><strong>{{ $isArabic ? 'خطأ فني:' : 'Technical Error:' }}</strong> {{ $isArabic ? 'مشكلة مؤقتة في بوابة الدفع' : 'Temporary issue in payment gateway' }}</li>
                    </ul>
                </div>
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '8. المسؤوليات والضمانات' : '8. Responsibilities & Warranties' }}</div>
                <div class="section-content">
                    <strong>{{ $isArabic ? 'التزاماتك:' : 'Your Obligations:' }}</strong>
                    <ul>
                        <li>{{ $isArabic ? 'التأكد من صحة جميع البيانات المدخلة' : 'Ensure accuracy of all entered data' }}</li>
                        <li>{{ $isArabic ? 'عدم مشاركة بيانات البطاقة أو CVV مع أي شخص' : 'Do not share card data or CVV with anyone' }}</li>
                        <li>{{ $isArabic ? 'الإبلاغ الفوري عن أي معاملات غير مصرح بها' : 'Immediately report any unauthorized transactions' }}</li>
                        <li>{{ $isArabic ? 'الاحتفاظ بإيصال الدفع للمراجعة' : 'Keep payment receipt for review' }}</li>
                    </ul>

                    <strong>{{ $isArabic ? 'التزاماتنا:' : 'Our Obligations:' }}</strong>
                    <ul>
                        <li>{{ $isArabic ? 'حماية بياناتك بأعلى معايير الأمان' : 'Protect your data with highest security standards' }}</li>
                        <li>{{ $isArabic ? 'معالجة المدفوعات فوراً وإصدار الوثيقة' : 'Process payments immediately and issue policy' }}</li>
                        <li>{{ $isArabic ? 'تقديم دعم فني على مدار الساعة' : 'Provide 24/7 technical support' }}</li>
                        <li>{{ $isArabic ? 'الشفافية الكاملة في الرسوم والأسعار' : 'Full transparency in fees and prices' }}</li>
                    </ul>
                </div>
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '9. حماية من الاحتيال' : '9. Fraud Protection' }}</div>
                <div class="section-content">
                    <div class="highlight-box">
                        <strong>{{ $isArabic ? '🛡️ نظام مكافحة الاحتيال:' : '🛡️ Anti-Fraud System:' }}</strong>
                        <ul style="margin-top: 10px;">
                            <li>{{ $isArabic ? 'مراقبة تلقائية للمعاملات المشبوهة' : 'Automatic monitoring of suspicious transactions' }}</li>
                            <li>{{ $isArabic ? 'تحليل سلوك المستخدم والأنماط غير الطبيعية' : 'User behavior analysis and abnormal patterns' }}</li>
                            <li>{{ $isArabic ? 'التحقق من مطابقة عنوان IP والموقع الجغرافي' : 'Verify IP address and geographic location matching' }}</li>
                            <li>{{ $isArabic ? 'تنبيهات فورية للمعاملات عالية القيمة' : 'Instant alerts for high-value transactions' }}</li>
                            <li>{{ $isArabic ? 'تجميد فوري للحسابات المشبوهة' : 'Immediate freezing of suspicious accounts' }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '10. الخصوصية وحماية البيانات' : '10. Privacy & Data Protection' }}</div>
                <div class="section-content">
                    <ul>
                        <li>{{ $isArabic ? 'نلتزم بنظام حماية البيانات الشخصية السعودي (PDPL)' : 'We comply with Saudi Personal Data Protection Law (PDPL)' }}</li>
                        <li>{{ $isArabic ? 'لا نشارك بيانات البطاقة مع أطراف ثالثة دون إذن' : 'We do not share card data with third parties without permission' }}</li>
                        <li>{{ $isArabic ? 'يتم حذف بيانات CVV فوراً بعد المعاملة' : 'CVV data is deleted immediately after transaction' }}</li>
                        <li>{{ $isArabic ? 'يمكنك طلب حذف بياناتك عبر نموذج الخصوصية' : 'You can request data deletion via privacy form' }}</li>
                        <li>{{ $isArabic ? 'يمكنك مراجعة' : 'You can review' }} <a href="{{ route('privacy-policy') }}" style="color: #146394; font-weight: 600;">{{ $isArabic ? 'سياسة الخصوصية الكاملة' : 'full privacy policy' }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '11. التواصل والدعم' : '11. Contact & Support' }}</div>
                <div class="section-content">
                    {{ $isArabic ? 'في حال واجهت أي مشكلة في الدفع:' : 'If you encounter any payment issues:' }}
                    <ul>
                        <li><strong>{{ $isArabic ? 'الهاتف:' : 'Phone:' }}</strong> +966 11 123 4567 ({{ $isArabic ? 'على مدار الساعة' : '24/7' }})</li>
                        <li><strong>{{ $isArabic ? 'البريد:' : 'Email:' }}</strong> payments@bcare.sa</li>
                        <li><strong>{{ $isArabic ? 'واتساب:' : 'WhatsApp:' }}</strong> +966 50 XXX XXXX</li>
                        <li><strong>{{ $isArabic ? 'الدعم المباشر:' : 'Live Support:' }}</strong> {{ $isArabic ? 'متوفر في بوابة العملاء' : 'Available in customer portal' }}</li>
                        <li><strong>{{ $isArabic ? 'وقت الاستجابة:' : 'Response Time:' }}</strong> {{ $isArabic ? 'خلال 24 ساعة' : 'Within 24 hours' }}</li>
                    </ul>
                </div>
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '12. تعديل الشروط' : '12. Terms Modification' }}</div>
                <div class="section-content">
                    <ul>
                        <li>{{ $isArabic ? 'نحتفظ بالحق في تعديل هذه الشروط في أي وقت' : 'We reserve the right to modify these terms at any time' }}</li>
                        <li>{{ $isArabic ? 'سيتم إشعارك بأي تغييرات جوهرية عبر البريد الإلكتروني' : 'You will be notified of any material changes via email' }}</li>
                        <li>{{ $isArabic ? 'استمرار استخدام الخدمة يعني قبولك للشروط المحدثة' : 'Continued use of service means acceptance of updated terms' }}</li>
                        <li>{{ $isArabic ? 'تاريخ آخر تحديث مذكور في أعلى الصفحة' : 'Last update date is mentioned at the top of the page' }}</li>
                    </ul>
                </div>
            </div>

            <div class="section">
                <div class="section-title">{{ $isArabic ? '13. القانون الحاكم' : '13. Governing Law' }}</div>
                <div class="section-content">
                    <ul>
                        <li>{{ $isArabic ? 'تخضع هذه الشروط لأنظمة المملكة العربية السعودية' : 'These terms are subject to the laws of Saudi Arabia' }}</li>
                        <li>{{ $isArabic ? 'أي نزاع يُحال إلى الجهات القضائية المختصة في الرياض' : 'Any dispute shall be referred to the competent judicial authorities in Riyadh' }}</li>
                        <li>{{ $isArabic ? 'نلتزم بتعليمات البنك المركزي السعودي (SAMA)' : 'We comply with Saudi Central Bank (SAMA) instructions' }}</li>
                    </ul>
                </div>
            </div>

            <div class="success-box">
                <strong>{{ $isArabic ? '✅ تأكيدك:' : '✅ Your Confirmation:' }}</strong><br>
                {{ $isArabic
                    ? 'بالنقر على "إتمام الدفع"، فإنك تؤكد أنك قد قرأت وفهمت ووافقت على جميع الشروط والأحكام المذكورة أعلاه، وأن جميع المعلومات المقدمة صحيحة ودقيقة.'
                    : 'By clicking "Complete Payment", you confirm that you have read, understood, and agreed to all the terms and conditions mentioned above, and that all information provided is accurate and correct.'
                }}
            </div>
        </div>

        <div class="footer">
            <p><strong>{{ $isArabic ? 'بي كير للتأمين' : 'BCare Insurance' }}</strong></p>
            <p>{{ $isArabic ? 'ترخيص SAMA رقم:' : 'SAMA License No:' }} 2025/SA/INS/001</p>
            <p>{{ $isArabic ? 'الرياض - حي الملقا - طريق الملك فهد' : 'Riyadh - Al Malqa - King Fahd Road' }}</p>
            <p style="margin-top: 15px;">© 2025 {{ $isArabic ? 'جميع الحقوق محفوظة' : 'All Rights Reserved' }}</p>

            <div style="margin-top: 20px;">
                <button class="print-btn" onclick="window.print()">{{ $isArabic ? '🖨️ طباعة الشروط' : '🖨️ Print Terms' }}</button>
                <a href="{{ route('paymentForm') }}" class="back-btn">{{ $isArabic ? '← العودة للدفع' : '← Back to Payment' }}</a>
            </div>
        </div>
    </div>
</body>
</html>
