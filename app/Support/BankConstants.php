<?php

namespace App\Support;

class BankConstants
{
    /**
     * ثوابت البنوك السعودية وألوانها ومسارات أصولها المستقرة
     */
    public const SAUDI_BANKS = [
        'rajhi' => [
            'name_ar'   => 'مصرف الراجحي',
            'name_en'   => 'Al Rajhi Bank',
            'bg_color'  => '#002B7F',
            'color'     => '#ffffff',
            'logo_path' => 'assets/banks/rajhi.png',
        ],
        'snb' => [
            'name_ar'   => 'البنك الأهلي السعودي',
            'name_en'   => 'Saudi National Bank',
            'bg_color'  => '#005930',
            'color'     => '#ffffff',
            'logo_path' => 'assets/banks/snb.png',
        ],
        'riyad' => [
            'name_ar'   => 'بنك الرياض',
            'name_en'   => 'Riyad Bank',
            'bg_color'  => '#154273',
            'color'     => '#ffffff',
            'logo_path' => 'assets/banks/riyad.png',
        ],
        'alinma' => [
            'name_ar'   => 'مصرف الإنماء',
            'name_en'   => 'Alinma Bank',
            'bg_color'  => '#732228',
            'color'     => '#ffffff',
            'logo_path' => 'assets/banks/alinma.png',
        ],
        'albilad' => [
            'name_ar'   => 'بنك البلاد',
            'name_en'   => 'Bank Albilad',
            'bg_color'  => '#93272C',
            'color'     => '#ffffff',
            'logo_path' => 'assets/banks/albilad.png',
        ],
        'jazira' => [
            'name_ar'   => 'بنك الجزيرة',
            'name_en'   => 'Bank AlJazira',
            'bg_color'  => '#004B87',
            'color'     => '#ffffff',
            'logo_path' => 'assets/banks/jazira.png',
        ],
        'anb' => [
            'name_ar'   => 'البنك العربي الوطني',
            'name_en'   => 'Arab National Bank',
            'bg_color'  => '#006B3F',
            'color'     => '#ffffff',
            'logo_path' => 'assets/banks/anb.png',
        ],
        'bsf' => [
            'name_ar'   => 'البنك السعودي الفرنسي',
            'name_en'   => 'Banque Saudi Fransi',
            'bg_color'  => '#002855',
            'color'     => '#ffffff',
            'logo_path' => 'assets/banks/bsf.png',
        ],
        'sab' => [
            'name_ar'   => 'البنك الأول (ساب)',
            'name_en'   => 'SAB',
            'bg_color'  => '#D40511',
            'color'     => '#ffffff',
            'logo_path' => 'assets/banks/sab.png',
        ],
        'saib' => [
            'name_ar'   => 'البنك السعودي للاستثمار',
            'name_en'   => 'SAIB',
            'bg_color'  => '#113355',
            'color'     => '#ffffff',
            'logo_path' => 'assets/banks/saib.png',
        ],
    ];

    /**
     * بادئات بطاقات مدى (Mada BINs)
     */
    public const MADA_BINS = [
        // الراجحي
        '458838' => 'rajhi', '484783' => 'rajhi', '462220' => 'rajhi', '417633' => 'rajhi',
        // الأهلي
        '588845' => 'snb', '407644' => 'snb', '446393' => 'snb', '428671' => 'snb',
        // الرياض
        '403024' => 'riyad', '440647' => 'riyad', '440795' => 'riyad',
        // الإنماء
        '445564' => 'alinma', '422817' => 'alinma', '422818' => 'alinma',
        // البلاد
        '458456' => 'albilad', '409201' => 'albilad',
        // الجزيرة
        '440533' => 'jazira', '468540' => 'jazira',
        // العربي الوطني
        '412565' => 'anb', '428331' => 'anb',
        // الفرنسي
        '457865' => 'bsf', '401757' => 'bsf',
        // ساب
        '410621' => 'sab', '432328' => 'sab',
        // الاستثمار
        '400812' => 'saib',
    ];

    /**
     * التعرف على البنك من رقم البطاقة
     *
     * @param string|null 
     * @return array|null
     */
    public static function resolveBank(?string $cardNumber): ?array
    {
        if (empty($cardNumber)) {
            return null;
        }

        $cleaned = preg_replace('/\D/', '', $cardNumber);
        $bin = substr($cleaned, 0, 6);

        if (isset(self::MADA_BINS[$bin])) {
            $bankKey = self::MADA_BINS[$bin];
            $bank = self::SAUDI_BANKS[$bankKey];
            $bank['key'] = $bankKey;
            $bank['logo_url'] = function_exists('asset') ? asset($bank['logo_path']) : '/' . $bank['logo_path'];
            return $bank;
        }

        return null;
    }

    /**
     * التعرف على شبكة الدفع (مدى / فيزا / ماستركارد)
     *
     * @param string|null $cardNumber
     * @return array
     */
    public static function resolveCardBrand(?string $cardNumber): array
    {
        $cleaned = preg_replace('/\D/', '', (string) $cardNumber);
        $bin = substr($cleaned, 0, 6);

        if (isset(self::MADA_BINS[$bin])) {
            return [
                'brand'    => 'mada',
                'name'     => 'مدى',
                'logo_url' => function_exists('asset') ? asset('assets/cards/mada.png') : '/assets/cards/mada.png',
            ];
        }

        if (str_starts_with($cleaned, '4')) {
            return [
                'brand'    => 'visa',
                'name'     => 'Visa',
                'logo_url' => function_exists('asset') ? asset('assets/cards/visa.png') : '/assets/cards/visa.png',
            ];
        }

        if (preg_match('/^(5[1-5]|2[2-7])/', $cleaned)) {
            return [
                'brand'    => 'mastercard',
                'name'     => 'MasterCard',
                'logo_url' => function_exists('asset') ? asset('assets/cards/mastercard.png') : '/assets/cards/mastercard.png',
            ];
        }

        return [
            'brand'    => 'unknown',
            'name'     => 'Unknown',
            'logo_url' => function_exists('asset') ? asset('assets/cards/default.png') : '/assets/cards/default.png',
        ];
    }
}
