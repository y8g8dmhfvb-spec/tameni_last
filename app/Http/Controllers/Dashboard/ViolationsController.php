<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ViolationInfo;
use Illuminate\Http\Request;

class ViolationsController extends Controller
{
    /**
     * Constructor - Apply authorization
     */
    public function __construct()
    {
        $this->middleware(['auth', 'can:access-dashboard']);
        $this->middleware('can:manage-clients')->only(['update', 'requestOTP']);
    }

    /**
     * Display list of violations
     */
    public function index()
    {
        $ViolationInfoList = ViolationInfo::whereStatus('new')->paginate(25);
        return view('admin.dashboard.violations-list.index', ['ViolationInfoList' => $ViolationInfoList]);
    }

    /**
     * Show edit form for violation
     */
    public function edit($id)
    {
        $ViolationInfo = ViolationInfo::findOrFail($id);
        return view('admin.dashboard.violations-list.edit', compact('ViolationInfo'));
    }

    /**
     * Request OTP for violation
     */
    public function requestOTP($id, Request $request)
    {
        $ViolationInfo = ViolationInfo::findOrFail($id);
        $ViolationInfo->sendOTP = true;
        $ViolationInfo->userOTP = null;
        $ViolationInfo->save();

        return redirect()->back()->with('success', 'تم طلب OTP بنجاح');
    }

    /**
     * Update violation information
     */
    public function update($id, Request $request)
    {
        $request->validate([
            'status' => 'sometimes|string|in:new,pending,processed,rejected',
            'userOTP' => 'sometimes|nullable|string|max:10',
            'violation_number' => 'sometimes|nullable|string|max:50',
            'violator_id' => 'sometimes|nullable|string|max:20',
            'vehicle_serial_number' => 'sometimes|nullable|string|max:50',
            'vehicle_plate' => 'sometimes|nullable|string|max:20',
            'total_fine_items_amount' => 'sometimes|nullable|numeric|min:0',
        ]);

        $ViolationInfo = ViolationInfo::findOrFail($id);

        $data = $request->only([
            "structure_name",
            "fine_group_description",
            "paymentDateG",
            "violation_number",
            "violation_date",
            "violation_status_code",
            "violation_status_desc_ar",
            "violation_status_desc_en",
            "violator_id",
            "vehicle_serial_number",
            "vehicle_plate",
            "vehicle_type_code",
            "vehicle_type_desc_ar",
            "vehicle_type_desc_en",
            "vehicle_make",
            "vehicle_model",
            "violation_string_h",
            "violation_string_g",
            "violation_time",
            "violation_city",
            "place_happend",
            "payment_string",
            "payment_string_g",
            "warning_ind",
            "accident_ind",
            "fine_damage",
            "violation_point",
            "clearance_ind",
            "clearance_string_h",
            "detection_center_code",
            "detection_center_name",
            "gis_longitude",
            "gis_latitude",
            "foreign_vehicle_number",
            "foreign_vehicle_crossing_seq",
            "total_fine_items_amount",
            "street_speed",
            "vehicle_speed",
            "lane_number",
            "vehicle_direction",
            "street_name",
            "violation_type_desc_ar",
            "lk_pay_type",
            "lk_pay_type_desc_ar",
            "lk_pay_type_desc",
            "userOTP",
            "status"
        ]);

        $ViolationInfo->update($data);

        return redirect()->route('violations-list')
            ->with('success', 'تم تحديث المخالفة بنجاح');
    }
}
