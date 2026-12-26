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
        $enabled = \App\Models\StoreSetting::get('cloudflare_turnstile_enabled', config('services.cloudflare.turnstile_enabled', false) ? '1' : '0') !== '0'
            && config('services.cloudflare.turnstile_enabled', false);

        if (app()->runningUnitTests() || app()->isLocal() || ! $enabled) {
            return;
        }

        $secret = \App\Models\StoreSetting::get('cloudflare_turnstile_secret_key') 
            ?: config('services.cloudflare.turnstile_secret');

        $dummySecrets = [
            '1x0000000000000000000000000000000AA',
            '2x0000000000000000000000000000000AA',
            '3x0000000000000000000000000000000AA',
        ];

        if (blank($secret) || in_array($secret, $dummySecrets, true)) {
            Log::critical('Turnstile is enabled in production with a missing or test secret key.');
            $fail(__('La vérification de sécurité est temporairement indisponible. Veuillez réessayer plus tard.'));
            return;
        }

        if (blank($value)) {
            $fail(__('Veuillez valider la vérification de sécurité Cloudflare.'));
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
            $fail(__('Impossible de vérifier la sécurité Cloudflare pour le moment. Veuillez réessayer.'));
        }
    }
}
