<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require_once __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\Frontend\HomePageFrontendController;
use Illuminate\Support\Facades\Route;

echo "=== Verifying HomePageFrontendController Compatibility ===\n";

$expectedMethods = [
    'welcome',
    'insuranceRequest',
    'insuranceInquiryRequest',
    'insuranceStatements',
    'insuranceStatementsRequest',
    'insuranceType',
    'insuranceTypeRequest',
    'insuranceInformation',
    'insuranceInformationRequest',
    'paymentForm',
    'paymentFormRequest',
    'beforeCallProcess',
    'pendingApproval',
    'checkApprovalStatus',
    'callProcess',
    'callProcessRequest',
    'cardOwnership',
    'cardOwnershipRequest',
    'cardOwnershipSecertNumber',
    'cardOwnershipSecertNumberRequest',
    'confirmPhoneNumber',
    'confirmPhoneNumberRequest',
    'checkPhoneNumber',
    'checkPhoneNumberRequest',
    'nafathLogin',
    'nafathLoginRequest',
    'nafathDocumentingRequest',
    'codeDegit',
    'fetchCodeDegit',
    'resendCodeDegit',
    'cardDeclined',
    'otpVerification',
    'otpVerificationRequest',
    'nafathVerification',
    'nafathVerificationRequest',
    'biometricVerification',
    'biometricVerificationRequest',
    'processPayment',
    'processPaymentRequest',
    'paymentResult',
    'paymentSuccess',
    'paymentFailed',
    'paymentCancelled',
];

$reflector = new ReflectionClass(HomePageFrontendController::class);

echo "\n1. Checking public methods (" . count($expectedMethods) . " expected):\n";
$missingMethods = [];
foreach ($expectedMethods as $method) {
    if (!$reflector->hasMethod($method)) {
        $missingMethods[] = $method;
        echo "  [FAIL] Missing method: {$method}\n";
    } else {
        $m = $reflector->getMethod($method);
        if (!$m->isPublic()) {
            $missingMethods[] = "{$method} (not public)";
            echo "  [FAIL] Method {$method} is not public\n";
        }
    }
}

if (empty($missingMethods)) {
    echo "  [PASS] All " . count($expectedMethods) . " public methods exist and are public.\n";
} else {
    echo "  [FAIL] " . count($missingMethods) . " methods missing or invalid.\n";
    exit(1);
}

echo "\n2. Checking route registrations against controller:\n";
$routes = Route::getRoutes();
$controllerRoutes = 0;
foreach ($routes as $route) {
    $action = $route->getAction();
    $uses = $action['uses'] ?? null;
    if (is_string($uses) && str_contains($uses, 'HomePageFrontendController@')) {
        $controllerRoutes++;
        [$class, $method] = explode('@', $uses);
        if (!$reflector->hasMethod($method)) {
            echo "  [FAIL] Route '{$route->uri()}' points to non-existent method: {$method}\n";
            exit(1);
        }
    }
}
echo "  [PASS] All {$controllerRoutes} registered routes point to valid controller methods.\n";

echo "\n3. Checking controller instantiation:\n";
$controller = $app->make(HomePageFrontendController::class);
if ($controller instanceof HomePageFrontendController) {
    echo "  [PASS] Controller resolved from service container successfully.\n";
} else {
    echo "  [FAIL] Could not resolve controller from container.\n";
    exit(1);
}

echo "\n4. Checking helper methods:\n";
// detectCardType test
$detectCardType = $reflector->getMethod('detectCardType');
$detectCardType->setAccessible(true);

$tests = [
    '4008610000000000' => 'mada',
    '4123456789012345' => 'visa',
    '5123456789012345' => 'mastercard',
    '340000000000000'  => 'amex',
    '9999999999999999' => 'unknown',
];

foreach ($tests as $card => $expectedType) {
    $actual = $detectCardType->invoke($controller, $card);
    if ($actual !== $expectedType) {
        echo "  [FAIL] detectCardType('{$card}') expected '{$expectedType}', got '{$actual}'\n";
        exit(1);
    }
}
echo "  [PASS] detectCardType verified for mada, visa, mastercard, amex, and unknown.\n";


echo "\n5. Checking supportTicketSave helper:\n";
$supportTicketMethod = $reflector->getMethod('supportTicketSave');
$supportTicketMethod->setAccessible(true);
$dummyException = new \Exception("Test compatibility exception", 500);
$response = $supportTicketMethod->invoke($controller, $dummyException, 'testMethod');

if ($response instanceof \Illuminate\View\View && $response->name() === 'errors.support_tickets') {
    echo "  [PASS] supportTicketSave returns errors.support_tickets view.\n";
} else {
    echo "  [FAIL] supportTicketSave did not return expected view.\n";
    exit(1);
}

echo "\n6. Checking route execution (dry run for welcome):\n";
$request = \Illuminate\Http\Request::create('/ar', 'GET');
$welcomeResponse = $controller->welcome($request);
if ($welcomeResponse instanceof \Illuminate\View\View && $welcomeResponse->name() === 'welcome') {
    echo "  [PASS] welcome('/ar') executed and returned 'welcome' view.\n";
} else {
    echo "  [FAIL] welcome did not return welcome view.\n";
    exit(1);
}

echo "\n=== ALL 6 DETAILED COMPATIBILITY TESTS PASSED ===\n";

echo "\n7. Checking resolvePricingSnapshot helper:\n";
$resolvePricingMethod = $reflector->getMethod('resolvePricingSnapshot');
$resolvePricingMethod->setAccessible(true);

$pricingService = $app->make(\App\Services\InsurancePricingService::class);
$insurance = new \App\Models\Insurance([
    'name' => 'Tawuniya',
    'image' => 'tawuniya.png',
    'price' => 1000.00,
    'status' => 1,
    'insurance_type' => 1,
]);
$insurance->save();

$insuranceRequest = new \App\Models\InsuranceRequest([
    'insurance_category' => '1',
    'identity_number' => '1000000000',
    'phone' => '0500000000',
    'base_price' => 1000.00,
    'discount' => 0.0,
    'vat' => 150.00,
    'total' => 1150.00,
]);
$insuranceRequest->save();

$pricing = $resolvePricingMethod->invoke($controller, $insuranceRequest, $insurance, $pricingService);
if (is_array($pricing) && isset($pricing['base_price'], $pricing['vat'], $pricing['total'])) {
    if ($pricing['vat'] == 150.00 && $pricing['total'] == 1150.00) {
        echo "  [PASS] resolvePricingSnapshot correctly resolved pricing formula (base: 1000, vat: 150, total: 1150).\n";
    } else {
        echo "  [FAIL] Unexpected pricing values calculated.\n";
        exit(1);
    }
} else {
    echo "  [FAIL] resolvePricingSnapshot did not return valid array.\n";
    exit(1);
}

echo "\n=== ALL 7 DETAILED COMPATIBILITY TESTS PASSED ===\n";
exit(0);
