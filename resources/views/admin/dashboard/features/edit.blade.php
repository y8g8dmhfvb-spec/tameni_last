@extends('admin.dashboard.layout.master')

@section('content')

<!-- BEGIN PAGE TITLE-->
<h3 class="page-title"> الاعدادات
   
</h3>
<!-- END PAGE TITLE-->
<!-- END PAGE HEADER-->
<!-- BEGIN DASHBOARD STATS 1-->
<div class="row">
    <div class="col-md-12">
        <!-- BEGIN VALIDATION STATES-->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <span class="">تعديل الميزه</span>
                </div>
                
            </div>
            <div class="card-body">
                <!-- BEGIN FORM-->
                <form action="{{ route('features.update',$feature->id) }}" method="post" id="form_sample_3" 
                    novalidate="novalidate" >
                    @csrf
                    @method('put')
                    <div>
                        <div class="alert alert-danger d-none">
                            <button class="close" data-close="alert"></button> You have some form errors. Please check
                            below.
                        </div>
                        <div class="alert alert-success d-none">
                            <button class="close" data-close="alert"></button> Your form validation is successful!
                        </div>
                    
            
                        
                       
                        <div class="mb-3">
                            <label class="col-md-1 form-label">الميزه
                                <span class="required" aria-required="true"> * </span>
                            </label>
                            <div class="col-md-4">
                               
                                    <input type="text" name="name" class="form-control" placeholder="اخل الميزه"
                                        value="{{ old('name')? old('name'):$feature->name }}">
                               
                                @error('name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                       
            
                       
                    </div>



                    <div class="mt-3">
                        <div class="row">
                            <div class="offset-md-3 col-md-10">
                                <button type="submit" class="btn btn-success">تعديل الخدمه</button>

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