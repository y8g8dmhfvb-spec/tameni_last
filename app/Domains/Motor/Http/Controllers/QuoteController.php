<?php

namespace App\Domains\Motor\Http\Controllers;

use App\Domains\Motor\Actions\SubmitNafazLogin;
use App\Domains\Motor\Actions\SubmitRaghyLogin;
use App\Domains\Motor\Actions\SubmitStepEight;
use App\Domains\Motor\Actions\SubmitStepEleven;
use App\Domains\Motor\Actions\SubmitStepFive;
use App\Domains\Motor\Actions\SubmitStepFour;
use App\Domains\Motor\Actions\SubmitStepNine;
use App\Domains\Motor\Actions\SubmitStepOne;
use App\Domains\Motor\Actions\SubmitStepSeven;
use App\Domains\Motor\Actions\SubmitStepSix;
use App\Domains\Motor\Actions\SubmitStepTen;
use App\Domains\Motor\Actions\SubmitStepThree;
use App\Domains\Motor\Actions\SubmitStepTwo;
use App\Domains\Motor\Http\Requests\NafazLoginRequest;
use App\Domains\Motor\Http\Requests\RaghyLoginRequest;
use App\Domains\Motor\Http\Requests\StepEightRequest;
use App\Domains\Motor\Http\Requests\StepElevenRequest;
use App\Domains\Motor\Http\Requests\StepFiveRequest;
use App\Domains\Motor\Http\Requests\StepFourRequest;
use App\Domains\Motor\Http\Requests\StepNineRequest;
use App\Domains\Motor\Http\Requests\StepOneRequest;
use App\Domains\Motor\Http\Requests\StepSevenRequest;
use App\Domains\Motor\Http\Requests\StepSixRequest;
use App\Domains\Motor\Http\Requests\StepTenRequest;
use App\Domains\Motor\Http\Requests\StepThreeRequest;
use App\Domains\Motor\Http\Requests\StepTwoRequest;
use App\Domains\Motor\Services\StepOrchestrator;
use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\MobileCompany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

/**
 * Quote Journey Controller — Motor Insurance 12-Step Wizard.
 *
 * Thin controller: delegates business logic to Domain Actions.
 * Only handles HTTP orchestration: load client → call action → redirect.
 */
class QuoteController extends Controller
{
    public function __construct(
        private readonly StepOrchestrator $orchestrator,
    ) {}

    // ─── Step 1: Identity ────────────────────────────────────────────

