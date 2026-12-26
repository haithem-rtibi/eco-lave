<?php

namespace App\Filament\Pages\Auth;

use App\Rules\TurnstileRule;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Validator;

class Login extends BaseLogin
{
    public ?string $turnstileToken = null;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getRememberFormComponent(),
                View::make('filament.auth.turnstile'),
            ]);
    }

    public function authenticate(): ?LoginResponse
    {
        $turnstileEnabled = ! app()->runningUnitTests()
            && \App\Models\StoreSetting::get('cloudflare_turnstile_enabled', config('services.cloudflare.turnstile_enabled', false) ? '1' : '0') !== '0'
            && config('services.cloudflare.turnstile_enabled', false)
            && filled(\App\Models\StoreSetting::get('cloudflare_turnstile_secret_key') ?: config('services.cloudflare.turnstile_secret'));

        if ($turnstileEnabled) {
            $validator = Validator::make(
                ['turnstileToken' => $this->turnstileToken],
                ['turnstileToken' => ['required', new TurnstileRule()]],
                ['turnstileToken.required' => __('Veuillez valider le test de sécurité (Cloudflare Captcha).')]
            );

            if ($validator->fails()) {
                Notification::make()
                    ->title($validator->errors()->first('turnstileToken'))
                    ->danger()
                    ->send();

                return null;
            }
        }

        return parent::authenticate();
    }
}
