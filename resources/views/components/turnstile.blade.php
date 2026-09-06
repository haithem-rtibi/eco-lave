@props(['action' => 'default'])

@if(config('services.cloudflare.turnstile_enabled', true))
    <div class="my-3 flex flex-col items-center justify-center">
        <!-- Cloudflare Turnstile API Script (loaded once) -->
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        
        <div class="cf-turnstile" 
             data-sitekey="{{ config('services.cloudflare.turnstile_key') }}" 
             data-action="{{ $action }}"
             data-theme="light"></div>

        @error('cf-turnstile-response')
            <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p>
        @enderror
    </div>
@endif
