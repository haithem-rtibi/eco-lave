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

        // Global View Composer for Store Layout
        \Illuminate\Support\Facades\View::composer('layouts.store', function ($view) {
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
            } catch (\Throwable $e) {
                // Fail silently
            }
        });
    }
}
