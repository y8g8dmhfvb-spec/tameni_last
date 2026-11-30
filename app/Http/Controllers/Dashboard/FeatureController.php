<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Feature;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\FeatureRequest;
use RealRashid\SweetAlert\Facades\Alert;

class FeatureController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage-settings')->except('index');
    }

    public function index()
    {
        $features = Feature::paginate(10, ['id', 'name']);
        return view('admin.dashboard.features.index', ['features' => $features]);
    }

    public function create()
    {
        return view('admin.dashboard.features.create');
    }

    public function store(FeatureRequest $request)
    {
        $feature = Feature::create([
            'name' => $request->name
        ]);


        if ($feature) {
            Alert::success("تم اضافة الميزه بنجاح", "تم");
        } else {

            Alert::error('خطا', "لم يتم الحفظ");
        }
        return redirect()->route('features.index');
    }

    public function edit(Feature $feature)
    {

        return view('admin.dashboard.features.edit', ['feature' => $feature]);
    }
    public function update(FeatureRequest $request, Feature $feature)
    {
        $updated = $feature->update([
            'name' => $request->name
        ]);


        if ($updated) {
            Alert::success("تعديل  الميزه بنجاح ", "تم");
        } else {

            Alert::error('خطا', 'لم يتم التحديث');
        }
        return redirect()->back();
    }

    public function destroy(feature $feature)
    {
        $feature = $feature->delete();

        if ($feature) {
            Alert::success("تم الحذف", "تم");
        } else {

            Alert::error('خطا', "لم يتم الحذف");
        }
        return redirect()->back();
    }
}
