@extends('admin.layouts.app')

@section('title', 'طلبات التأمين - سجل البطاقات')

@section('content')
{{-- Page Header --}}
<div class="page-breadcrumb bg-white p-3 rounded shadow-sm mb-3">
    <div class="row align-items-center">
        <div class="col-md-12 text-center">
            <div class="alert alert-info mb-0">
                <h4 class="mb-2">
                    <i class="bi bi-info-circle"></i> تم نقل صفحة طلبات التأمين
                </h4>
                <p class="mb-3">
                    تم دمج جميع طلبات التأمين في لوحة التحكم الرئيسية (Home Dashboard)
                </p>
                <a href="{{ route('super_admin.dashboard') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-house-door"></i> انتقل إلى الصفحة الرئيسية
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto redirect after 3 seconds
    setTimeout(() => {
        window.location.href = "{{ route('super_admin.dashboard') }}";
    }, 3000);
</script>
@endsection
