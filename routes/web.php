<?php

use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Storefront Catalog
Route::get('/', [StoreController::class, 'index'])->name('store.index');

// Single Product Landing Page (Facebook Ads)
Route::get('/p/{slug}', [StoreController::class, 'product'])->name('product.show');
Route::post('/p/{slug}/checkout', [StoreController::class, 'checkout'])
    ->name('product.checkout')
    ->middleware('throttle:5,1'); // 5 orders/min per IP

// Order Tracking & Receipt Upload
Route::get('/track/{code?}', [StoreController::class, 'track'])->name('order.track');
Route::post('/track/{code}/receipt', [StoreController::class, 'uploadReceipt'])
    ->name('order.receipt.upload')
    ->middleware('throttle:3,1'); // 3 uploads/min per IP

// Language Switcher (French, Arabic, Tunisian, English)
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['fr', 'ar', 'tn', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

// SEO Sitemap XML
Route::get('/sitemap.xml', [StoreController::class, 'sitemap'])->name('sitemap');

// Public Storage File Delivery Fallback for Shared Hosting
Route::get('/storage/{path}', function (string $path) {
    if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
        abort(404);
    }
    return \Illuminate\Support\Facades\Storage::disk('public')->response($path);
})->where('path', '.*')->name('storage.local');
