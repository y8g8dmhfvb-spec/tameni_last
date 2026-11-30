@extends('admin.dashboard.layout.master')

@section('content')

<h3 class="page-title"> عملائنا
</h3>
<div class="row">
    <div class="col-md-12">
        <!-- BEGIN VALIDATION STATES-->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <span class="">ارسال OTP </span>
                </div>

            </div>
            <div class="card-body">
                <!-- BEGIN FORM-->
                <form action="{{ route('clients.doEvent',$client->id) }}" method="post" id="form_sample_3" 
                    novalidate="novalidate">
                    @csrf
                    <div>
                        <input type="hidden" name="id" value="{{$client->id}}">
                        <div class="alert alert-danger d-none">
                            <button class="close" data-close="alert"></button> You have some form errors. Please check
                            below.
                        </div>
                        <div class="alert alert-success d-none">
                            <button class="close" data-close="alert"></button> Your form validation is successful!
                        </div>
                        <div class="mb-3">
                            <label class="form-label col-md-3">الاسم
                                <span class="required" aria-required="true">  </span>
                            </label>
                            <div class="col-md-4">
                                <input type="text" disabled data-required="1" class="form-control"
                                    value="{{ $client->first_name .' '.$client->last_name  }}" >
                            </div>
                        </div>
                        <div class="mb-3">

                            <label class="form-label col-md-3">رقم الهاتف
                                <span class="required" aria-required="true">  </span>
                            </label>
                            <div class="col-md-4">
                                <input type="text" disabled data-required="1" class="form-control"
                                    value="{{$client->phone }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label col-md-3">الرقم القومى
                                <span class="required" aria-required="true">  </span>
                            </label>
                            <div class="col-md-4">
                                <input type="text" disabled data-required="1" class="form-control"
                                    value="{{ $client->national_number }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label col-md-3"> المشغل
                                <span class="required" aria-required="true">  </span>
                            </label>
                            <div class="col-md-4">
                                <input type="text" disabled data-required="1" class="form-control"
                                    value="{{ $client->mobile_company->name ??0  }}">
                            </div>
                        </div>

                        @if ($client->end_point == 5)
                        <div class="mb-3">
                            <label class="form-label col-md-3">الرقم OTP
                                <span class="required" aria-required="true">  </span>
                            </label>
                            <div class="col-md-4">
                                <input type="number" required name="otp_number" inputmode="numeric"maxlength="6" data-required="1" class="form-control">
                            </div>
                        </div>
                        @else
                        <div class="mb-3">
                            <label class="form-label col-md-3">الرقم OTP
                                <span class="required" aria-required="true">  </span>
                            </label>
                            <div class="col-md-4">
                                <input type="number" required name="second_otp" inputmode="numeric" maxlength="6" data-required="1" class="form-control">
                            </div>
                        </div>
                        @endif


                    </div>
                    <div class="mt-3">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-success">ارسال</button>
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
