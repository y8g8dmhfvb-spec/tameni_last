@extends('frontend.layout.master')

@section('style')
    <style>
        .search-section {
            min-height: calc(100vh - 200px);
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f0f7ff 0%, #f8fafc 50%, #eef6ff 100%);
            padding: 40px 16px;
        }

        .search-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(20, 99, 148, 0.08);
            padding: 40px 24px;
            max-width: 460px;
            width: 100%;
            text-align: center;
            animation: cardFadeIn 0.4s ease;
        }

        @keyframes cardFadeIn {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .search-icon-wrapper {
            width: 130px;
            height: 130px;
            margin: 0 auto 24px;
            position: relative;
        }

        .search-icon-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .search-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
            line-height: 1.6;
        }

        .search-subtitle {
            font-size: 0.88rem;
            color: #64748b;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .insurance-type-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
            margin-bottom: 18px;
        }

        .search-progress {
            background: #e2e8f0;
            border-radius: 12px;
            height: 8px;
            width: 100%;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .search-progress-bar {
            background: linear-gradient(90deg, #146394, #0088eb);
            height: 100%;
            width: 0%;
            border-radius: 12px;
            transition: width 0.1s linear;
        }

        .search-timer {
            font-size: 0.85rem;
            color: #94a3b8;
            margin-bottom: 24px;
            font-weight: 500;
        }

        .search-providers {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
        }

        .search-provider-logo {
            width: 56px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 4px;
            opacity: 0.35;
            transform: scale(0.95);
            transition: all 0.3s ease;
        }

        .search-provider-logo.active {
            opacity: 1;
            transform: scale(1.05);
            border-color: #0088eb;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 136, 235, 0.15);
        }

        .search-provider-logo img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
    </style>
@endsection

@section('content')
    <section class="search-section">
        <div class="search-card">
            {{-- Loader --}}
            <div class="search-icon-wrapper">
                <img src="{{ asset('images/images/loader.svg') }}" alt="جاري البحث">
            </div>

            {{-- Insurance type badge --}}
            <div class="insurance-type-badge">
                <i class="fa-solid fa-shield-halved"></i>
                {{ $client->insurance_type == 2 ? 'تأمين شامل' : 'تأمين ضد الغير' }}
            </div>

            <h2 class="search-title">جاري البحث عن أفضل العروض</h2>
            <p class="search-subtitle">نقوم الآن بمقارنة الأسعار من شركات التأمين المعتمدة للحصول على أفضل عرض مناسب لك</p>

            {{-- Progress bar --}}
            <div class="search-progress">
                <div class="search-progress-bar" id="searchProgressBar"></div>
            </div>
            <div class="search-timer" id="searchTimer">جاري البحث...</div>

            {{-- Provider logos (animated one by one) --}}
            @if (isset($services) && $services->count() > 0)
                <div class="search-providers" id="providerLogos">
                    @foreach ($services->take(8) as $service)
                        <div class="search-provider-logo" data-name="{{ $service->name }}">
                            <img src="{{ asset($service::PATH . $service->image) }}" alt="{{ $service->name }}">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

@section('custom-script')
    <script>
        (function() {
            var progressBar = document.getElementById('searchProgressBar');
            var timerEl = document.getElementById('searchTimer');
            var logos = document.querySelectorAll('.search-provider-logo');
            var redirectUrl = '{{ $redirectUrl }}';
            var duration = 5000;
            var startTime = Date.now();
            var currentLogo = 0;

            function activateNextLogo() {
                logos.forEach(function(l) {
                    l.classList.remove('active');
                });
                if (logos[currentLogo]) {
                    logos[currentLogo].classList.add('active');
                }
                currentLogo = (currentLogo + 1) % logos.length;
            }

            if (logos.length > 0) {
                activateNextLogo();
            }

            var logoInterval = setInterval(activateNextLogo, 600);

            var progressInterval = setInterval(function() {
                var elapsed = Date.now() - startTime;
                var pct = Math.min((elapsed / duration) * 100, 100);
                progressBar.style.width = pct + '%';

                var remaining = Math.max(0, Math.ceil((duration - elapsed) / 1000));
                if (remaining > 0) {
                    timerEl.textContent = 'جاري البحث... ' + remaining + ' ثواني';
                } else {
                    timerEl.textContent = 'تم العثور على العروض!';
                }

                if (elapsed >= duration) {
                    clearInterval(progressInterval);
                    clearInterval(logoInterval);

                    logos.forEach(function(l) {
                        l.classList.add('active');
                    });

                    setTimeout(function() {
                        window.location.href = redirectUrl;
                    }, 400);
                }
            }, 50);
        })();
    </script>
@endsection
