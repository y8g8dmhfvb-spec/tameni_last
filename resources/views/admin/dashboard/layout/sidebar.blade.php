<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark"
    style="background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);">
    <div class="container-fluid">
        {{-- Brand --}}
        <h1 class="navbar-brand navbar-brand-autodark">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none">
                <span class="d-flex align-items-center justify-content-center rounded-circle"
                    style="width: 36px; height: 36px; background: linear-gradient(135deg, #3b82f6, #1d4ed8); font-size: 1rem; font-weight: 800;">
                    T
                </span>
                <span style="font-weight: 700; font-size: 1.1rem;">{{ config('app.name', 'Tameen') }}</span>
            </a>
        </h1>

        {{-- Mobile toggler --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
            aria-controls="sidebar-menu" aria-expanded="false" aria-label="القائمة">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">

                @can('access-dashboard')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') || request()->routeIs('dashboard.alias') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}" style="border-radius: 8px; margin: 2px 8px;">
                            <span class="nav-link-icon">
                                <i class="fas fa-chart-line"></i>
                            </span>
                            <span class="nav-link-title">لوحة التحكم</span>
                        </a>
                    </li>
                @endcan

                {{-- All navigation items removed per request --}}

            </ul>
        </div>
    </div>
</aside>
