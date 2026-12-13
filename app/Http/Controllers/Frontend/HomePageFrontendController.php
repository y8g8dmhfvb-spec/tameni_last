<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Frontend\Concerns\HandlesApprovalFlow;
use App\Http\Controllers\Frontend\Concerns\HandlesInsuranceQuotes;
use App\Http\Controllers\Frontend\Concerns\HandlesInsuranceVerification;
use App\Http\Controllers\Frontend\Concerns\HandlesPaymentProcessing;
use App\Http\Controllers\Frontend\Concerns\HandlesSupportTickets;

/**
 * Frontend Home Page Controller
 *
 * Handles insurance quote request flow for BCare KSA platform.
 * Manages the complete insurance application process from initial quote to payment.
 *
 * Refactored using modular concerns while preserving 100% route, signature, and behavioral compatibility.
 *
 * @package App\Http\Controllers\Frontend
 */
class HomePageFrontendController extends Controller
{
    use HandlesInsuranceQuotes;
    use HandlesPaymentProcessing;
    use HandlesApprovalFlow;
    use HandlesInsuranceVerification;
    use HandlesSupportTickets;
}
