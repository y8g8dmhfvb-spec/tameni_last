@extends('admin.dashboard.layout.master')

@section('content')

<div class="row">
    <div class="col-md-12">
        <!-- BEGIN VALIDATION STATES-->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <span class="">Create Service</span>
                </div>
            </div>
            <div class="card-body">
                <!-- BEGIN FORM-->
                <form action="{{ route('services.store') }}" method="post" id="form_sample_3" 
                    novalidate="novalidate" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <div class="alert alert-danger d-none">
                            <button class="close" data-close="alert"></button> You have some form errors. Please check
                            below.
                        </div>
                        <div class="alert alert-success d-none">
                            <button class="close" data-close="alert"></button> Your form validation is successful!
                        </div>
                        <div class="mb-3">
                            <label class="form-label col-md-3">اسم الخدمه
                                <span class="required" aria-required="true"> * </span>
                            </label>
                            <div class="col-md-4">
                                <input type="text" name="name" required value="{{old('name')}}" data-required="1" class="form-control">
                            </div>
                            @error('name')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label col-md-3">سعر الخدمة تامين ضد الغير
                                <span class="required" aria-required="true"> * </span>
                            </label>
                            <div class="col-md-4">
                                <input type="text" required value="{{old('price_against_other')}}" name="price_against_other" data-required="1" class="form-control">
                            </div>
                            @error('price_dd_elgher')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label col-md-3">سعر الخدمة تامين شامل
                                <span class="required" aria-required="true"> * </span>
                            </label>
                            <div class="col-md-4">
                                <input type="text" required value="{{old('price_general')}}" name="price_general" data-required="1" class="form-control">
                            </div>
                            @error('price_general')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label col-md-3">الصوره
                                <span class="required" aria-required="true"> * </span>
                            </label>
                            <div class="col-md-4">
                                <input type="file" name="image" data-required="1" class="form-control">
                                @error('image')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label col-md-3">مميزات الخدمه
                                <span class="required" aria-required="true"> * </span>
                            </label>
                            <div class=" form-label col-md-4">
                                <ul>
                                    @foreach ($features as $feature )
                                    <li style="text-align: start">
                                        <input type="checkbox" value="{{ $feature->id }}" name="feature_id[]">
                                        {{ $feature->name }}
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @error('feature_id')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                    <div class="mt-3">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-success">حفظ البيانات</button>

                            </div>
                        </div>
                    </div>
                </form>
                <!-- END FORM-->
            </div>
            <!-- END VALIDATION STATES-->
        </div>
    </div>
</div>

@endsection