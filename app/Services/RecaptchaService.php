<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecaptchaService
{
    private $secretKey;

    public function __construct()
    {
        $this->secretKey = config('services.recaptcha.secret_key');
    }

    /**
     * Verify reCAPTCHA response
     *
     * @param string $recaptchaResponse
     * @param string $userIp
     * @return bool
     */
    public function verify($recaptchaResponse, $userIp = null)
    {
        if (empty($recaptchaResponse)) {
            return false;
        }

        try {
            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $this->secretKey,
                'response' => $recaptchaResponse,
                'remoteip' => $userIp ?? request()->ip(),
            ]);

            $body = $response->json();

            return isset($body['success']) && $body['success'] === true;
        } catch (\Exception $e) {
            // Log error but don't break the flow
            Log::error('reCAPTCHA verification failed: ' . $e->getMessage());
            return false;
        }
    }
}