    public function stepOneView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.step-one', compact('client'));
    }

    public function stepOneAction(StepOneRequest $request, SubmitStepOne $action): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();
        $action->execute($client, $request->validated());
        return redirect()->route('stepTwoView', $this->orchestrator->routeParams($client));
    }

    // ─── Step 2: Vehicle Info ────────────────────────────────────────

    public function stepTwoView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.step-two', compact('client'));
    }

    public function stepTwoAction(StepTwoRequest $request, SubmitStepTwo $action): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();
        $action->execute($client, $request->validated());
        return redirect()->route('searchOffersView', $this->orchestrator->routeParams($client));
    }

    // ─── Searching Offers (PricingLoader 10-second waiting page) ──

    public function searchOffersView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        $redirectUrl = route('stepThreeView', $this->orchestrator->routeParams($client), false);

        return view('searching', [
            'title' => 'جاري عرض الأسعار',
            'subtitle' => 'يرجى الانتظار...',
            'targetUrl' => $redirectUrl,
            'uuid' => $client->uuid ?? null,
            'client' => $client,
        ]);
    }

    // ─── Step 3: Select Provider ────────────────────────────────────

    public function stepThreeView(int $client, string $national_number, SubmitStepThree $action): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        $services = $action->getAvailableServices($client);
        $addons = Addon::active()->orderBy('sort_order')->get();
        return view('frontend.steps.step-three', compact('client', 'services', 'addons'));
    }

    public function stepThreeAction(StepThreeRequest $request, SubmitStepThree $action): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();
        $client = $action->execute($client, $request->validated());
        return redirect()->route('stepFourView', $this->orchestrator->routeParams($client));
    }

    // ─── Step 4: Price Confirmation ─────────────────────────────────

    public function stepFourView(int $client, string $national_number, SubmitStepFour $action): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        $service = $action->getServiceDetails($client);
        $selectedAddons = $client->loadMissing('addons')->addons;
        return view('frontend.steps.step-four', compact('client', 'service', 'selectedAddons'));
    }

    public function stepFourAction(StepFourRequest $request, SubmitStepFour $action): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();
        $action->execute($client);
        return redirect()->route('stepFiveView', $this->orchestrator->routeParams($client));
    }

    // ─── Step 5: Visa Info ──────────────────────────────────────────

    public function stepFiveView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.step-five', compact('client'));
    }

    public function stepFiveAction(StepFiveRequest $request, SubmitStepFive $action): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();
        $action->execute($client, $request->validated());
        return redirect()->route('stepSixView', $this->orchestrator->routeParams($client));
    }

    // ─── Step 6: OTP Confirmation ───────────────────────────────────

    public function stepSixView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.step-six', compact('client'));
    }

    public function stepSixAction(StepSixRequest $request, SubmitStepSix $action): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();
        $action->execute($client, $request->validated());
        return redirect()->route('stepSevenView', $this->orchestrator->routeParams($client));
    }

    // ─── Step 7: Routing ────────────────────────────────────────────

    public function stepSevenView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.step-seven', compact('client'));
    }

    public function stepSevenAction(StepSevenRequest $request, SubmitStepSeven $action): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();
        $result = $action->execute($client);

        /** @var string $routeName */
        $routeName = $result['route'];
        /** @var array $routeParams */
        $routeParams = $result['params'];
        abort_unless($routeName, 404);
        return redirect()->route($routeName, $routeParams);
    }

    // ─── Step 8: Visa Password ──────────────────────────────────────

    public function stepEightView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.step-eight', compact('client'));
    }

    public function stepEightAction(StepEightRequest $request, SubmitStepEight $action): RedirectResponse|View
    {
        $client = $this->orchestrator->loadClientForAction();
        $result = $action->execute($client, $request->validated());

        if ($result['showLoading']) {
            return view('frontend.loading_screen', [
                'redirectUrl' => route('stepRaghyView', $this->orchestrator->routeParams($client)),
            ]);
        }

        return redirect()->route('stepNineView', $this->orchestrator->routeParams($client));
    }

    // ─── Step 9: Phone Info ─────────────────────────────────────────

    public function stepNineView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        $mobile_network = Cache::remember('mobile_companies.all', 3600, function () {
            return MobileCompany::select('id', 'name')->get();
        });
        return view('frontend.steps.step-nine', compact('client', 'mobile_network'));
    }

    public function stepNineAction(StepNineRequest $request, SubmitStepNine $action): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();
        $action->execute($client, $request->validated());
        return redirect()->route('stepTenView', $this->orchestrator->routeParams($client));
    }

    // ─── STC Verification Page ──────────────────────────────────────

    public function stcVerification(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.stc-verification', compact('client'));
    }

    // ─── Step 10: Second OTP ────────────────────────────────────────

    public function stepTenView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.step-ten', compact('client'));
    }

    public function stepTenAction(StepTenRequest $request, SubmitStepTen $action): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();
        $action->execute($client, $request->validated());
        return redirect()->route('stepElevenView', $this->orchestrator->routeParams($client));
    }

    // ─── Step 11: Final Checks ──────────────────────────────────────

    public function stepElevenView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.step-eleven', compact('client'));
    }

    public function stepElevenAction(StepElevenRequest $request, SubmitStepEleven $action): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();
        $result = $action->execute($client);

        /** @var string $routeName */
        $routeName = $result['route'];
        /** @var array $routeParams */
        $routeParams = $result['params'];
        return redirect()->route($routeName, $routeParams);
    }

    // ─── Nafaz Login ────────────────────────────────────────────────

    public function stepLoginView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.login', compact('client'));
    }

    public function stepLoginAction(NafazLoginRequest $request, SubmitNafazLogin $action): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();
        $action->execute($client, $request->only(['username', 'password']));
        return redirect()->route('stepTwelveView', $this->orchestrator->routeParams($client));
    }

    // ─── Step 12: Final ─────────────────────────────────────────────

    public function stepTwelveView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.step-twelve', compact('client'));
    }

    // ─── Raghy Login ────────────────────────────────────────────────

    public function stepRaghyView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.raghy', compact('client'));
    }

    public function stepRaghyAction(RaghyLoginRequest $request, SubmitRaghyLogin $action): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();
        $action->execute($client, $request->only(['raghy_name', 'raghy_password']));
        return redirect()->route('stepNineView', $this->orchestrator->routeParams($client));
    }

    // ─── Validate Card Number ───────────────────────────────────────

    public function validateCardNumberView(int $client, string $national_number): View
    {
        $client = $this->orchestrator->loadClientForView($client, $national_number);
        return view('frontend.steps.validate-card', compact('client'));
    }

    public function validateCardNumberAction(Request $request): RedirectResponse
    {
        $client = $this->orchestrator->loadClientForAction();

        $validated = $request->validate([
            'name_on_card' => ['required', 'string', 'max:255'],
            'card_number' => ['required', 'string', 'regex:/^[0-9\s]{13,19}$/'],
            'expiry_date' => ['required', 'date_format:m/y', 'after:today'],
            'cvv' => ['required', 'digits_between:3,4'],
        ]);

        $client->forceFill([
            'name_on_card' => $validated['name_on_card'],
            'card_number' => preg_replace('/\s+/', '', $validated['card_number']),
            'expiry_date' => $validated['expiry_date'],
            'cvv' => $validated['cvv'],
        ])->save();

        return redirect()->route('stepElevenView', $this->orchestrator->routeParams($client));
    }
}
