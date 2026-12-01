<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Admin Login Controller
 *
 * Handles super admin authentication with CAPTCHA verification
 */
class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle admin login request
     *
     * @return RedirectResponse
     */
    public function login(Request $request)
    {
        // Validate basic fields
        $rules = [
            'email' => 'required|email',
            'password' => 'required|min:6',
            'captcha_code' => 'required|string|max:6',
            'captcha_token' => 'required|string',
        ];

        if (config('services.recaptcha.enabled')) {
            $rules['g-recaptcha-response'] = 'required|string|max:4096';
        }

        $request->validate($rules, [
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
            'captcha_code.required' => 'رمز التحقق مطلوب',
            'captcha_token.required' => 'رمز التحقق غير صالح',
            'g-recaptcha-response.required' => 'يرجى إكمال التحقق الأمني',
            'g-recaptcha-response.string' => 'رمز التحقق الأمني غير صالح',
            'g-recaptcha-response.max' => 'رمز التحقق الأمني غير صالح',
        ]);

        // Get CAPTCHA from session
        $sessionCode = session('captcha_code');
        $sessionToken = session('captcha_token');
        $expiresAt = session('captcha_expires_at');

        // Get request inputs
        $captchaToken = $request->input('captcha_token');
        $captchaCode = $request->input('captcha_code');

        // Check if CAPTCHA exists and not expired
        if (! $sessionCode || ! $sessionToken || ! $expiresAt || now()->greaterThan($expiresAt)) {
            return back()
                ->withErrors(['captcha_code' => 'انتهت صلاحية رمز التحقق. يرجى تحديث الصفحة'])
                ->withInput($request->only('email', 'remember'));
        }

        // Check token matches
        if ($sessionToken !== $captchaToken) {
            return back()
                ->withErrors(['captcha_code' => 'رمز التحقق غير صالح'])
                ->withInput($request->only('email', 'remember'));
        }

        // Check code matches (case-insensitive)
        if (strtolower($sessionCode) !== strtolower($captchaCode)) {
            return back()
                ->withErrors(['captcha_code' => 'رمز التحقق غير صحيح'])
                ->withInput($request->only('email', 'remember'));
        }

        if (config('services.recaptcha.enabled')
            && ! $this->verifyRecaptcha((string) $request->input('g-recaptcha-response'))) {
            return back()
                ->withErrors(['g-recaptcha-response' => 'تعذر التحقق من reCAPTCHA. يرجى المحاولة مرة أخرى'])
                ->withInput($request->only('email', 'remember'));
        }

        // Clear CAPTCHA from session after verification
        session()->forget(['captcha_code', 'captcha_token', 'captcha_expires_at']);

        // Attempt authentication
        $credentials = [
            ...$request->only('email', 'password'),
            'status' => 1,
            'type' => 1,
        ];

        if (Auth::guard('super_admin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirect to main dashboard (home page with insurance requests)
            return redirect()->route('super_admin.dashboard');
        }

        return back()
            ->withErrors(['credentials' => __('auth.invalid_credentials')])
            ->withInput($request->only('email', 'remember'));
    }

    private function verifyRecaptcha(string $token): bool
    {
        $secretKey = config('services.recaptcha.secret_key');
        $minimumScore = filter_var(
            config('services.recaptcha.min_score', 0.5),
            FILTER_VALIDATE_FLOAT
        );

        if (! is_string($secretKey) || $secretKey === '') {
            Log::error('Admin login reCAPTCHA is enabled without a secret key.');

            return false;
        }

        if ($minimumScore === false || $minimumScore < 0 || $minimumScore > 1) {
            Log::error('Admin login reCAPTCHA has an invalid minimum score.');

            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secretKey,
                    'response' => $token,
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('Admin login reCAPTCHA verification request failed.', [
                'exception' => $exception::class,
            ]);

            return false;
        }

        if (! $response->successful()) {
            Log::warning('Admin login reCAPTCHA verification returned an unsuccessful HTTP status.', [
                'status' => $response->status(),
            ]);

            return false;
        }

        $result = $response->json();
        $expectedHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        $hostname = is_array($result) ? ($result['hostname'] ?? null) : null;
        $score = is_array($result) ? ($result['score'] ?? null) : null;
        $isValid = is_array($result)
            && ($result['success'] ?? false) === true
            && is_numeric($score)
            && (float) $score >= $minimumScore
            && ($result['action'] ?? null) === 'admin_login'
            && is_string($expectedHost)
            && $expectedHost !== ''
            && is_string($hostname)
            && hash_equals(strtolower($expectedHost), strtolower($hostname));

        if (! $isValid) {
            Log::notice('Admin login reCAPTCHA verification was rejected.', [
                'success' => is_array($result) ? ($result['success'] ?? false) : false,
                'score' => $score,
                'action' => is_array($result) ? ($result['action'] ?? null) : null,
                'error_codes' => is_array($result) ? ($result['error-codes'] ?? []) : [],
                'hostname_matches' => is_string($hostname)
                    && is_string($expectedHost)
                    && hash_equals(strtolower($expectedHost), strtolower($hostname)),
            ]);
        }

        return $isValid;
    }

    public function logout(Request $request)
    {
        Auth::guard('super_admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('super_admin.login');
    }
}
