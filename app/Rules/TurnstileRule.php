<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TurnstileRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $enabled = \App\Models\StoreSetting::get('cloudflare_turnstile_enabled', '1') !== '0' 
            && config('services.cloudflare.turnstile_enabled', true);

        if (app()->runningUnitTests() || ! $enabled) {
            return;
        }

        $secret = \App\Models\StoreSetting::get('cloudflare_turnstile_secret_key') 
            ?: config('services.cloudflare.turnstile_secret');

        if (blank($secret)) {
            return;
        }

        if (blank($value)) {
            $fail(__('Veuillez valider le test de sécurité (Captcha).'));
            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->connectTimeout(3)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secret,
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);

            if (! $response->successful() || ! ($response->json('success') ?? false)) {
                Log::warning('Turnstile verification failed', [
                    'ip' => request()->ip(),
                    'error_codes' => $response->json('error-codes'),
                ]);

                $fail(__('Échec de la validation de sécurité Cloudflare. Veuillez rafraîchir et réessayer.'));
            }
        } catch (\Throwable $e) {
            Log::error('Turnstile connection error: ' . $e->getMessage());
        }
    }
}
