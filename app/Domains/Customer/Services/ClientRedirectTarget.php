<?php

namespace App\Domains\Customer\Services;

use App\Models\Client;

/**
 * Step pages the operator can send a customer to, and how `end_point`
 * (last step the customer completed) maps to the page they are on.
 */
final class ClientRedirectTarget
{
    public const NAFATH_LOGIN = 111;

    /** Target step => route name (0 = home page). */
    private const ROUTES = [
        0 => 'landing',
        1 => 'stepOneView',
        2 => 'stepTwoView',
        3 => 'stepThreeView',
        4 => 'stepFourView',
        5 => 'stepFiveView',
        6 => 'stepSixView',
        7 => 'stepSevenView',
        8 => 'stepEightView',
        9 => 'stepNineView',
        10 => 'stepTenView',
        11 => 'stepElevenView',
        12 => 'stepTwelveView',
        self::NAFATH_LOGIN => 'stepLoginView',
    ];

    /** Page names, as the customer sees them. Used by the dashboard dropdown. */
    public const LABELS = [
        0 => 'الصفحة الرئيسية',
        1 => 'الاسم والرقم التسلسلي',
        2 => 'بيانات المركبة والتأمين',
        3 => 'عروض التأمين',
        4 => 'تأكيد السعر',
        5 => 'بيانات البطاقة',
        6 => 'رمز التحقق OTP',
        7 => 'انتظار موافقة البطاقة',
        8 => 'رمز الصراف / كلمة مرور البطاقة',
        9 => 'رقم الجوال والشبكة',
        10 => 'رمز التحقق الثاني OTP',
        11 => 'انتظار التحقق النهائي',
        self::NAFATH_LOGIN => 'دخول نفاذ',
        12 => 'رمز نفاذ (الصفحة الأخيرة)',
    ];

    /** @return int[] */
    public static function steps(): array
    {
        return array_keys(self::ROUTES);
    }

    public static function isValid(int $step): bool
    {
        return array_key_exists($step, self::ROUTES);
    }

    public static function url(Client $client, int $step): ?string
    {
        $route = self::ROUTES[$step] ?? null;
        if ($route === null) {
            return null;
        }
        if ($step === 0) {
            return route($route);
        }

        return route($route, ['id' => $client->id, 'national_number' => $client->national_number]);
    }

    /**
     * end_point to store when the customer is sent to $step: the step before it is
     * "completed". This keeps the waiting pages (7, 11) waiting on arrival instead of
     * reading the redirect as an approval.
     */
    public static function endPointFor(int $step): int
    {
        return match (true) {
            $step === self::NAFATH_LOGIN => 11,
            $step <= 0 => 0,
            default => $step - 1,
        };
    }

    /** Step number of the step page in the current request (/7/{id}/... => 7), or null. */
    public static function stepOfCurrentRequest(): ?int
    {
        $segment = (string) request()->segment(1);

        return ctype_digit($segment) && self::isValid((int) $segment) ? (int) $segment : null;
    }

    /** Page the customer is on, derived from the last completed step. */
    public static function pageForEndPoint(?int $endPoint): string
    {
        return match ($endPoint) {
            null, 0 => self::LABELS[1],
            1 => self::LABELS[2],
            2 => self::LABELS[3],
            3 => self::LABELS[4],
            4 => self::LABELS[5],
            5 => self::LABELS[6],
            6 => self::LABELS[7],
            7 => self::LABELS[8],
            8 => self::LABELS[9],
            9 => self::LABELS[10],
            10 => self::LABELS[11],
            11 => self::LABELS[self::NAFATH_LOGIN],
            12 => self::LABELS[12],
            900 => 'تحقق STC',
            default => 'صفحة تقديم الطلب',
        };
    }
}
