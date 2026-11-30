<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم') — {{ config('app.name', 'Tameen') }}</title>

    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    @livewireStyles
    @stack('styles')
    @yield('custom-style')
</head>

<body class="d-flex flex-column" style="font-family: 'Cairo', system-ui, sans-serif;">
    <div class="page">

        <div class="page-wrapper">
            @include('admin.dashboard.layout.header')

            <div class="page-body">
                <div class="container-fluid px-4">
                    {{-- Flash messages --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible" role="alert">
                            {{ session('success') }}
                            <a class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></a>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible" role="alert">
                            {{ session('error') }}
                            <a class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></a>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>

            @include('admin.dashboard.layout.footer')
        </div>
    </div>

    @include('sweetalert::alert')
    @livewireScripts
    @stack('scripts')
    @yield('custom-script')
</body>

</html>
