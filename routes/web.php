<?php

use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Storefront Catalog
Route::get('/', [StoreController::class, 'index'])->name('store.index');

// Categories Pages (SEO-Friendly)
Route::get('/categories', [StoreController::class, 'categories'])->name('categories.index');
Route::get('/c/{slug}', [StoreController::class, 'category'])->name('category.show');

// Single Product Landing Page (Facebook Ads)
Route::get('/p/{slug}', [StoreController::class, 'product'])->name('product.show');
Route::post('/p/{slug}/checkout', [StoreController::class, 'checkout'])
    ->name('product.checkout')
    ->middleware('throttle:5,1'); // 5 orders/min per IP

// Order Tracking, Dual-Factor Phone Verification & Secure Receipt Streaming
Route::get('/track/{code?}', [StoreController::class, 'track'])
    ->name('order.track')
    ->middleware('throttle:30,1'); // Max 30 track requests/min per IP to prevent brute-forcing

Route::post('/track/verify-phone', [StoreController::class, 'verifyPhone'])
    ->name('order.track.verify_phone')
    ->middleware('throttle:60,1');

Route::get('/track/{order:tracking_code}/receipt', [StoreController::class, 'streamCustomerReceipt'])
    ->name('order.receipt')
    ->middleware('throttle:30,1');

Route::get('/admin/orders/{order}/receipt', [StoreController::class, 'streamAdminReceipt'])
    ->name('admin.orders.receipt')
    ->middleware('web');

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

// Public Storage File Delivery Fallback for Shared Hosting (Hardened against Traversal & Sensitive File Exposure)
Route::get('/storage/{path}', function (string $path) {
    // 1. Prevent directory traversal and backslash manipulation
    if (str_contains($path, '..') || str_contains($path, '\\') || str_starts_with($path, '/')) {
        abort(404);
    }

    // 2. Block private payment receipts directory from public access (404 to avoid disclosing path)
    if (preg_match('#(^|/)receipts(/|$)#i', $path)) {
        abort(404);
    }

    // 3. Block access to dangerous and executable file extensions
    if (preg_match('/\.(php[0-9]?|phtml|phar|env|git|htaccess|htpasswd|sql|sh|bash|exe|bat|cmd|ini|conf|bak)$/i', $path)) {
        abort(403);
    }

    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    if (!$disk->exists($path)) {
        abort(404);
    }

    $fullPath = $disk->path($path);
    if (is_dir($fullPath)) {
        abort(404);
    }

    return $disk->response($path);
})->where('path', '.*')->name('storage.local');

// Progressive Web App (PWA) Manifest
Route::get('/manifest.json', [\App\Http\Controllers\PwaController::class, 'manifest'])->name('pwa.manifest');
Route::get('/manifest.webmanifest', [\App\Http\Controllers\PwaController::class, 'manifest'])->name('pwa.webmanifest');

