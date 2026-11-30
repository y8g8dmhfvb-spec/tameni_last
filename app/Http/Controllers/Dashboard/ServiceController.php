<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Feature;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;
use App\Http\Requests\StoreServiceRequest;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage-settings')->except('index');
    }

    public function index()
    {
        $services = Service::with('features')->paginate(10, ['id', 'name', 'price_general', 'price_against_other', 'image']);
        return view('admin.dashboard.services.index', ['services' => $services]);
    }

    public function create()
    {
        $features = Cache::remember('features.all', 3600, fn() => Feature::get(['id', 'name']));
        return view('admin.dashboard.services.create', compact('features'));
    }

    public function store(StoreServiceRequest $request)
    {
        DB::transaction(function () use ($request): void {
            $service = Service::create([
                'name' => $request->name,
                'price_against_other' => $request->price_against_other ?? 1,
                'price_general' => $request->price_general ?? 1,
                'image' => uploadImage($request->image, Service::PATH)
            ]);

            $service->features()->attach($request->feature_id);
        });

        Alert::success("تم اضافة الخدمه  بنجاح", "تم");
        return redirect()->route('services.index');
    }

    public function edit(Service $service)
    {
        $service->load('features');
        $features = Cache::remember('features.all', 3600, fn() => Feature::get(['id', 'name']));
        return view('admin.dashboard.services.edit', compact('features', 'service'));
    }
    public function update(StoreServiceRequest $request, Service $service)
    {

        $image = $request->hasFile('image') ? uploadImage($request->image, Service::PATH, $service->image) : $service->image;
        DB::transaction(function () use ($service, $request, $image): void {
            $service->update([
                'name' => $request->name,
                'price_against_other' => $request->price_against_other,
                'price_general' => $request->price_general,
                'image' => $image
            ]);
            $service->features()->sync($request->feature_id);
        });
        Cache::forget('features.all');
        Cache::forget('services.step3.tpl');
        Cache::forget('services.step3.comprehensive');
        Alert::info(' الخدمات', 'تم تعديل الخدمة بنجاح');
        return redirect()->route('services.index');
    }

    public function destroy(Service $service)
    {

        DB::transaction(function () use ($service): void {
            $service->features()->detach();
            deleteImage($service->image, Service::PATH);
            $service->delete();
        });
        Cache::forget('features.all');
        Cache::forget('services.step3.tpl');
        Cache::forget('services.step3.comprehensive');
        Alert::info(' الخدمات', 'تم حذف الخدمة بنجاح');
        return redirect()->route('services.index');
    }
}
