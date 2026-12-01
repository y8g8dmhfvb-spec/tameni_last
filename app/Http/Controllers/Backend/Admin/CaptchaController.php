<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Rules\CaptchaRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CaptchaController extends Controller
{
    /**
     * Generate CAPTCHA image
     */
    public function generate()
    {
        // Generate random code (6 characters)
        $code = $this->generateCode(6);
        
        // Store in session with token
        $token = Str::random(64);
        Session::put('captcha_code', $code);
        Session::put('captcha_token', $token);
        Session::put('captcha_expires_at', now()->addMinutes(10));
        
        // Create image
        $image = $this->createCaptchaImage($code);
        
        return response()->json([
            'data' => [
                'image' => $image,
                'token' => $token,
                'expiredInSeconds' => 600
            ],
            'errors' => null,
            'totalCount' => 0
        ]);
    }

    /**
     * Generate a session-bound CAPTCHA image for the public insurance inquiry form.
     */
    public function generateInsuranceInquiry(Request $request)
    {
        $code = $this->generateCode(4, '0123456789');

        $request->session()->put(CaptchaRule::SESSION_KEY, [
            'code' => $code,
            'expires_at' => now()->addMinutes(10)->getTimestamp(),
        ]);

        $image = $this->createCaptchaImage($code, 120, 60, false);

        return response($image, 200, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'no-store, private, max-age=0, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
    
    /**
     * Verify CAPTCHA
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verify(Request $request)
    {
        /** @var array{captcha_code: string, captcha_token: string} $validated */
        $validated = $request->validate([
            'captcha_code' => 'required|string',
            'captcha_token' => 'required|string'
        ]);
        
        $sessionCode = Session::get('captcha_code');
        $sessionToken = Session::get('captcha_token');
        $expiresAt = Session::get('captcha_expires_at');
        
        // Check if expired
        if (!$expiresAt || now()->greaterThan($expiresAt)) {
            return response()->json([
                'success' => false,
                'message' => 'انتهت صلاحية رمز التحقق'
            ], 400);
        }
        
        // Check token
        if ($sessionToken !== $validated['captcha_token']) {
            return response()->json([
                'success' => false,
                'message' => 'رمز التحقق غير صالح'
            ], 400);
        }
        
        // Check code (case-insensitive)
        if (strtolower($sessionCode) !== strtolower($validated['captcha_code'])) {
            return response()->json([
                'success' => false,
                'message' => 'رمز التحقق غير صحيح'
            ], 400);
        }
        
        // Clear session
        Session::forget(['captcha_code', 'captcha_token', 'captcha_expires_at']);
        
        return response()->json([
            'success' => true,
            'message' => 'تم التحقق بنجاح'
        ]);
    }
    
    /**
     * Generate random code
     */
    private function generateCode(int $length = 6, string $characters = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ'): string
    {
        $code = '';
        
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[random_int(0, strlen($characters) - 1)];
        }
        
        return $code;
    }
    
    /**
     * Create CAPTCHA image
     */
    private function createCaptchaImage(string $code, int $width = 200, int $height = 60, bool $asDataUri = true): string
    {
        // Create image
        $image = imagecreatetruecolor($width, $height);
        
        // Colors
        $bgColor = imagecolorallocate($image, 255, 255, 255);
        $textColor = imagecolorallocate($image, 0, 0, 0);
        $lineColor = imagecolorallocate($image, 200, 200, 200);
        
        // Fill background
        imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);
        
        // Add noise lines
        for ($i = 0; $i < 5; $i++) {
            imageline($image, rand(0, $width), rand(0, $height), rand(0, $width), rand(0, $height), $lineColor);
        }
        
        // Add text
        $fontSize = 5; // Built-in font size (1-5)
        $x = 20;
        $y = 20;
        
        // Draw each character
        $charSpacing = 25;
        for ($i = 0; $i < strlen($code); $i++) {
            imagestring($image, $fontSize, $x + ($i * $charSpacing), $y, $code[$i], $textColor);
        }
        
        // Add noise dots
        for ($i = 0; $i < 100; $i++) {
            imagesetpixel($image, rand(0, $width), rand(0, $height), $lineColor);
        }
        
        // Convert to base64
        ob_start();
        imagejpeg($image, null, 90);
        $imageData = ob_get_clean();
        imagedestroy($image);

        if ($imageData === false) {
            throw new \RuntimeException('Unable to generate CAPTCHA image.');
        }

        return $asDataUri
            ? 'data:image/jpeg;base64,' . base64_encode($imageData)
            : $imageData;
    }
}
