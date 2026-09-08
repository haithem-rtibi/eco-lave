<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'production' || request()->isSecure() || request()->header('x-forwarded-proto') === 'https') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Dynamic Timezone Setup (Tunisia Africa/Tunis by default)
        try {
            $timezone = \App\Models\StoreSetting::get('timezone', config('app.timezone', 'Africa/Tunis'));
            if (!empty($timezone)) {
                date_default_timezone_set($timezone);
                config(['app.timezone' => $timezone]);
            }
        } catch (\Throwable $e) {
            // Ignore during early migrations / bootstrap
        }

        // Global View Composer for Store Layout & Views
        \Illuminate\Support\Facades\View::composer(['layouts.store', 'store.*'], function ($view) {
            try {
                if (!isset($view->primaryColor)) {
                    $view->with('primaryColor', \App\Models\StoreSetting::get('primary_color', '#059669'));
                }
                if (!isset($view->storeName)) {
                    $view->with('storeName', \App\Models\StoreSetting::get('store_name', 'Spons Store'));
                }
                if (!isset($view->whatsapp)) {
                    $view->with('whatsapp', \App\Models\StoreSetting::get('whatsapp_number', '21629888999'));
                }

                // PWA Configuration
                $pwaIcon = \App\Models\StoreSetting::get('pwa_icon');
                $pwaIconUrl = !empty($pwaIcon)
                    ? asset('storage/' . ltrim(str_replace(['../', '..\\'], '', $pwaIcon), '/'))
                    : asset('icons/icon-192.png');

                $view->with([
                    'pwaEnabled' => \App\Models\StoreSetting::get('pwa_enabled', '1') !== '0',
                    'pwaName' => \App\Models\StoreSetting::get('pwa_name', \App\Models\StoreSetting::get('store_name', 'Spons Store')),
                    'pwaShortName' => \App\Models\StoreSetting::get('pwa_short_name', 'Spons'),
                    'pwaThemeColor' => \App\Models\StoreSetting::get('pwa_theme_color', \App\Models\StoreSetting::get('primary_color', '#059669')),
                    'pwaIconUrl' => $pwaIconUrl,
                ]);
            } catch (\Throwable $e) {
                // Fail silently
            }
        });
    }
}
