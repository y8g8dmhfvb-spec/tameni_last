@extends('admin.dashboard.layout.master')

@section('custom-style')
    <style>
        .client-stat-card {
            padding: 15px;
            background: white;
            text-align: center;
            font-weight: bold;
            border: 2px solid #36c6d3;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 1px 0 12px -4px #2b3643e3;
            height: 100%;
        }

        .client-stat-card .card-body {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .client-stat-card h4.card-title {
            font-size: 25px;
            font-weight: bold;
            margin: 0;
        }

        .client-stat-card p.card-text {
            font-size: 21px;
            font-weight: bold;
            margin: 0 10px 0 0;
            padding: 2px 15px;
            background: #36c6d3;
            color: #fff;
        }
    </style>
@endsection

@section('content')
    <h3 class="page-title">العملاء</h3>

    <div class="row">
        <div class="col-6 col-md-3">
            <div class="card border-info client-stat-card">
                <div class="card-body">
                    <h4 class="card-title">نشط</h4>
                    <p class="card-text">{{ $active }}</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-info client-stat-card">
                <div class="card-body">
                    <h4 class="card-title">كل الزيارات</h4>
                    <p class="card-text">{{ $all_visits }}</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <form action="{{ route('visitsDelete') }}" method="POST"
                onsubmit="return confirm('هل أنت متأكد من حذف جميع الزيارات؟')">
                @csrf
                <button type="submit" class="btn btn-danger">حذف الزيارات</button>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <livewire:live-clients-table />
        </div>
    </div>
@endsection
