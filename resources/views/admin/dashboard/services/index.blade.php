@extends('admin.dashboard.layout.master')

@section('content')

<!-- BEGIN PAGE TITLE-->
<h3 class="page-title"> خدماتنا</h3>
<!-- END PAGE TITLE-->
<!-- END PAGE HEADER-->
 <!-- BEGIN DASHBOARD STATS 1-->
 <div class="row">
    <div class="col-md-12">
    
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <span class=""><a href="{{ route('services.create') }}">
                    اضافة خدمه جديده</a></span>
            </div>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th> # </th>
                            <th> اسم الخدمه </th>
                            <th>  سعر الخدمه تامين ضد الغير </th>
                            <th> سعر الخدمه تامين شامل</th>
                            <th> المميزات</th>
                            <th> حدث </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($services  as $service )
                        <tr>
                            <td> {{ $loop->iteration }} </td>
                            <td> {{ $service->name }}</td>
                            <td> {{ $service->price_against_other }} </td>
                            <td> {{ $service->price_general }} </td>

                            <td>
                                <img src="{{ asset($service::PATH.$service->image) }}" alt="logo" style="width: 8rem;height:8rem;">
                            </td> 
                            <td>
                               <ul>
                                 @foreach ($service->features as $feature )
                                     <li>{{ $feature->name }}</li>

                                 @endforeach
                            </ul>

                            </td>
                            <td >
                               <form method="post" action="{{route('services.destroy' , $service->id) }}" style="display: inline-block">
                                @csrf
                                @method('delete')
                            <button type="submit" class="btn btn-outline btn-circle dark btn-sm black"> حذف </button>
                            </form>
                            <form method="get" action="{{route('services.edit' , $service->id) }}" style="display: inline-block">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-circle btn-sm purple"> تعديل</button>
                            </form>
                            </td>
                        </tr>

                        @endforeach


                    </tbody>
                </table>

            </div>
{{ $services->links() }}
        </div>
    </div>
    
</div>

 </div>

@endsection
