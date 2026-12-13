<?php

namespace App\Http\Middleware;

use App\Domains\Admin\Services\DashboardStatsService;
use App\Events\ClientUpdated;
use App\Events\StatsUpdated;
use App\Models\Client;
use Closure;
use Illuminate\Http\Request;

/**
 * تتبع نشاط العميل في خطوات التسجيل (Steps flow)
 * يحدّث last_activity في الـ DB كل 10 ثوانٍ ويبث الحدث مباشرة للداشبورد
 */
class TrackClientActivity
{
    private const THROTTLE_SECONDS = 10;

    public function handle(Request $request, Closure $next)
    {
        // استخراج معرف العميل من route parameters
        $clientId = $request->route('id') ?? $request->input('client_id');

        if ($clientId) {
            $cacheKey = 'last_activity_touch_' . $clientId;
            $lastTouch = session($cacheKey);

            // تحديث كل 10 ثوانٍ + بث مباشر للداشبورد
            if (!$lastTouch || abs(now()->diffInSeconds($lastTouch)) >= self::THROTTLE_SECONDS) {
                Client::where('id', $clientId)->update(['last_activity' => now()]);
                session()->put($cacheKey, now());

                // بث مباشر — raw query لا يُفعّل Observer، لذا نبث يدوياً
                app(DashboardStatsService::class)->flush();
                \App\Support\LiveBroadcast::send(new ClientUpdated((int) $clientId));
                \App\Support\LiveBroadcast::send(new StatsUpdated());
            }
        }

        return $next($request);
    }
}
