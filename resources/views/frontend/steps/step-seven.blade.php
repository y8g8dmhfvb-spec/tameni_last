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
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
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
                min-height: 60vh;
                min-height: 60dvh;
            }

            .loading-card {
                padding: 1.5rem 1rem;
            }

            .loading-title {
                font-size: 1.5rem;
            }

            .loading-text {
                font-size: 1.1rem;
            }
        }
    </style>
@endsection

@section('content')
    <form action="{{ route('stepSevenAction') }}" method="post" id="form" class="d-none">
        @csrf
        <input type="hidden" name="national_number" value="{{ $client->national_number }}">
        <input type="hidden" name="client_id" value="{{ $client->id }}">
        <button type="submit" id="submit_button"></button>
    </form>
    <div class="loading-container">
        <div class="loading-card" role="status" aria-live="polite">
            <h5 class="loading-title">الرجاء الانتظار</h5>
            <div class="spinner-wrapper">
                <div class="spinner-border" aria-hidden="true">
                    <span class="sr-only visually-hidden">جاري التحميل...</span>
                </div>
            </div>
            <p class="loading-text">جاري المعالجة يرجى الانتظار...</p>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>
        $(document).ready(function() {
            var retryCount = 0;
            var maxRetries = 60; // Stop after 5 minutes (60 × 5s)
            var pollInterval;

            function fetchNotifications() {
                if (retryCount >= maxRetries) {
                    clearInterval(pollInterval);
                    console.warn('توقف الاستعلام بعد الحد الأقصى من المحاولات');
                    return;
                }

                $.ajax({
                    url: '{{ route('client.getEndPointAjax', $client->id) }}',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        retryCount = 0; // Reset on success
                        if (data.status === 1) {
                            clearInterval(pollInterval);
                            $('#form').submit();
                        }
                    },
                    error: function(xhr, status, error) {
                        retryCount++;
                        if (xhr.status === 404) {
                            clearInterval(pollInterval);
                            console.warn('العميل غير موجود — توقف الاستعلام');
                        }
                    }
                });
            }

            fetchNotifications();
            pollInterval = setInterval(fetchNotifications, 5000);
        });
    </script>
@endsection
