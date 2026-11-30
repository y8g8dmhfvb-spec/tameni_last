@extends('admin.dashboard.layout.master')

@section('title', 'قائمة المخالفات')

@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="page-pretitle">لوحة التحكم</div>
            <h2 class="page-title">الاستعلام عن المخالفات</h2>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">قائمة المخالفات</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>رقم المخالفة</th>
                                <th>رقم المخالف</th>
                                <th>إجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ViolationInfoList as $ViolationInfo)
                                <tr>
                                    <td>{{ $ViolationInfo->id }}</td>
                                    <td>{{ $ViolationInfo->violation_number }}</td>
                                    <td>{{ $ViolationInfo->violator_id }}</td>
                                    <td>
                                        <a href="{{ route('violations-list.edit', $ViolationInfo->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            تعديل
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
