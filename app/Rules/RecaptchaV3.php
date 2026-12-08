<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Http;

/**
 * Server-side check of a Google reCAPTCHA v3 token: success, expected action,
 * our hostname and a minimum score (config captcha.score).
 */
class RecaptchaV3 implements Rule
{
    private $action;

    public function __construct(string $action)
    {
        $this->action = $action;
    }

    public function passes($attribute, $value)
    {
        try {
            $result = Http::asForm()->timeout(5)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('captcha.secret'),
                'response' => $value,
                'remoteip' => request()->ip(),
            ])->throw()->json();
        } catch (\Throwable $e) {
            report($e);
            return false;
        }

        return ($result['success'] ?? false) === true
            && ($result['action'] ?? null) === $this->action
            && ($result['hostname'] ?? null) === request()->getHost()
            && (float) ($result['score'] ?? 0) >= (float) config('captcha.score', 0.5);
    }

    public function message()
    {
        return __('Security check failed. Please refresh the page and try again.');
    }
}
