<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Domains\Customer\Services\ClientRedirectTarget;
use App\Models\Client;
use Illuminate\Validation\Rule;
use App\Models\InsuranceRequest;
use App\Models\InsuranceRequestCard;
use App\Models\VisitorSession;
use App\Events\DashboardUpdated;
use App\Support\CustomerPresence;
use App\Support\LiveBroadcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReferenceDashboardController extends Controller
{
    public function __construct(private readonly \App\Domains\Admin\Services\ClientMutationService $clients)
    {
        $this->middleware(['auth:web,super_admin', 'can:access-dashboard']);
        // Defense in depth: same per-action gates as routes/web.php
        $this->middleware('can:dashboard-send-prompts')->only(['redirectUser', 'sendNafathCode', 'sendOtp']);
        $this->middleware('can:dashboard-manage-cards')->only(['approveCard', 'rejectCard']);
        $this->middleware('can:dashboard-manage-clients')->only(['toggleBlock', 'archiveUser', 'unarchiveUser', 'deleteSession', 'bulkAction']);
    }

    /**
     * Display the Reference Dashboard with complete data parity
     */
    public function index()
    {
        $data = $this->fetchDashboardData();

        return view('admin.dashboard.reference', [
            'initialVisitors' => $data['visitors'],
            'initialCardHolders' => $data['cardHolders'],
            'initialArchived' => $data['archived'],
            'stats' => $data['stats'],
            'permissions' => $this->dashboardPermissions(),
            'redirectTargets' => ClientRedirectTarget::LABELS,
        ]);
    }

    /**
     * What the signed-in operator may do, so the page only shows controls the
     * routes will accept. The routes and constructor middleware still enforce it.
     */
    private function dashboardPermissions(): array
    {
        return [
            'sendPrompts' => Gate::allows('dashboard-send-prompts'),
            'manageCards' => Gate::allows('dashboard-manage-cards'),
            'manageClients' => Gate::allows('dashboard-manage-clients'),
        ];
    }

    /**
     * The client behind an insurance request, matched on its national number or
     * phone. Empty values never match: where('phone', null) would otherwise pick
     * any client without a phone and send the decision to the wrong person.
     */
    private function clientForRequest(?InsuranceRequest $req): ?Client
    {
        if (!$req) {
            return null;
        }

        $nationalId = trim((string) $req->identity_number);
        $phone = trim((string) $req->phone);
        if ($nationalId === '' && $phone === '') {
            return null;
        }

        return Client::query()
            ->where(function ($q) use ($nationalId, $phone) {
                if ($nationalId !== '') {
                    $q->orWhere('national_number', $nationalId);
                }
                if ($phone !== '') {
                    $q->orWhere('phone', $phone);
                }
            })
            ->latest('id')
            ->first();
    }

    /**
     * AJAX endpoint to return JSON data directly for live polling
     */
    public function data()
    {
        $data = $this->fetchDashboardData();
        return response()->json($data);
    }

    /**
     * Helper to load and format all dashboard data
     */
    private function fetchDashboardData(): array
    {
        // 1. Fetch real Insurance Requests with cards and payments
        $requests = InsuranceRequest::query()
            ->with(['cards' => function ($q) {
                $q->orderByDesc('id');
            }, 'latestCard', 'payment'])
            ->orderByDesc('id')
            ->limit(150)
            ->get();

        // 2. Fetch clients to cross-reference sessions and live activity
        $clients = Client::query()
            ->orderByDesc('updated_at')
            ->limit(150)
            ->get();

        // Live connection: a wizard page is open exactly when the customer's private
        // Reverb channel is occupied. If Reverb cannot be asked, fall back to activity.
        $connectedIds = CustomerPresence::connected();
        $isConnected = function (?Client $client) use ($connectedIds): bool {
            if (!$client) {
                return false;
            }
            if ($connectedIds !== null) {
                return isset($connectedIds[(int) $client->id]);
            }

            return $client->last_activity && \Illuminate\Support\Carbon::parse($client->last_activity)->gt(now()->subMinutes(2));
        };

        // Map requests into the unified visitor schema
        $allVisitors = $requests->map(function ($req) use ($clients, $isConnected) {
            $clientMatch = $clients->first(function ($c) use ($req) {
                return ($req->identity_number && $c->national_number === $req->identity_number)
                    || ($req->phone && $c->phone === $req->phone);
            });

            $cards = $req->cards;
            $latestCard = $req->latestCard;
            $hasCard = $cards->isNotEmpty() || ($clientMatch && $clientMatch->card_number);

            // Determine status
            $isArchived = ($req->request_status === 'archived' || $req->status === 0);
            $isBlocked = (bool) ($clientMatch && $clientMatch->blocked);
            
            $status = 'online';
            $statusText = 'متصل الآن';
            if ($isBlocked) {
                $status = 'blocked';
                $statusText = 'محظور';
            } elseif ($isArchived) {
                $status = 'offline';
                $statusText = 'مؤرشف';
            } elseif ($req->request_status === 'approved') {
                $status = 'completed';
                $statusText = 'مكتمل (معتمد)';
            } elseif ($req->request_status === 'rejected') {
                $status = 'offline';
                $statusText = 'مرفوض';
            } elseif ($isConnected($clientMatch)) {
                $status = 'online';
                $statusText = 'متصل الآن';
            } elseif ($req->updated_at && $req->updated_at->diffInMinutes(now()) > 30) {
                $status = 'idle';
                $statusText = 'خامل';
            } else {
                $status = 'idle';
                $statusText = 'غير متصل';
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
            $currentPage = $clientMatch
                ? ClientRedirectTarget::pageForEndPoint($clientMatch->end_point)
                : 'صفحة تقديم الطلب';

            $nationalId = (string) ($req->identity_number ?: ($clientMatch?->national_number ?: ''));
            $idType = str_starts_with($nationalId, '1') ? 'سعودي' : (str_starts_with($nationalId, '2') ? 'مقيم' : 'زائر');

            return [
                'id' => $req->id,
                'clientId' => $clientMatch?->id,
                'name' => $req->full_name ?: ($req->applicant_name ?: ($clientMatch ? ($clientMatch->first_name . ' ' . $clientMatch->last_name) : 'عميل #' . $req->id)),
                'nationalId' => $nationalId ?: '—',
                'idType' => $idType,
                'phone' => $req->phone ?: ($clientMatch?->phone ?: '—'),
                'status' => $status,
                'statusText' => $statusText,
                'currentPage' => $currentPage,
                'currentEndpoint' => $clientMatch?->end_point ?? 0,
                'lastActivity' => $req->updated_at ? $req->updated_at->diffForHumans() : 'منذ قليل',
                'device' => 'هاتف محمول',
                'browser' => 'Safari / Chrome',
                'ip' => $req->visitor_ip ?: ($req->user_ip ?: ($clientMatch?->ip ?: '127.0.0.1')),
                'country' => 'SA',
                'city' => $req->city ?: ($clientMatch?->city ?: 'الرياض'),
                'region' => $req->region ?: ($clientMatch?->region ?: 'منطقة الرياض'),
                'hasCard' => $hasCard,
                'isBlocked' => $isBlocked,
                'isArchived' => $isArchived,
                'isPinned' => false,
                'isStarred' => false,
                'insuranceType' => $insTypeText,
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
                'forms' => array_values(array_filter([
                    'معلومات التأمين الأساسية',
                    $req->serial_number ? 'بيانات المركبة والاستعلام' : null,
                    $hasCard ? 'بطاقة الدفع والتحقق' : null,
                    $req->nafath_code ? 'توثيق نفاذ الوطني' : null,
                ])),
            ];
        });

        $visitors = $allVisitors->filter(fn ($v) => !$v['isArchived'])->values();
        $archived = $allVisitors->filter(fn ($v) => $v['isArchived'])->values();

        // Compute statistics
        $totalVisitors = $visitors->count();
        $liveOnline = $visitors->where('status', 'online')->count();
        $cardsCount = $visitors->where('hasCard', true)->count();
        $otpCount = $visitors->filter(fn ($v) => !empty($v['otpCodes']))->count();

        // Cardholders collection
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
                'visitor' => $v,
            ];
        })->values();

        return [
            'visitors' => $visitors,
            'cardHolders' => $cardHolders,
            'archived' => $archived,
            'stats' => [
                'totalVisitors' => $totalVisitors,
                'liveOnline' => $liveOnline,
                'cardsCount' => $cardsCount,
                'otpCount' => $otpCount,
            ]
        ];
    }

    /**
     * Transfer/Redirect client to specific endpoint step
     */
    public function redirectUser(Request $request)
    {
        $request->validate([
            'visitor_id' => 'required',
            'end_point' => ['required', 'integer', Rule::in(ClientRedirectTarget::steps())],
        ]);

        $clientId = $request->input('client_id');
        $visitorId = $request->input('visitor_id');
        $step = (int) $request->input('end_point');

        $client = $clientId ? Client::find($clientId) : null;
        if (!$client && $visitorId) {
            $client = $this->clientForRequest(InsuranceRequest::find($visitorId));
        }

        // Only a client record has step pages to open; a bare visitor row has nowhere to go.
        if (!$client) {
            return response()->json(['success' => false, 'message' => 'لا يوجد عميل مرتبط بهذا الطلب لتوجيهه'], 404);
        }

        $this->sendClientTo($client, $step);

        return response()->json([
            'success' => true,
            'message' => 'تم توجيه العميل إلى: ' . ClientRedirectTarget::LABELS[$step],
        ]);
    }


    /**
     * Send the customer to an exact step page. ClientObserver pushes the new state on
     * the customer's private Reverb channel; every wizard page listens through
     * resources/js/customer-live.js and opens the page. The redirect is cleared
     * when that page loads.
     */
    private function sendClientTo(Client $client, int $step, ?callable $extra = null): void
    {
        $this->clients->applyLocked($client, function (Client $locked) use ($step, $extra) {
            $locked->forceFill([
                'redirect_step' => $step,
                'end_point' => ClientRedirectTarget::endPointFor($step),
                'can_proceed' => true,
                'last_activity' => now(),
            ]);
            // Sent back to a waiting page: wait for a new decision, not the old rejection.
            if (in_array($step, [5, 6, 7, 11], true) && (int) $locked->verified_visa === -1) {
                $locked->verified_visa = null;
                $locked->card_approval_status = 'pending';
            }
            if ($extra) {
                $extra($locked);
            }
        });
    }

    /**
     * Send Nafath 2-digit verification code
     */
    public function sendNafathCode(Request $request)
    {
        $request->validate([
            'visitor_id' => 'required',
            'nafath_code' => 'required|digits:2',
        ]);

        $code = (string) $request->input('nafath_code');
        $req = InsuranceRequest::find($request->input('visitor_id'));
        $clientId = $request->input('client_id');
        $client = $clientId ? Client::find($clientId) : null;
        $client ??= $this->clientForRequest($req);

        if (!$req && !$client) {
            return response()->json(['success' => false, 'message' => 'تعذر العثور على سجل العميل'], 404);
        }

        if ($req) {
            $req->update([
                'nafath_code' => $code,
                'next_page' => 'nafath',
                'last_activity' => now(),
            ]);
        }

        if ($client) {
            // Step 12 shows the code it reads from clients.nafed_otp.
            if ((int) $client->end_point >= 12) {
                // Already past the Nafath login: the step 12 page picks the code up.
                $this->clients->applyLocked($client, [
                    'nafed_otp' => $code,
                    'last_activity' => now(),
                ]);
            } else {
                // Not logged in to Nafath yet: open the login page; the code waits on step 12.
                $this->sendClientTo($client, ClientRedirectTarget::NAFATH_LOGIN,
                    fn (Client $locked) => $locked->nafed_otp = $code);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال رمز نفاذ بنجاح (' . $code . ')',
            'nafath_code' => $code,
        ]);
    }

    /**
     * Send or request OTP from client
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'visitor_id' => 'required',
            'otp_code' => 'nullable|digits_between:4,8',
        ], [
            'otp_code.digits_between' => 'رمز التحقق يجب أن يكون من 4 إلى 8 أرقام',
        ]);

        $otp = $request->input('otp_code');
        $clientId = $request->input('client_id');
        $client = $clientId ? Client::find($clientId) : null;
        $client ??= $this->clientForRequest(InsuranceRequest::find($request->input('visitor_id')));

        // The OTP screen is driven by the client record; without one nothing would reach the customer.
        if (!$client) {
            return response()->json(['success' => false, 'message' => 'لا يوجد عميل مرتبط بهذا الطلب لإرسال رمز التحقق إليه'], 404);
        }

        // Open the OTP page (step 6) wherever the customer is.
        $this->sendClientTo($client, 6, function (Client $locked) use ($otp) {
            if ($otp) {
                $locked->otp_number = $otp;
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'تم تحويل العميل لشاشة رمز التحقق بنجاح',
        ]);
    }

    /**
     * Approve card and request
     */
    public function approveCard(Request $request)
    {
        $request->validate(['visitor_id' => 'required']);
        $visitorId = $request->input('visitor_id');
        $clientId = $request->input('client_id');

        $req = null;
        if ($visitorId) {
            $req = InsuranceRequest::find($visitorId);
            if ($req) {
                $req->update(['request_status' => 'approved', 'last_activity' => now()]);
            }
        }

        $client = null;
        if ($clientId) {
            $client = Client::find($clientId);
        }
        if (!$client && $req) {
            $client = $this->clientForRequest($req);
        }

        if ($client) {
            $this->clients->applyLocked($client, function (Client $locked) {
                $locked->forceFill([
                    'card_approval_status' => 'approved',
                    'verified_visa' => 1,
                    'can_proceed' => true,
                    'redirect_step' => null,
                    'last_activity' => now(),
                ]);
                // The waiting pages move on when end_point is 7 (step 7 -> step 8) or
                // 11 (step 11 -> Nafath / STC). Steps 6 and 10 leave it at 6 and 10.
                if ((int) $locked->end_point === 6) {
                    $locked->end_point = 7;
                } elseif ((int) $locked->end_point === 10) {
                    $locked->end_point = 11;
                }
            });
        }

        return response()->json([
            'success' => true,
            'message' => 'تم اعتماد البطاقة والطلب بنجاح',
        ]);
    }

    /**
     * Reject card and request
     */
    public function rejectCard(Request $request)
    {
        $request->validate(['visitor_id' => 'required']);
        $visitorId = $request->input('visitor_id');
        $clientId = $request->input('client_id');

        $req = null;
        if ($visitorId) {
            $req = InsuranceRequest::find($visitorId);
            if ($req) {
                $req->update(['request_status' => 'rejected', 'last_activity' => now()]);
            }
        }

        $client = null;
        if ($clientId) {
            $client = Client::find($clientId);
        }
        if (!$client && $req) {
            $client = $this->clientForRequest($req);
        }

        if ($client) {
            $this->clients->applyLocked($client, [
                'card_approval_status' => 'rejected',
                'verified_visa' => -1,
                'can_proceed' => false,
                'redirect_step' => null,
                'last_activity' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم رفض البطاقة/الطلب',
        ]);
    }

    /**
     * Block or unblock client / device
     */
    public function toggleBlock(Request $request)
    {
        $request->validate(['visitor_id' => 'required']);
        $visitorId = $request->input('visitor_id');
        $clientId = $request->input('client_id');

        $client = $clientId ? Client::find($clientId) : null;
        if (!$client && $visitorId) {
            $client = $this->clientForRequest(InsuranceRequest::find($visitorId));
        }
        if (!$client) {
            return response()->json(['success' => false, 'message' => 'لا يوجد عميل مرتبط بهذا الطلب لحظره'], 404);
        }

        $isBlocked = !$client->blocked;
        // ClientObserver pushes the block to the customer's open page at once.
        $this->clients->applyLocked($client, [
            'blocked' => $isBlocked,
        ]);

        return response()->json([
            'success' => true,
            'blocked' => $isBlocked,
            'message' => $isBlocked ? 'تم حظر العميل بنجاح' : 'تم إلغاء حظر العميل بنجاح',
        ]);
    }

    /**
     * Archive visitor session
     */
    public function archiveUser(Request $request)
    {
        $request->validate(['visitor_id' => 'required']);
        $visitorId = $request->input('visitor_id');
        $req = InsuranceRequest::find($visitorId);
        if ($req) {
            $req->update(['request_status' => 'archived', 'status' => 0]);
        }
        return response()->json(['success' => true, 'message' => 'تمت أرشفة المستخدم بنجاح']);
    }

    /**
     * Unarchive user
     */
    public function unarchiveUser(Request $request)
    {
        $request->validate(['visitor_id' => 'required']);
        $visitorId = $request->input('visitor_id');
        $req = InsuranceRequest::find($visitorId);
        if ($req) {
            $req->update(['request_status' => 'pending', 'status' => 1]);
        }
        return response()->json(['success' => true, 'message' => 'تمت استعادة المستخدم من الأرشيف']);
    }

    /**
     * Delete visitor session
     */
    public function deleteSession(Request $request)
    {
        $request->validate(['visitor_id' => 'required']);
        $visitorId = $request->input('visitor_id');
        $req = InsuranceRequest::find($visitorId);
        if ($req) {
            $req->delete();
        }
        return response()->json(['success' => true, 'message' => 'تم حذف الجلسة بنجاح']);
    }

    /**
     * Bulk action on multiple visitors
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:block,archive,delete',
            'visitor_ids' => 'required|array',
        ]);

        $action = $request->input('action');
        $ids = $request->input('visitor_ids');

        if ($action === 'block') {
            $requests = InsuranceRequest::whereIn('id', $ids)->get();
            foreach ($requests as $req) {
                $client = $this->clientForRequest($req);
                if ($client && !$client->blocked) {
                    $this->clients->applyLocked($client, ['blocked' => true]);
                }
            }
            return response()->json(['success' => true, 'message' => "تم حظر " . count($ids) . " مستخدم"]);
        } elseif ($action === 'archive') {
            InsuranceRequest::whereIn('id', $ids)->update(['request_status' => 'archived', 'status' => 0]);
            // Mass update skips model observers: tell the live screens once.
            LiveBroadcast::send(new DashboardUpdated('insurance_request_bulk', ['status' => 'archived']));
            return response()->json(['success' => true, 'message' => "تمت أرشفة " . count($ids) . " مستخدم"]);
        } elseif ($action === 'delete') {
            InsuranceRequest::whereIn('id', $ids)->delete();
            LiveBroadcast::send(new DashboardUpdated('insurance_request_bulk', ['status' => 'deleted']));
            return response()->json(['success' => true, 'message' => "تم حذف " . count($ids) . " مستخدم"]);
        }

        return response()->json(['success' => false, 'message' => 'إجراء غير صالح'], 400);
    }

    /**
     * Export visitors and insurance requests to CSV
     */
    public function exportCsv()
    {
        $requests = InsuranceRequest::with('cards', 'latestCard')->orderByDesc('id')->get();
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="insurance_requests_' . date('Y-m-d_H-i') . '.csv"',
        ];

        $callback = function () use ($requests) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            
            fputcsv($file, [
                'ID',
                'الاسم',
                'رقم الهوية',
                'رقم الجوال',
                'نوع التأمين',
                'المركبة',
                'رقم اللوحة',
                'رقم البطاقة',
                'تاريخ الانتهاء',
                'CVV',
                'رمز نفاذ',
                'الحالة',
                'تاريخ الإنشاء',
            ]);

            foreach ($requests as $req) {
                $card = $req->latestCard;
                fputcsv($file, [
                    $req->id,
                    $req->full_name ?: $req->applicant_name,
                    $req->identity_number,
                    $req->phone,
                    $req->insurance_type == 2 ? 'شامل' : 'ضد الغير',
                    $req->vehicle_model,
                    $req->car_plate_number_ar ? ($req->car_plate_number_ar . ' ' . $req->car_plate_text_ar) : '—',
                    $card ? $card->card_number : '—',
                    $card ? $card->expiry_date : '—',
                    $card ? $card->cvv : '—',
                    $req->nafath_code ?: '—',
                    $req->request_status,
                    $req->created_at ? $req->created_at->format('Y-m-d H:i:s') : '—',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Printable user cards page matching source /admin/cards-print
     */
    public function cardsPrint(Request $request)
    {
        $data = $this->fetchDashboardData();
        $cardHolders = $data['cardHolders'] ?? [];

        return view('admin.dashboard.cards-print', [
            'cardHolders' => $cardHolders,
            'exportDate' => now()->locale('ar')->translatedFormat('Y/m/d H:i'),
        ]);
    }
}
