<div class="my-2 flex flex-col items-center justify-center w-full" wire:ignore>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <div class="cf-turnstile" 
         data-sitekey="{{ config('services.cloudflare.turnstile_key') }}" 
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
