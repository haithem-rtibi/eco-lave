<?php

namespace App\Http\Controllers;

use App\Helpers\TunisiaGeography;
use App\Models\Faq;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Rules\TurnstileRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    /**
     * Storefront Catalog / Homepage
     */
    public function index(Request $request)
    {
        $query = Product::where('is_active', true);

        if ($request->has('type') && in_array($request->type, ['physical', 'digital_subscription'])) {
            $query->where('type', $request->type);
        }

        $products = $query->orderBy('is_featured', 'desc')->latest()->get();
        $faqs = Faq::whereNull('product_id')->where('is_active', true)->orderBy('sort_order')->get();

        $storeName = StoreSetting::get('store_name', 'Spons Store');
        $storeTagline = StoreSetting::get('store_tagline', 'Le N°1 des abonnements et produits high-tech en Tunisie');
        $primaryColor = StoreSetting::get('primary_color', '#10b981');
        $whatsapp = StoreSetting::get('whatsapp_number', '21629888999');
        $announcement = StoreSetting::get('announcement_bar', '🔥 Livraison Express 24h & Activation immédiate des abonnements par WhatsApp !');

        $seoTitle = StoreSetting::get('seo_meta_title', 'Spons Store - Boutique Abonnements & High-Tech en Tunisie');
        $seoDesc = StoreSetting::get('seo_meta_description', 'Achetez vos comptes Netflix 4K, abonnements Spotify et produits high-tech par D17 ou à la livraison partout en Tunisie.');
        $seoKeywords = StoreSetting::get('seo_keywords', 'netflix tunisie, spotify premium d17, abonnement iptv tunisie, g2g tunisie, d17 tunisie');
        $pixelId = StoreSetting::get('facebook_pixel_id', '');

        return view('store.index', compact(
            'products',
            'faqs',
            'storeName',
            'storeTagline',
            'primaryColor',
            'whatsapp',
            'announcement',
            'seoTitle',
            'seoDesc',
            'seoKeywords',
            'pixelId'
        ));
    }

    /**
     * Dedicated Single Product Landing Page (Optimized for Facebook Ads)
     */
    public function product(string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        $targetType = $product->isDigital() ? 'digital' : 'physical';
        $paymentMethods = PaymentMethod::where('is_active', true)
            ->where(function ($q) use ($targetType) {
                $q->where('applicable_type', 'all')
                  ->orWhere('applicable_type', $targetType);
            })
            ->orderBy('sort_order')
            ->get();

        $wilayas = TunisiaGeography::getWilayasWithDelegations();
        $faqs = Faq::where(function ($q) use ($product) {
            $q->where('product_id', $product->id)->orWhereNull('product_id');
        })->where('is_active', true)->orderBy('sort_order')->get();

        $shippingFee = (float) StoreSetting::get('shipping_fee', '7.00');
        $storeName = StoreSetting::get('store_name', 'Spons Store');
        $primaryColor = StoreSetting::get('primary_color', '#10b981');
        $whatsapp = StoreSetting::get('whatsapp_number', '21629888999');
        $announcement = StoreSetting::get('announcement_bar');
        $pixelId = StoreSetting::get('facebook_pixel_id', '');

        return view('store.product', compact(
            'product',
            'paymentMethods',
            'wilayas',
            'faqs',
            'shippingFee',
            'storeName',
            'primaryColor',
            'whatsapp',
            'announcement',
            'pixelId'
        ));
    }

    /**
     * 1-Click Direct Order Submission
     */
    public function checkout(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();

        // Base validation rules
        $rules = [
            'customer_name' => 'required|string|max:150',
            'customer_phone' => 'required|string|min:8|max:20',
            'customer_email' => 'nullable|email|max:150',
            'payment_method' => 'required|string|exists:payment_methods,code',
            'order_notes' => 'nullable|string|max:500',
            'cf-turnstile-response' => [
                ! app()->runningUnitTests() && \App\Models\StoreSetting::get('cloudflare_turnstile_enabled', '1') !== '0' && config('services.cloudflare.turnstile_enabled', true) ? 'required' : 'nullable',
                new TurnstileRule(),
            ],
        ];

        // If product is physical, require Wilaya and Address
        if ($product->isPhysical()) {
            $rules['wilaya'] = 'required|string|max:100';
            $rules['delegation'] = 'nullable|string|max:100';
            $rules['address'] = 'required|string|max:300';
        } else {
            $rules['customer_email'] = 'nullable|email|max:150';
        }

        $validated = $request->validate($rules);

        $targetType = $product->isDigital() ? 'digital' : 'physical';
        $validPaymentMethod = PaymentMethod::where('code', $validated['payment_method'])
            ->where('is_active', true)
            ->where(function ($q) use ($targetType) {
                $q->where('applicable_type', 'all')
                  ->orWhere('applicable_type', $targetType);
            })
            ->exists();

        if (! $validPaymentMethod) {
            return back()->withErrors(['payment_method' => __('Ce moyen de paiement n\'est pas disponible pour ce type de produit.')])->withInput();
        }

        $receiptPath = null;
        $shippingCost = $product->isPhysical() ? (float) StoreSetting::get('shipping_fee', '7.00') : 0.00;
        $totalAmount = (float) $product->price + $shippingCost;

        // Generate tracking code
        $trackingCode = 'ORD-' . strtoupper(Str::random(6));

        // Create Order
        $order = Order::create([
            'tracking_code' => $trackingCode,
            'type' => $product->type,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'] ?? null,
            'wilaya' => $validated['wilaya'] ?? null,
            'delegation' => $validated['delegation'] ?? null,
            'address' => $validated['address'] ?? null,
            'order_notes' => $validated['order_notes'] ?? null,
            'subtotal' => $product->price,
            'shipping_cost' => $shippingCost,
            'total_amount' => $totalAmount,
            'payment_method' => $validated['payment_method'],
            'payment_receipt_path' => $receiptPath,
            'payment_status' => $receiptPath ? 'uploaded' : 'pending', // 'uploaded' = receipt sent, admin must verify
            'status' => 'pending_payment',
        ]);

        // Create Order Item
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'product_type' => $product->type,
            'price' => $product->price,
            'quantity' => 1,
            'total' => $product->price,
        ]);

        return redirect()->route('order.track', ['code' => $order->tracking_code])
            ->with('success', __('Votre commande a été enregistrée avec succès !'));
    }

    /**
     * Order Tracking & Receipt Upload Page
     */
    public function track(Request $request, ?string $code = null)
    {
        $rawCode = $code ?? $request->query('code', '');
        $trackingCode = !empty($rawCode) ? substr(trim($rawCode), 0, 50) : null;
        $order = null;

        if ($trackingCode) {
            $order = Order::with('items')->where('tracking_code', $trackingCode)->first();
        }

        $paymentMethod = null;
        if ($order) {
            $paymentMethod = PaymentMethod::where('code', $order->payment_method)->first();
        }

        $storeName = StoreSetting::get('store_name', 'Spons Store');
        $primaryColor = StoreSetting::get('primary_color', '#10b981');
        $whatsapp = StoreSetting::get('whatsapp_number', '21629888999');
        $announcement = StoreSetting::get('announcement_bar');
        $pixelId = StoreSetting::get('facebook_pixel_id', '');

        return view('store.track', compact('order', 'trackingCode', 'paymentMethod', 'storeName', 'primaryColor', 'whatsapp', 'announcement', 'pixelId'));
    }

    /**
     * Upload / Update Payment Receipt Screenshot from the tracking page
     */
    public function uploadReceipt(Request $request, string $code)
    {
        $order = Order::where('tracking_code', substr(trim($code), 0, 50))->firstOrFail();

        if (in_array($order->status, ['delivered', 'cancelled'])) {
            return back()->with('error', __('order_already_closed'));
        }

        $request->validate([
            'payment_receipt' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'cf-turnstile-response' => [
                ! app()->runningUnitTests() && \App\Models\StoreSetting::get('cloudflare_turnstile_enabled', '1') !== '0' && config('services.cloudflare.turnstile_enabled', true) ? 'required' : 'nullable',
                new TurnstileRule(),
            ],
        ]);

        if ($request->hasFile('payment_receipt')) {
            if ($order->payment_receipt_path && Storage::disk('public')->exists($order->payment_receipt_path)) {
                Storage::disk('public')->delete($order->payment_receipt_path);
            }

            $file = $request->file('payment_receipt');
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            $extension = strtolower($file->guessExtension() ?: 'jpg');
            if (! in_array($extension, $allowedExtensions)) {
                $extension = 'jpg';
            }

            $filename = 'receipt_' . time() . '_' . Str::random(16) . '.' . $extension;
            $path = $file->storeAs('receipts', $filename, 'public');

            $order->update([
                'payment_receipt_path' => $path,
                'status' => $order->status === 'pending_payment' ? 'processing' : $order->status,
            ]);
        }

        return back()->with('success', __('Votre reçu a été téléversé avec succès ! Notre équipe vérifie le paiement.'));
    }

    /**
     * SEO Sitemap XML Generator
     */
    public function sitemap()
    {
        $products = Product::where('is_active', true)->get();
        $baseUrl = url('/');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        // Homepage
        $xml .= '<url>';
        $xml .= '<loc>' . $baseUrl . '</loc>';
        $xml .= '<changefreq>daily</changefreq>';
        $xml .= '<priority>1.0</priority>';
        $xml .= '</url>';

        // Products
        foreach ($products as $product) {
            $xml .= '<url>';
            $xml .= '<loc>' . route('product.show', $product->slug) . '</loc>';
            $xml .= '<lastmod>' . $product->updated_at->toAtomString() . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.8</priority>';
            $xml .= '</url>';
        }

        // Track page
        $xml .= '<url>';
        $xml .= '<loc>' . route('order.track') . '</loc>';
        $xml .= '<changefreq>monthly</changefreq>';
        $xml .= '<priority>0.5</priority>';
        $xml .= '</url>';

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'text/xml');
    }
}
