@php
    $turnstileEnabled = \App\Models\StoreSetting::get('cloudflare_turnstile_enabled', config('services.cloudflare.turnstile_enabled', false) ? '1' : '0') !== '0' && config('services.cloudflare.turnstile_enabled', false);
    $siteKey = \App\Models\StoreSetting::get('cloudflare_turnstile_site_key') ?: config('services.cloudflare.turnstile_key');
@endphp

@if($turnstileEnabled && !empty($siteKey))
<div class="my-2 flex flex-col items-center justify-center w-full" wire:ignore>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <div class="cf-turnstile" 
         data-sitekey="{{ $siteKey }}" 
         data-action="admin-login" 
         data-callback="onAdminTurnstileSuccess"
         data-theme="light"></div>
    <script>
        function onAdminTurnstileSuccess(token) {
            if (window.Livewire && window.Livewire.find) {
                let el = document.querySelector('[wire\\:id]');
                if (el) {
                    let component = Livewire.find(el.getAttribute('wire:id'));
                    if (component) {
                        component.set('turnstileToken', token);
                    }
                }
            }
        }
    </script>
</div>
@endif
