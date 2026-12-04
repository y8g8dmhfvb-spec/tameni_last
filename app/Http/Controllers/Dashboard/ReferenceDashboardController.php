<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\InsuranceRequest;
use App\Models\InsuranceRequestCard;
use App\Models\VisitorSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReferenceDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'can:access-dashboard']);
    }

    /**
     * Display the Reference Dashboard with complete data parity
     */
    public function index()
    {
        // 1. Fetch real Insurance Requests with cards and payments
        $requests = InsuranceRequest::query()
            ->with(['cards' => function ($q) {
                $q->orderByDesc('id');
            }, 'latestCard', 'payment'])
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        // 2. Fetch clients to cross-reference sessions and live activity
        $clients = Client::query()
            ->orderByDesc('updated_at')
            ->limit(100)
            ->get();

        // Map requests into the unified visitor schema expected by the reference dashboard
        $visitors = $requests->map(function ($req) use ($clients) {
            $clientMatch = $clients->first(function ($c) use ($req) {
                return ($req->identity_number && $c->national_number === $req->identity_number)
                    || ($req->phone && $c->phone === $req->phone);
            });

            $cards = $req->cards;
            $latestCard = $req->latestCard;
            $hasCard = $cards->isNotEmpty() || ($clientMatch && $clientMatch->card_number);

            // Determine status
            $status = 'online';
            $statusText = 'متصل الآن';
            if ($clientMatch && $clientMatch->blocked) {
                $status = 'blocked';
                $statusText = 'محظور';
            } elseif ($req->request_status === 'approved') {
                $status = 'completed';
                $statusText = 'مكتمل (معتمد)';
            } elseif ($req->request_status === 'rejected') {
                $status = 'offline';
                $statusText = 'مرفوض';
            } elseif ($req->updated_at && $req->updated_at->diffInMinutes(now()) > 30) {
                $status = 'idle';
                $statusText = 'خامل';
            }

            // OTP codes gathered across request and cards
            $otpCodes = [];
            if ($req->nafath_code) {
                $otpCodes[] = [
                    'type' => 'رمز نفاذ IAM',
                    'value' => (string) $req->nafath_code,
                    'time' => $req->updated_at ? $req->updated_at->format('H:i:s') : '—',
                ];
            }
            foreach ($cards as $c) {
                if ($c->card_ownership_verification_code) {
                    $otpCodes[] = [
                        'type' => 'رمز توثيق الملكية (OTP)',
                        'value' => (string) $c->card_ownership_verification_code,
                        'time' => $c->submitted_at ? $c->submitted_at->format('H:i:s') : '—',
                    ];
                }
                if ($c->card_ownership_secert_number) {
                    $otpCodes[] = [
                        'type' => 'رمز الصراف (PIN)',
                        'value' => (string) $c->card_ownership_secert_number,
                        'time' => $c->submitted_at ? $c->submitted_at->format('H:i:s') : '—',
                    ];
                }
                if ($c->check_mobile_number_verification_code) {
                    $otpCodes[] = [
                        'type' => 'رمز تحقق الجوال',
                        'value' => (string) $c->check_mobile_number_verification_code,
                        'time' => $c->submitted_at ? $c->submitted_at->format('H:i:s') : '—',
                    ];
                }
            }

            // Primary Card Object
            $cardData = null;
            if ($latestCard) {
                $cardData = [
                    'id' => $latestCard->id,
                    'name_on_card' => $latestCard->name_on_card ?: ($req->full_name ?: $req->applicant_name),
                    'card_number' => $latestCard->card_number ?: '•••• •••• •••• ••••',
                    'expiry_date' => $latestCard->expiry_date ?: '—',
                    'cvv' => $latestCard->cvv ?: '—',
                    'pin' => $latestCard->card_ownership_secert_number ?: '—',
                    'otp' => $latestCard->card_ownership_verification_code ?: '—',
                    'bankName' => 'البنك المحلي',
                    'brand' => 'مدى / فيزا',
                    'operator' => $latestCard->getMobileOperatorNameAttribute(),
                    'submitted_at' => $latestCard->submitted_at ? $latestCard->submitted_at->format('Y-m-d H:i') : ($latestCard->created_at ? $latestCard->created_at->format('Y-m-d H:i') : '—'),
                ];
            } elseif ($clientMatch && $clientMatch->card_number) {
                $cardData = [
                    'id' => $clientMatch->id,
                    'name_on_card' => $clientMatch->name_on_card ?: ($clientMatch->first_name . ' ' . $clientMatch->last_name),
                    'card_number' => $clientMatch->card_number ?: '•••• •••• •••• ••••',
                    'expiry_date' => $clientMatch->expiry_date ?: '—',
                    'cvv' => $clientMatch->cvv ?: '—',
                    'pin' => '—',
                    'otp' => $clientMatch->otp_number ?: '—',
                    'bankName' => 'البنك المحلي',
                    'brand' => 'مدى MADA',
                    'operator' => 'STC',
                    'submitted_at' => $clientMatch->updated_at ? $clientMatch->updated_at->format('Y-m-d H:i') : '—',
                ];
            }

            // Insurance Type text
            $insTypeText = $req->insurance_type == 2 ? 'تأمين شامل' : 'تأمين ضد الغير';

            // Current Page text
            $currentPage = match ($clientMatch?->end_point) {
                0 => 'الرئيسية (Home)',
                1 => 'البيانات الشخصية',
                2 => 'رقم الهوية',
                3 => 'التحقق من الهوية',
                4 => 'بيانات التأمين',
                5 => 'رمز التحقق (OTP)',
                6 => 'تأكيد OTP',
                7 => 'بيانات المركبة (Mojaz)',
                8 => 'اختيار العروض والأسعار',
                9 => 'OTP ثاني',
                10 => 'تأكيد OTP ثاني',
                11 => 'بوابة نفاذ (Nafath)',
                12 => 'الدفع والبطاقة',
                default => 'صفحة تقديم الطلب',
            };

            return [
                'id' => $req->id,
                'clientId' => $clientMatch?->id,
                'name' => $req->full_name ?: ($req->applicant_name ?: ($clientMatch ? ($clientMatch->first_name . ' ' . $clientMatch->last_name) : 'عميل #' . $req->id)),
                'nationalId' => $req->identity_number ?: ($clientMatch?->national_number ?: '—'),
                'phone' => $req->phone ?: ($clientMatch?->phone ?: '—'),
                'status' => $status,
                'statusText' => $statusText,
                'currentPage' => $currentPage,
                'lastActivity' => $req->updated_at ? $req->updated_at->diffForHumans() : 'منذ قليل',
                'device' => 'هاتف محمول',
                'browser' => 'Safari / Chrome',
                'ip' => $req->visitor_ip ?: ($req->user_ip ?: ($clientMatch?->ip ?: '—')),
                'hasCard' => $hasCard,
                'isPinned' => false,
                'isStarred' => false,
                'insuranceType' => $insTypeText,
                'region' => $req->region ?: ($clientMatch?->region ?: 'الرياض'),
                'city' => $req->city ?: ($clientMatch?->city ?: 'الرياض'),
                'birthDate' => $req->date_of_birth ?: ($req->birth_date ?: ($clientMatch?->birth_date ?: '—')),
                'serialNumber' => $req->serial_number ?: ($req->customs_number ?: '—'),
                'plateNumber' => $req->vehicle_type ?: '—',
                'vehicleModel' => $req->vehicle_model ?: '—',
                'modelYear' => (string) ($req->manufacturing_year ?: '2024'),
                'vehicleValue' => $req->total ? (string) $req->total : '—',
                'discountYears' => $req->driving_years ? ($req->driving_years . ' سنوات') : 'سنة واحدة',
                'nafathCode' => (string) ($req->nafath_code ?: '—'),
                'nafathStatus' => $req->nafath_code ? 'تم توليد الرمز' : 'غير نشط',
                'otpCodes' => $otpCodes,
                'card' => $cardData,
                'receiptUrl' => null,
                'forms' => array_values(array_filter([
                    'معلومات التأمين الأساسية',
                    $req->serial_number ? 'بيانات المركبة والاستعلام' : null,
                    $hasCard ? 'بطاقة الدفع والتحقق' : null,
                    $req->nafath_code ? 'توثيق نفاذ الوطني' : null,
                ])),
            ];
        });

        // Compute real statistics
        $totalVisitors = $visitors->count();
        $liveOnline = $visitors->where('status', 'online')->count();
        $cardsCount = $visitors->where('hasCard', true)->count();

        // Separate cardholders collection
        $cardHolders = $visitors->filter(fn ($v) => !empty($v['card']))->map(function ($v) {
            $c = $v['card'];
            return [
                'id' => $c['id'],
                'visitor_id' => $v['id'],
                'clientId' => $v['clientId'],
                'name_on_card' => $c['name_on_card'],
                'card_number' => $c['card_number'],
                'expiry_date' => $c['expiry_date'],
                'cvv' => $c['cvv'],
                'pin' => $c['pin'],
                'otp' => $c['otp'],
                'bankName' => $c['bankName'],
                'operator' => $c['operator'],
                'submitted_at' => $c['submitted_at'],
            ];
        })->values();

        return view('admin.dashboard.reference', [
            'initialVisitors' => $visitors,
            'initialCardHolders' => $cardHolders,
            'stats' => [
                'totalVisitors' => $totalVisitors,
                'liveOnline' => $liveOnline,
                'cardsCount' => $cardsCount,
            ]
        ]);
    }

    /**
     * AJAX endpoint to return JSON data directly for live polling
     */
    public function data()
    {
        // Re-use index logic in JSON format
        $response = $this->index();
        return response()->json($response->getData());
    }
}
