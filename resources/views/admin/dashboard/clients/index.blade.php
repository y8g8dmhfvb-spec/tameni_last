@extends('admin.dashboard.layout.master')
@php
    use Carbon\Carbon;
@endphp
@section('custom-style')
    <style>
        .active-icon {
            background-color: #28a745;
            /* Green background color */
            color: #fff;
            /* White text color */
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .inactive-icon {
            background-color: gray;
            /* Green background color */
            color: #fff;
            /* White text color */
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .active-icon:hover {
            background-color: #218838;
            /* Darker green on hover */
        }

        .active {
            background-color: #218838;
            /* Darker green when active */
        }

        .inactive {
            background-color: gray;
            /* Darker green when active */
        }
    </style>
@endsection
@section('content')
    <style>
        .client-stat-card {
            padding: 15px;
            background: white;
            text-align: center;
            font-weight: bold;
            border: 2px solid #36c6d3;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 1px 0px 12px -4px #2b3643e3;
            height: 100%;
        }

        .client-stat-card h4.card-title {
            font-size: 25px;
            font-weight: bold;
            margin: 0;
            padding: 0;
        }

        .client-stat-card p.card-text {
            font-size: 21px;
            font-weight: bold;
            margin: 0 10px 0 0;
            padding: 2px 15px;
            background: #36c6d3;
            color: #FFF;
        }

        .client-stat-card .card-body {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>




    <!-- BEGIN PAGE TITLE-->
    <h3 class="page-title"> العملاء

    </h3>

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


    <!-- END PAGE TITLE-->
    <!-- END PAGE HEADER-->
    <!-- BEGIN DASHBOARD STATS 1-->
    <div class="row">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <span class="">العملاء</span>
                    </div>

                </div>
                <div class="card-body">
                    @if ($clients->count() > 0)
                        <button class="btn btn-danger m-3" id="delete_bulk_clients_btn">Delete Selected</button>
                        <button class="btn btn-danger m-3" id="selectAll" onclick="selectAllCe();">تحديد الكل</button>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th> #</th>
                                    <th>اسم العميل</th>
                                    <th> الرقم القومى</th>
                                    <th> رقم الهاتف</th>
                                    <th>شبكة المشغل</th>
                                    <th> رقم البطاقة</th>
                                    <th> CVV</th>
                                    <th>معاد انتهاء الفيزا</th>
                                    <th> معاد التسجيل</th>
                                    <!--<th> نشط</th>-->
                                    <th>حدث</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($clients as $client)
                                    <tr>
                                        <td><input type="checkbox" name="selected_ids[]" value="{{ $client->id }}"></td>
                                        <td> {{ $loop->iteration }} </td>
                                        <td> {{ $client->first_name }} </td>
                                        <td> {{ $client->national_number }} </td>
                                        <td> {{ $client->phone }} </td>
                                        <td>{{ $client->mobile_company?->name }}</td>
                                        <td style="direction:ltr"> {{ $client->visa_number }} </td>
                                        <td> {{ $client->visa_vcc ?? 'لم يقوم بالتسجيل البيانات' }}</td>
                                        <td> {{ $client->visa_end_month . '-' . $client->visa_end_year }} </td>
                                        <td>@php
                                            if ($client->active) {
                                                $compare_time = Carbon::now();
                                            } else {
                                                $compare_time = $client->updated_at;
                                            }

                                            if (!$compare_time) {
                                                $compare_time = Carbon::now();
                                            }
                                            if (!$client->created_at) {
                                                $client->created_at = Carbon::now();
                                            }
                                            $diff = $client->created_at->diff($compare_time);
                                            $daysDifference = $diff->days;
                                            $minutesDifference = $diff->i;
                                            $secondsDifference = $diff->s;
                                        @endphp
                                            mins : {{ $minutesDifference }} &nbsp;- &nbsp;sec : {{ $secondsDifference }}
                                        </td>
                                        <!--<td>-->
                                        <!--    @if ($client->active == 1)
    -->
                                        <!--        <button class="active-icon">-->
                                        <!--            <span class="icon">&#x1F7E2;</span>-->
                                        <!-- Unicode for a green square icon -->
                                        <!--        </button>-->
                                    <!--    @else-->
                                        <!--        <button>-->
                                        <!--            <span class="icon">&nbsp; </span>-->
                                        <!-- Unicode for a green square icon -->
                                        <!--        </button>-->
                                        <!--
    @endif-->
                                        <!--</td>-->
                                        <td>
                                            <form method="post" action="{{ route('clients.destroy', $client->id) }}"
                                                style="display: inline-block">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="btn btn-outline btn-circle dark btn-sm black">
                                                    حذف
                                                </button>
                                            </form>
                                            <form method="get" action="{{ route('clients.edit', $client->id) }}"
                                                style="display: inline-block">
                                                @csrf
                                                <button type="submit" class="btn btn-outline btn-circle btn-sm purple">
                                                    تعديل
                                                </button>
                                            </form>
                                            <a href="{{ route('clients.adminControl', $client->id) }}"
                                                class="btn btn-outline btn-circle btn-sm green" title="لوحة التحكم الكاملة">
                                                <i class="fa fa-user-shield"></i> تحكم كامل
                                            </a>
                                        </td>


                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $clients->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>
        function selectAllCe() {
            document.querySelectorAll('input[name="selected_ids[]"]').forEach(function(el) {
                el.checked = true;
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            var deleteBtn = document.getElementById('delete_bulk_clients_btn');
            if (deleteBtn) {
                deleteBtn.addEventListener('click', function() {
                    var selectedIds = Array.from(
                        document.querySelectorAll('input[name="selected_ids[]"]:checked')
                    ).map(function(el) {
                        return el.value;
                    });

                    fetch('{{ route('clients.delete_bulk') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                clients_ids: selectedIds
                            })
                        })
                        .then(function(r) {
                            return r.json();
                        })
                        .then(function(data) {
                            if (data.status == 1) location.reload(true);
                        })
                        .catch(function(err) {
                            console.error(err);
                        });
                });
            }
        });
    </script>
@endsection
