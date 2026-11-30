{{-- Tabler top header — included by master.blade.php (no <html>/<head>/<body> here) --}}
<header class="navbar navbar-expand-md d-print-none"
    style="background: #fff; border-bottom: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
    <div class="container-xl">
        {{-- Mobile toggler --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
            aria-controls="navbar-menu" aria-expanded="false" aria-label="القائمة">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Welcome text (desktop) --}}
        <div class="d-none d-md-flex align-items-center">
            <span class="text-muted" style="font-size: 0.9rem;">
                مرحباً، <strong class="text-dark">{{ auth()->user()->name }}</strong>
            </span>
        </div>

        <div class="navbar-nav flex-row ms-auto">
            {{-- Notifications --}}
            @livewire('live-notifications')

            {{-- User dropdown --}}
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                    aria-label="حساب المستخدم">
                    <span class="avatar avatar-sm rounded-circle"
                        style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; font-weight: 700;">
                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                    </span>
                    <div class="d-none d-xl-block me-2">
                        <div class="fw-bold" style="font-size: 0.85rem;">{{ auth()->user()->name }}</div>
                        <div class="mt-1 small text-muted">{{ auth()->user()->role ?? 'مستخدم' }}</div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow"
                    style="border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                    <a href="{{ route('profile.edit') }}" class="dropdown-item" style="border-radius: 6px;">
                        <i class="fas fa-user-circle me-2 text-primary" style="font-size: 0.85rem;"></i>
                        الملف الشخصي
                    </a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}" id="header-logout-form">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger" style="border-radius: 6px;">
                            <i class="fas fa-sign-out-alt me-2" style="font-size: 0.85rem;"></i>
                            تسجيل الخروج
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
