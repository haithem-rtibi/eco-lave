<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PwaController extends Controller
{
    /**
     * Generate dynamic Web App Manifest
     */
    public function manifest(): JsonResponse
    {
        $enabled = StoreSetting::get('pwa_enabled', '1') !== '0';
        $storeName = StoreSetting::get('pwa_name', StoreSetting::get('store_name', 'Spons Store'));
        $shortName = StoreSetting::get('pwa_short_name', 'Spons');
        $description = StoreSetting::get('pwa_description', StoreSetting::get('store_tagline', 'Boutique en ligne en Tunisie'));
        $themeColor = StoreSetting::get('pwa_theme_color', StoreSetting::get('primary_color', '#059669'));
        $bgColor = StoreSetting::get('pwa_background_color', '#ffffff');
        $customIcon = StoreSetting::get('pwa_icon');

        $icons = [];

        if (!empty($customIcon) && is_string($customIcon)) {
            // Sanitize custom icon path against traversal
            $safePath = ltrim(str_replace(['../', '..\\'], '', $customIcon), '/');
            $icons[] = [
                'src' => asset('storage/' . $safePath),
                'sizes' => '512x512',
                'type' => 'image/png',
                'purpose' => 'any maskable',
            ];
        }

        $icons[] = [
            'src' => asset('icons/icon-192.png'),
            'sizes' => '192x192',
            'type' => 'image/png',
            'purpose' => 'any maskable',
        ];

        $icons[] = [
            'src' => asset('icons/icon-512.png'),
            'sizes' => '512x512',
            'type' => 'image/png',
            'purpose' => 'any maskable',
        ];

        $manifest = [
            'name' => strip_tags($storeName ?: 'Spons Store'),
            'short_name' => strip_tags($shortName ?: 'Spons'),
            'description' => strip_tags($description ?: 'Boutique en ligne en Tunisie'),
            'start_url' => url('/') . '?source=pwa',
            'scope' => url('/'),
            'display' => 'standalone',
            'background_color' => $bgColor ?: '#ffffff',
            'theme_color' => $themeColor ?: '#059669',
            'orientation' => 'portrait-primary',
            'icons' => $icons,
            'categories' => ['shopping', 'ecommerce'],
            'lang' => app()->getLocale() ?: 'fr',
            'dir' => in_array(app()->getLocale(), ['ar', 'tn']) ? 'rtl' : 'ltr',
        ];

        return response()->json($manifest, 200, [
            'Content-Type' => 'application/manifest+json; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
