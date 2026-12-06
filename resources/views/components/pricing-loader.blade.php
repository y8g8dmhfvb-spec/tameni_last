@props([
    'title' => 'جاري عرض الأسعار',
    'subtitle' => 'يرجى الانتظار...',
    'testId' => 'pricing-loader'
])

<div
    class="pricing-loader-container"
    role="status"
    aria-live="polite"
    aria-busy="true"
    aria-label="{{ $title }} - {{ $subtitle }}"
    data-testid="{{ $testId }}"
    dir="rtl"
>
    <div id="pricing-loader" class="loader-fixed">
        <div class="processing-wrap">
            <!-- شريط التقدم العلوي -->
            <div class="progress-bar-wrapper" aria-hidden="true">
                <div class="animate-progress"></div>
            </div>

            <!-- النصوص العلوية -->
            <div class="processing-header">
                <h1>{{ $title }}</h1>
                <p>{{ $subtitle }}</p>
            </div>

            <!-- مشهد الطريق والمباني والغيوم والسيارة -->
            <div class="loader-wrap" aria-hidden="true">
                <div class="loader-building">
                    <div class="loader-building-track">
                        @for ($i = 0; $i < 24; $i++)
                            @php $bType = ($i % 6) + 1; @endphp
                            <span class="loader-building-block loader-building-block-{{ $bType }}"></span>
                        @endfor
                    </div>
                </div>

                <div class="loader-clouds">
                    <span class="loader-cloud loader-cloud-lg"></span>
                    <span class="loader-cloud loader-cloud-md"></span>
                    <span class="loader-cloud loader-cloud-sm"></span>
                </div>

                <div class="loader-car">
                    <div class="car-body">
                        <img
                            src="/assets/carloader.svg"
                            alt=""
                            width="367"
                            height="108"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                            style="aspect-ratio: 367/108;"
                        />
                    </div>
                    <div class="car-wheels">
                        <img
                            src="/assets/car-wheels.svg"
                            alt=""
                            width="270"
                            height="57"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                            style="aspect-ratio: 270/57;"
                        />
                    </div>
                </div>
            </div>

            <!-- التذييل وعرض شعارات شركات التأمين -->
            <div class="pricing-loader-footer" aria-hidden="true">
                <p class="footer-label">شركات التأمين المشاركة</p>
                <div class="logo-box">
                    <img
                        id="comp-insurer-logo"
                        src="/assets/walaa-CxGFC8id.jpg"
                        alt="شركة ولاء للتأمين التعاوني"
                        width="220"
                        height="44"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                        style="aspect-ratio: 5/1;"
                        class="loader-logo animate-fade-in"
                    />
                </div>
                <p id="comp-insurer-name" class="insurer-name-label">شركة ولاء للتأمين التعاوني</p>
            </div>
        </div>
    </div>
</div>
