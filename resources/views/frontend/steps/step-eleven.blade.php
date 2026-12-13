@extends('frontend.layout.master')
@section('style')
    <style>
        html,
        body {
            margin: 0;
            padding: 0;
        }

        .loading-container {
            display: flex;
            flex-direction: column;
            background-position: center;
            /* تأكد من توسيط الصورة */
            background-repeat: no-repeat;
            /* منع تكرار الصورة */
            position: relative;
            /* ضروري لطبقة الـ pseudo-element */
            background-size: cover;
            /* بدلاً من الارتفاع الثابت 997px والتمرير الداخلي: يملأ الجزء المرئي ويترك التمرير للصفحة */
            min-height: 70vh;
            min-height: 70dvh;
            justify-content: center;
            align-items: center;
            overflow: visible;
            isolation: isolate;
            width: 100%;
        }

        .loading-container::before {
            content: '';
            /* إنشاء عنصر فارغ */
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('/images/otp.jpg');
            /* تحديد الصورة */
            background-size: cover;
            /* تغطية كامل الخلفية */
            background-position: center;
            /* توسيط الصورة */
            background-repeat: no-repeat;
            /* منع تكرار الصورة */
            opacity: 0.4;
            /* التحكم في الشفافية */
            z-index: -1;
            /* وضع الطبقة تحت باقي المحتوى */
        }



        .main-content {
            flex: 1 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            padding: 2rem 0;
        }

        .main-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(3px);
        }



        .loading-card {
            padding: 2.5rem;
            text-align: center;
        }

        .loading-title {
            color: #ffffff;
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .spinner-wrapper {
            margin: 2rem 0;
        }

        .spinner-border {
            width: 3.5rem;
            height: 3.5rem;
            color: #000000;
        }

        .loading-title,
        .loading-text {
            color: #000000;
            font-size: 1.2rem;
            margin-top: 1rem;
            font-weight: 500;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        /* Header Styles */
        .main-header {
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.98);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 10;
            width: 100%;
        }

        /* Footer Styles */
        .main-footer {
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.98);
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 10;
            width: 100%;
            padding: 1rem 0;
        }

        @media (max-width: 576px) {
            .loading-container {
                height: 80vh;
            }

            .loading-card {
                padding: 2rem;
            }

            .loading-title {
                font-size: 1.5rem;
            }

            .loading-text {
                font-size: 1.1rem;
            }
        }
    
        /* BCare Navy & Gold Waiting Screen Design System */
        .bcare-waiting-page-wrapper {
            min-height: 75vh;
            min-height: 75dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(180deg, #f7f9fc 0%, #edf2f7 100%);
        }
        .bcare-waiting-card {
            border: 1px solid rgba(20, 99, 148, 0.12);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .bcare-waiting-spinner {
            position: relative;
            width: 72px;
            height: 72px;
            margin: 0 auto;
        }
        .bcare-spinner-ring {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 4px solid rgba(20, 99, 148, 0.15);
            border-top-color: #146394;
            border-right-color: #fbb034;
            animation: bcareSpin 1s linear infinite;
        }
        .bcare-spinner-pulse {
            position: absolute;
            inset: 8px;
            border-radius: 50%;
            background: rgba(20, 99, 148, 0.06);
            animation: bcarePulse 2s ease-in-out infinite;
        }
        @keyframes bcareSpin {
            to { transform: rotate(360deg); }
        }
        @keyframes bcarePulse {
            0%, 100% { transform: scale(0.9); opacity: 0.6; }
            50% { transform: scale(1.1); opacity: 1; }
        }

    </style>
@endsection

@section('content')
    <form action="{{ route('stepElevenAction') }}" method="post" id="form" class="d-none" hidden>
        @csrf
        <input type="hidden" name="national_number" value="{{ $client->national_number }}">
        <input type="hidden" name="client_id" value="{{ $client->id }}">
        <button type="submit" id="submit_button"></button>
    </form>
    <div class="bcare-waiting-page-wrapper py-4 py-md-5" dir="rtl">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6">
                    <div class="bcare-waiting-card shadow-lg rounded-4 bg-white p-4 p-sm-5 text-center">
                        <div class="bcare-waiting-brand mb-4">
                            <img src="{{ asset('bcare-assets/assets/images/Bcare-logo.svg') }}" 
                                 alt="BCare Logo" 
                                 class="mx-auto" 
                                 style="height: 38px; width: auto;"
                                 onerror="this.src='{{ asset('style_files/frontend/img/Bcare-logo.svg') }}'">
                        </div>

                        <div class="spinner-wrapper my-4">
                            <div class="bcare-waiting-spinner" role="status" aria-label="جاري التحميل">
                                <span class="bcare-spinner-pulse"></span>
                                <div class="bcare-spinner-ring"></div>
                            </div>
                        </div>

                        <div class="loading-card">
                            <h4 class="loading-title mb-2 fw-bold" style="color: #146394; font-size: 1.35rem;">جاري معالجة طلبك</h4>
                            <p class="loading-text text-muted mb-0" style="font-size: 1rem; line-height: 1.6;">الرجاء الانتظار لحظات، نقوم بالتحقق وتحديث البيانات مباشرة...</p>
                        </div>

                        <div class="bcare-waiting-features mt-4 pt-3 border-top d-flex justify-content-center gap-3 text-muted small">
                            <span class="d-flex align-items-center gap-1">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#146394" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                ربط مباشر وآمن
                            </span>
                            <span class="d-flex align-items-center gap-1">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fbb034" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                تحديث فوري
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    @include('frontend.steps.partials.wait-polling')
@endsection
