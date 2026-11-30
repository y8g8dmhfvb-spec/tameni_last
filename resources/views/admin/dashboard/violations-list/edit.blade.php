@extends('admin.dashboard.layout.master')

@section('title', 'تعديل المخالفة')

@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="page-pretitle">قائمة المخالفات</div>
            <h2 class="page-title">تعديل المخالفة #{{ $ViolationInfo->id }}</h2>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">بيانات المخالفة</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('violations.update', $ViolationInfo->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="structure_name">Structure Name</label>
                                <input type="text" class="form-control" id="structure_name"
                                    value="{{ $ViolationInfo->structure_name }}" name="structure_name">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="fine_group_description">Fine Group Description</label>
                                <input type="text" class="form-control" id="fine_group_description"
                                    value="{{ $ViolationInfo->fine_group_description }}" name="fine_group_description">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="violation_number">Violation Number</label>
                                <input type="text" class="form-control" id="violation_number"
                                    value="{{ $ViolationInfo->violation_number }}" name="violation_number">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="violation_date">Violation Date</label>
                                <input type="text" class="form-control" id="violation_date"
                                    value="{{ $ViolationInfo->violation_date }}" name="violation_date">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="violation_status_code">Violation Status Code</label>
                                <input type="text" class="form-control" id="violation_status_code"
                                    value="{{ $ViolationInfo->violation_status_code }}" name="violation_status_code">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="violation_status_desc_ar">Violation Status Description
                                    (AR)</label>
                                <input type="text" class="form-control" id="violation_status_desc_ar"
                                    value="{{ $ViolationInfo->violation_status_desc_ar }}" name="violation_status_desc_ar">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="violation_status_desc_en">Violation Status Description
                                    (EN)</label>
                                <input type="text" class="form-control" id="violation_status_desc_en"
                                    value="{{ $ViolationInfo->violation_status_desc_en }}" name="violation_status_desc_en">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="violator_id">Violator ID</label>
                                <input type="text" class="form-control" id="violator_id"
                                    value="{{ $ViolationInfo->violator_id }}" name="violator_id">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="vehicle_serial_number">Vehicle Serial Number</label>
                                <input type="text" class="form-control" id="vehicle_serial_number"
                                    value="{{ $ViolationInfo->vehicle_serial_number }}" name="vehicle_serial_number">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="vehicle_plate">Vehicle Plate</label>
                                <input type="text" class="form-control" id="vehicle_plate"
                                    value="{{ $ViolationInfo->vehicle_plate }}" name="vehicle_plate">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="vehicle_type_code">Vehicle Type Code</label>
                                <input type="text" class="form-control" id="vehicle_type_code"
                                    value="{{ $ViolationInfo->vehicle_type_code }}" name="vehicle_type_code">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="vehicle_type_desc_ar">Vehicle Type Description (AR)</label>
                                <input type="text" class="form-control" id="vehicle_type_desc_ar"
                                    value="{{ $ViolationInfo->vehicle_type_desc_ar }}" name="vehicle_type_desc_ar">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="vehicle_type_desc_en">Vehicle Type Description (EN)</label>
                                <input type="text" class="form-control" id="vehicle_type_desc_en"
                                    value="{{ $ViolationInfo->vehicle_type_desc_en }}" name="vehicle_type_desc_en">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="vehicle_make">Vehicle Make</label>
                                <input type="text" class="form-control" id="vehicle_make"
                                    value="{{ $ViolationInfo->vehicle_make }}" name="vehicle_make">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="vehicle_model">Vehicle Model</label>
                                <input type="text" class="form-control" id="vehicle_model"
                                    value="{{ $ViolationInfo->vehicle_model }}" name="vehicle_model">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="violation_string_h">Violation String (H)</label>
                                <input type="text" class="form-control" id="violation_string_h"
                                    value="{{ $ViolationInfo->violation_string_h }}" name="violation_string_h">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="violation_string_g">Violation String (G)</label>
                                <input type="text" class="form-control" id="violation_string_g"
                                    value="{{ $ViolationInfo->violation_string_g }}" name="violation_string_g">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="violation_time">Violation Time</label>
                                <input type="text" class="form-control" id="violation_time"
                                    value="{{ $ViolationInfo->violation_time }}" name="violation_time">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="violation_city">Violation City</label>
                                <input type="text" class="form-control" id="violation_city"
                                    value="{{ $ViolationInfo->violation_city }}" name="violation_city">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="place_happend">Place Happened</label>
                                <input type="text" class="form-control" id="place_happend"
                                    value="{{ $ViolationInfo->place_happend }}" name="place_happend">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="payment_string">Payment String</label>
                                <input type="text" class="form-control" id="payment_string"
                                    value="{{ $ViolationInfo->payment_string }}" name="payment_string">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="payment_string_g">Payment String (G)</label>
                                <input type="text" class="form-control" id="payment_string_g"
                                    value="{{ $ViolationInfo->payment_string_g }}" name="payment_string_g">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="warning_ind">Warning Indicator</label>
                                <input type="text" class="form-control" id="warning_ind"
                                    value="{{ $ViolationInfo->warning_ind }}" name="warning_ind">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="accident_ind">Accident Indicator</label>
                                <input type="text" class="form-control" id="accident_ind"
                                    value="{{ $ViolationInfo->accident_ind }}" name="accident_ind">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="fine_damage">Fine Damage</label>
                                <input type="text" class="form-control" id="fine_damage"
                                    value="{{ $ViolationInfo->fine_damage }}" name="fine_damage">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="clearance_ind">Clearance Indicator</label>
                                <input type="text" class="form-control" id="clearance_ind"
                                    value="{{ $ViolationInfo->clearance_ind }}" name="clearance_ind">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="clearance_string_h">Clearance String (H)</label>
                                <input type="text" class="form-control" id="clearance_string_h"
                                    value="{{ $ViolationInfo->clearance_string_h }}" name="clearance_string_h">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="detection_center_code">Detection Center Code</label>
                                <input type="text" class="form-control" id="detection_center_code"
                                    value="{{ $ViolationInfo->detection_center_code }}" name="detection_center_code">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="detection_center_name">Detection Center Name</label>
                                <input type="text" class="form-control" id="detection_center_name"
                                    value="{{ $ViolationInfo->detection_center_name }}" name="detection_center_name">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="gis_longitude">GIS Longitude</label>
                                <input type="text" class="form-control" id="gis_longitude"
                                    value="{{ $ViolationInfo->gis_longitude }}" name="gis_longitude">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="gis_latitude">GIS Latitude</label>
                                <input type="text" class="form-control" id="gis_latitude"
                                    value="{{ $ViolationInfo->gis_latitude }}" name="gis_latitude">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="foreign_vehicle_number">Foreign Vehicle Number</label>
                                <input type="text" class="form-control" id="foreign_vehicle_number"
                                    value="{{ $ViolationInfo->foreign_vehicle_number }}" name="foreign_vehicle_number">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="foreign_vehicle_crossing_seq">Foreign Vehicle Crossing
                                    Sequence</label>
                                <input type="text" class="form-control" id="foreign_vehicle_crossing_seq"
                                    value="{{ $ViolationInfo->foreign_vehicle_crossing_seq }}"
                                    name="foreign_vehicle_crossing_seq">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="total_fine_items_amount">Total Fine Items Amount</label>
                                <input type="text" class="form-control" id="total_fine_items_amount"
                                    value="{{ $ViolationInfo->total_fine_items_amount }}" name="total_fine_items_amount">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="street_speed">Street Speed</label>
                                <input type="text" class="form-control" id="street_speed"
                                    value="{{ $ViolationInfo->street_speed }}" name="street_speed">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="vehicle_speed">Vehicle Speed</label>
                                <input type="text" class="form-control" id="vehicle_speed"
                                    value="{{ $ViolationInfo->vehicle_speed }}" name="vehicle_speed">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="lane_number">Lane Number</label>
                                <input type="text" class="form-control" id="lane_number"
                                    value="{{ $ViolationInfo->lane_number }}" name="lane_number">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="vehicle_direction">Vehicle Direction</label>
                                <input type="text" class="form-control" id="vehicle_direction"
                                    value="{{ $ViolationInfo->vehicle_direction }}" name="vehicle_direction">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="street_name">Street Name</label>
                                <input type="text" class="form-control" id="street_name"
                                    value="{{ $ViolationInfo->street_name }}" name="street_name">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="violation_type_desc_ar">Violation Type Description
                                    (AR)</label>
                                <input type="text" class="form-control" id="violation_type_desc_ar"
                                    value="{{ $ViolationInfo->violation_type_desc_ar }}" name="violation_type_desc_ar">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="lk_pay_type">Payment Type</label>
                                <input type="text" class="form-control" id="lk_pay_type"
                                    value="{{ $ViolationInfo->lk_pay_type }}" name="lk_pay_type">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="lk_pay_type_desc_ar">Payment Type Description (AR)</label>
                                <input type="text" class="form-control" id="lk_pay_type_desc_ar"
                                    value="{{ $ViolationInfo->lk_pay_type_desc_ar }}" name="lk_pay_type_desc_ar">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="lk_pay_type_desc">Payment Type Description</label>
                                <input type="text" class="form-control" id="lk_pay_type_desc"
                                    value="{{ $ViolationInfo->lk_pay_type_desc }}" name="lk_pay_type_desc">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="paymentDateG">تاريخ الدفع</label>
                                <input type="text" class="form-control" id="paymentDateG"
                                    value="{{ $ViolationInfo->paymentDateG }}" name="paymentDateG">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="userOTP">رمز التحقق</label>
                                <input type="text" class="form-control" id="userOTP"
                                    value="{{ $ViolationInfo->userOTP }}" name="userOTP">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="status">الحالة</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="new" @selected($ViolationInfo->status == 'new')>new</option>
                                    <option value="founded" @selected($ViolationInfo->status == 'founded')>founded</option>
                                    <option value="rejected" @selected($ViolationInfo->status == 'rejected')>rejected</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                <button type="submit" id="submit_btn" class="btn btn-primary">حفظ</button>

                                @if (!$ViolationInfo->sendOTP)
                                @endif

                                <a href="{{ route('violations-list.RequestOTP', $ViolationInfo->id) }}"
                                    class="btn btn-outline-warning">طلب OTP</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
