@props(['action' => 'default'])

@php
    $turnstileEnabled = \App\Models\StoreSetting::get('cloudflare_turnstile_enabled', config('services.cloudflare.turnstile_enabled', false) ? '1' : '0') !== '0' && config('services.cloudflare.turnstile_enabled', false);
    $siteKey = \App\Models\StoreSetting::get('cloudflare_turnstile_site_key') ?: config('services.cloudflare.turnstile_key');
@endphp

@if($turnstileEnabled && !empty($siteKey))
    <div class="my-3 flex flex-col items-center justify-center">
        <!-- Cloudflare Turnstile API Script (loaded once) -->
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        
        <div class="cf-turnstile" 
             data-sitekey="{{ $siteKey }}" 
             data-action="{{ $action }}"
             data-theme="light"></div>

        @error('cf-turnstile-response')
            <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p>
        @enderror
    </div>
@endif
