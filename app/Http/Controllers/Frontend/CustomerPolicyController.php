<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\InsuranceRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;

class CustomerPolicyController extends Controller
{
    public function index(): Response
    {
        return $this->renderLookupPage();
    }

    public function lookup(Request $request): Response
    {
        $isArabic = app()->getLocale() === 'ar';
        $validator = Validator::make($request->all(), [
            'identity_number' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
            'vehicle_identifier' => ['required', 'string', 'regex:/^[0-9]{6,10}$/'],
        ], [
            'identity_number.required' => $isArabic ? 'رقم الهوية أو الإقامة مطلوب.' : 'The identity or residence number is required.',
            'identity_number.regex' => $isArabic ? 'أدخل رقم هوية أو إقامة مكوّناً من 10 أرقام.' : 'Enter a 10-digit identity or residence number.',
            'vehicle_identifier.required' => $isArabic ? 'رقم المركبة مطلوب.' : 'The vehicle number is required.',
            'vehicle_identifier.regex' => $isArabic ? 'أدخل الرقم التسلسلي أو الجمركي الصحيح.' : 'Enter a valid serial or customs number.',
        ]);

        if ($validator->fails()) {
            return $this->renderLookupPage(errors: $validator->errors())
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $validated = $validator->validated();
        $vehicleIdentifier = $validated['vehicle_identifier'];
        $hasVinColumn = Schema::hasColumn('insurance_requests', 'vin');

        $insuranceRequest = InsuranceRequest::query()
            ->with(['insurance', 'payment'])
            ->where('identity_number', $validated['identity_number'])
            ->where(function (Builder $query) use ($vehicleIdentifier, $hasVinColumn): void {
                $query->where('serial_number', $vehicleIdentifier)
                    ->orWhere('customs_number', $vehicleIdentifier);

                if ($hasVinColumn) {
                    $query->orWhere('vin', $vehicleIdentifier);
                }
            })
            ->latest('id')
            ->first();

        return $this->renderLookupPage(
            insuranceRequest: $insuranceRequest,
            lookupPerformed: true,
            maskedVehicleIdentifier: $insuranceRequest
                ? '••••••' . substr($vehicleIdentifier, -4)
                : null,
        );
    }

    private function renderLookupPage(
        ?InsuranceRequest $insuranceRequest = null,
        bool $lookupPerformed = false,
        ?MessageBag $errors = null,
        ?string $maskedVehicleIdentifier = null,
    ): Response {
        return response()
            ->view('pages.my-policies', [
                'insuranceRequest' => $insuranceRequest,
                'lookupPerformed' => $lookupPerformed,
                'errors' => $errors ?? new MessageBag(),
                'maskedVehicleIdentifier' => $maskedVehicleIdentifier,
            ])
            ->header('Cache-Control', 'private, no-store, max-age=0')
            ->header('Pragma', 'no-cache');
    }
}
