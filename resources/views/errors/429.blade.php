<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Too Many Requests') }}</title>
    <style>
        body {
            display: grid;
            min-height: 100vh;
            margin: 0;
            place-items: center;
            background: #f7f9fb;
            color: #25333d;
            font-family: Arial, sans-serif;
        }

        main {
            width: min(90%, 520px);
            padding: 32px;
            border: 1px solid #e4e9ed;
            border-radius: 12px;
            background: #ffffff;
            text-align: center;
        }

        h1 {
            margin: 0 0 12px;
            color: #146394;
            font-size: 32px;
        }

        a {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 16px;
            border-radius: 6px;
            background: #146394;
            color: #ffffff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <main>
        <h1>429</h1>
        <p>{{ $message ?? __('Too Many Requests') }}</p>
        <p>
            {{ app()->getLocale() === 'ar' ? 'يرجى المحاولة بعد' : 'Please try again in' }}
            {{ $retry_after ?? 60 }}
            {{ app()->getLocale() === 'ar' ? 'ثانية.' : 'seconds.' }}
        </p>
        <a href="{{ route('customer.policies') }}">
            {{ app()->getLocale() === 'ar' ? 'العودة إلى الاستعلام' : 'Return to policy lookup' }}
        </a>
    </main>
</body>
</html>
