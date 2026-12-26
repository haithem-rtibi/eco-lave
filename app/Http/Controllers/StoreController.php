<?php

namespace App\Http\Controllers;

use App\Helpers\TunisiaGeography;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Rules\TurnstileRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    /**
     * Storefront Catalog / Homepage
     */
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->with(['category', 'subcategory']);

        if ($request->has('type') && in_array($request->type, ['physical', 'digital_subscription'])) {
            $query->where('type', $request->type);
        }

        $selectedCategory = null;
        if ($request->filled('category')) {
            $catParam = $request->category;
            $selectedCategory = Category::where('slug', $catParam)->orWhere('id', $catParam)->first();
            if ($selectedCategory) {
                $categoryIds = $selectedCategory->children()->pluck('id')->push($selectedCategory->id);
                $query->where(function ($q) use ($categoryIds) {
                    $q->whereIn('category_id', $categoryIds)
                      ->orWhereIn('subcategory_id', $categoryIds);
                });
            }
        }

        $products = $query->orderBy('is_featured', 'desc')->latest()->get();
        $faqs = Faq::whereNull('product_id')->where('is_active', true)->orderBy('sort_order')->get();

        $categories = Category::parents()
            ->active()
            ->ordered()
            ->with(['children' => fn ($q) => $q->active()->ordered()])
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->get();

        $storeName = StoreSetting::get('store_name', 'Spons Store');
        $storeTagline = StoreSetting::get('store_tagline', 'Le N°1 des abonnements et produits high-tech en Tunisie');
        $primaryColor = StoreSetting::get('primary_color', '#10b981');
        $whatsapp = StoreSetting::get('whatsapp_number', '21629888999');
        $announcement = StoreSetting::get('announcement_bar', 'Livraison Express 24h & Activation immédiate des abonnements par WhatsApp !');

        $seoTitle = StoreSetting::get('seo_meta_title', 'Spons Store - Boutique Abonnements & High-Tech en Tunisie');
        $seoDesc = StoreSetting::get('seo_meta_description', 'Achetez vos comptes Netflix 4K, abonnements Spotify et produits high-tech par D17 ou à la livraison partout en Tunisie.');
        $seoKeywords = StoreSetting::get('seo_keywords', 'netflix tunisie, spotify premium d17, abonnement iptv tunisie, g2g tunisie, d17 tunisie');
        $pixelId = StoreSetting::get('facebook_pixel_id', '');

        return view('store.index', compact(
            'products',
            'categories',
            'selectedCategory',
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
            'customer_phone' => ['required', 'string', 'regex:/^(?:(?:\+?216)|00216)?[2459]\d{7}$/'],
            'customer_email' => 'nullable|email|max:150',
            'payment_method' => 'required|string|exists:payment_methods,code',
            'order_notes' => 'nullable|string|max:500',
            'cf-turnstile-response' => [
                ! app()->runningUnitTests() && \App\Models\StoreSetting::get('cloudflare_turnstile_enabled', config('services.cloudflare.turnstile_enabled', false) ? '1' : '0') !== '0' && config('services.cloudflare.turnstile_enabled', false) ? 'required' : 'nullable',
                new TurnstileRule(),
            ],
        ];

        // If product is physical, require Wilaya and Address with strict geographic validation
        if ($product->isPhysical()) {
            $rules['wilaya'] = [
                'required',
                'string',
                'max:100',
                function ($attribute, $value, $fail) {
                    if (! TunisiaGeography::isValidWilaya($value)) {
                        $fail(__('Le gouvernorat sélectionné est invalide.'));
                    }
                },
            ];
            $rules['delegation'] = [
                'required',
                'string',
                'max:100',
                function ($attribute, $value, $fail) use ($request) {
                    $wilaya = $request->input('wilaya');
                    if (! TunisiaGeography::isValidDelegation($wilaya, $value)) {
                        $fail(__('La délégation sélectionnée ne correspond pas au gouvernorat choisi.'));
                    }
                },
            ];
            $rules['address'] = 'required|string|max:300';
        } else {
            $rules['customer_email'] = 'nullable|email|max:150';
        }

        // Validate dynamic custom fields configured for this product
        if (! empty($product->custom_fields) && is_array($product->custom_fields)) {
            foreach ($product->custom_fields as $cf) {
                $key = $cf['key'] ?? '';
                if (! $key) {
                    continue;
                }

                $fieldRuleKey = 'custom_fields.' . $key;
                $fieldRules = [];

                if (! empty($cf['is_required'])) {
                    $fieldRules[] = 'required';
                } else {
                    $fieldRules[] = 'nullable';
                }

                if (($cf['type'] ?? '') === 'select' && ! empty($cf['options'])) {
                    $options = array_map('trim', explode(',', $cf['options']));
                    $fieldRules[] = \Illuminate\Validation\Rule::in($options);
                } elseif (($cf['type'] ?? '') === 'number') {
                    $fieldRules[] = 'numeric';
                } else {
                    $fieldRules[] = 'string';
                    $fieldRules[] = 'max:500';
                }

                $rules[$fieldRuleKey] = $fieldRules;
            }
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

        $shippingCost = $product->isPhysical() ? (float) StoreSetting::get('shipping_fee', '7.00') : 0.00;
        $totalAmount = (float) $product->price + $shippingCost;

        // Double-click & Idempotency check: prevent duplicate orders within 45s window
        $cleanPhone = self::normalizePhone($validated['customer_phone']);
        $existingOrder = Order::where(function ($q) use ($validated, $cleanPhone) {
                $q->where('customer_phone', $validated['customer_phone'])
                  ->orWhere('customer_phone', $cleanPhone);
            })
            ->where('total_amount', $totalAmount)
            ->where('created_at', '>=', now()->subSeconds(45))
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->latest()
            ->first();

        if ($existingOrder) {
            session()->put('verified_tracking_' . $existingOrder->tracking_code, true);

            return redirect()->route('order.track', ['code' => $existingOrder->tracking_code])
                ->with('success', __('Votre commande a été enregistrée avec succès !'));
        }

        // Execute stock validation, pessimistic locking, and order creation inside an atomic transaction
        $order = DB::transaction(function () use ($product, $validated, $shippingCost, $totalAmount, $request) {
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();

            // Enforce stock constraints
            if ($lockedProduct->isPhysical()) {
                if ((int) $lockedProduct->stock_quantity <= 0) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'stock' => __('Ce produit est actuellement en rupture de stock.'),
                    ]);
                }
                $lockedProduct->decrement('stock_quantity', 1);
            } elseif ($lockedProduct->isDigital()) {
                if ($lockedProduct->stock_quantity !== null) {
                    if ((int) $lockedProduct->stock_quantity <= 0) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'stock' => __('Ce produit est actuellement en rupture de stock.'),
                        ]);
                    }
                    $lockedProduct->decrement('stock_quantity', 1);
                }
            }

            // Snapshot custom fields
            $orderCustomFields = [];
            if (! empty($lockedProduct->custom_fields) && is_array($lockedProduct->custom_fields)) {
                $submittedFields = $request->input('custom_fields', []);
                foreach ($lockedProduct->custom_fields as $cf) {
                    $k = $cf['key'] ?? '';
                    if ($k && isset($submittedFields[$k]) && $submittedFields[$k] !== '') {
                        $orderCustomFields[] = [
                            'key' => $k,
                            'label' => $cf['label'] ?? $k,
                            'value' => $submittedFields[$k],
                            'type' => $cf['type'] ?? 'text',
                        ];
                    }
                }
            }

            // Generate unique collision-proof tracking code
            do {
                $trackingCode = 'ORD-' . strtoupper(Str::random(8));
            } while (Order::where('tracking_code', $trackingCode)->exists());

            // Create Order
            $order = Order::create([
                'tracking_code' => $trackingCode,
                'type' => $lockedProduct->type,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_email' => $validated['customer_email'] ?? null,
                'wilaya' => $validated['wilaya'] ?? null,
                'delegation' => $validated['delegation'] ?? null,
                'address' => $validated['address'] ?? null,
                'order_notes' => $validated['order_notes'] ?? null,
                'custom_fields' => ! empty($orderCustomFields) ? $orderCustomFields : null,
                'subtotal' => $lockedProduct->price,
                'shipping_cost' => $shippingCost,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'payment_receipt_path' => null,
                'payment_status' => 'pending',
                'status' => 'pending_payment',
            ]);

            // Create Order Item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $lockedProduct->id,
                'product_title' => $lockedProduct->title,
                'product_type' => $lockedProduct->type,
                'price' => $lockedProduct->price,
                'quantity' => 1,
                'total' => $lockedProduct->price,
            ]);

            return $order;
        }, 3);

        session()->put('verified_tracking_' . $order->tracking_code, true);

        return redirect()->route('order.track', ['code' => $order->tracking_code])
            ->with('success', __('Votre commande a été enregistrée avec succès !'));
    }

    /**
     * Normalize phone numbers to Tunisian digits for consistent comparison.
     */
    public static function normalizePhone(?string $phone): string
    {
        if (empty($phone)) {
            return '';
        }

        $digits = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($digits, '00216')) {
            $digits = substr($digits, 5);
        } elseif (str_starts_with($digits, '216') && strlen($digits) === 11) {
            $digits = substr($digits, 3);
        }

        return $digits;
    }

    /**
     * Check if an input phone matches the order customer phone.
     */
    public static function phonesMatch(?string $orderPhone, ?string $inputPhone): bool
    {
        $cleanOrder = self::normalizePhone($orderPhone);
        $cleanInput = self::normalizePhone($inputPhone);

        if (empty($cleanOrder) || empty($cleanInput)) {
            return false;
        }

        if ($cleanOrder === $cleanInput) {
            return true;
        }

        if (strlen($cleanInput) >= 8 && strlen($cleanOrder) >= 8) {
            return substr($cleanInput, -8) === substr($cleanOrder, -8);
        }

        return false;
    }

    /**
     * Order Tracking & Receipt Upload Page
     */
    public function track(Request $request, ?string $code = null)
    {
        $rawCode = $code ?? $request->query('code', '');
        $trackingCode = !empty($rawCode) ? strtoupper(substr(trim($rawCode), 0, 50)) : null;
        $order = null;
        $isVerified = false;
        $verificationError = null;

        if ($trackingCode) {
            $order = Order::with('items')->where('tracking_code', $trackingCode)->first();
        }

        if ($order) {
            $isAdmin = $this->isAdminUser();
            $isSessionVerified = session()->get('verified_tracking_' . $order->tracking_code) === true;

            if ($isAdmin || $isSessionVerified) {
                $isVerified = true;
            } elseif ($request->filled('phone')) {
                $throttleKey = 'verify_phone:' . $order->tracking_code . ':' . $request->ip();

                if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
                    $seconds = RateLimiter::availableIn($throttleKey);
                    $verificationError = __('Trop de tentatives de vérification. Veuillez réessayer dans :minutes minutes.', [
                        'minutes' => ceil($seconds / 60),
                    ]);
                } elseif (self::phonesMatch($order->customer_phone, (string) $request->input('phone'))) {
                    RateLimiter::clear($throttleKey);
                    session()->put('verified_tracking_' . $order->tracking_code, true);
                    $isVerified = true;
                } else {
                    RateLimiter::hit($throttleKey, 900);
                    $verificationError = __('Le numéro de téléphone ne correspond pas à cette commande.');
                }
            }
        }

        // Server-side redaction if unverified
        $digitalCredentials = null;
        $receiptUrl = null;
        $hasReceipt = false;
        if ($order) {
            $hasReceipt = !empty($order->payment_receipt_path);
            if ($isVerified) {
                $digitalCredentials = $order->digital_credentials;
                if ($hasReceipt) {
                    $receiptUrl = route('order.receipt', ['order' => $order->tracking_code]);
                }
            } else {
                // Redact sensitive credentials and receipts server-side
                $order->digital_credentials = null;
                $order->payment_receipt_path = null;
            }
        }

        $paymentMethod = $order ? PaymentMethod::where('code', $order->payment_method)->first() : null;
        $storeName = StoreSetting::get('store_name', 'Spons Store');
        $primaryColor = StoreSetting::get('primary_color', '#10b981');
        $whatsapp = StoreSetting::get('whatsapp_number', '21629888999');
        $announcement = StoreSetting::get('announcement_bar');
        $pixelId = StoreSetting::get('facebook_pixel_id', '');

        return view('store.track', compact(
            'order',
            'trackingCode',
            'paymentMethod',
            'isVerified',
            'verificationError',
            'hasReceipt',
            'digitalCredentials',
            'receiptUrl',
            'storeName',
            'primaryColor',
            'whatsapp',
            'announcement',
            'pixelId'
        ));
    }

    /**
     * Show track alias
     */
    public function showTrack(Request $request, string $code)
    {
        return $this->track($request, $code);
    }

    /**
     * Verify customer phone for order dual-factor tracking
     */
    public function verifyPhone(Request $request)
    {
        $request->validate([
            'tracking_code' => 'required|string|max:50',
            'phone' => 'required|string|max:30',
        ]);

        $trackingCode = strtoupper(substr(trim($request->input('tracking_code')), 0, 50));
        $order = Order::where('tracking_code', $trackingCode)->first();

        if (! $order) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => __('Commande introuvable.')], 404);
            }
            return back()->with('verification_error', __('Commande introuvable.'));
        }

        $throttleKey = 'verify_phone:' . $order->tracking_code . ':' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $message = __('Trop de tentatives de vérification. Veuillez réessayer dans :minutes minutes.', [
                'minutes' => ceil($seconds / 60),
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => $message], 429);
            }
            return back()->with('verification_error', $message);
        }

        if (self::phonesMatch($order->customer_phone, (string) $request->input('phone'))) {
            RateLimiter::clear($throttleKey);
            session()->put('verified_tracking_' . $order->tracking_code, true);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => __('Vérification réussie.'),
                    'redirect' => route('order.track', ['code' => $order->tracking_code]),
                ]);
            }

            return redirect()->route('order.track', ['code' => $order->tracking_code])
                ->with('success', __('Vérification réussie. Votre commande est déverrouillée.'));
        }

        RateLimiter::hit($throttleKey, 900);
        $message = __('Le numéro de téléphone ne correspond pas à cette commande.');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message], 422);
        }

        return back()->with('verification_error', $message);
    }

    /**
     * Upload / Update Payment Receipt Screenshot from the tracking page
     */
    public function uploadReceipt(Request $request, string $code)
    {
        $order = Order::where('tracking_code', substr(trim($code), 0, 50))->firstOrFail();

        if (in_array($order->status, ['delivered', 'cancelled'])) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => __('order_already_closed')], 422);
            }
            return back()->with('error', __('order_already_closed'));
        }

        if ($order->payment_method === 'cod') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => __('Le téléversement de reçu n\'est pas requis pour le paiement à la livraison.')], 422);
            }
            return back()->with('error', __('Le téléversement de reçu n\'est pas requis pour le paiement à la livraison.'));
        }

        if ($order->payment_status === 'verified') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => __('Votre paiement a déjà été validé par l\'administration.')], 422);
            }
            return back()->with('error', __('Votre paiement a déjà été validé par l\'administration.'));
        }

        // Overwrite IDOR Protection: Reject replacement if status is verified or review is pending (Fixes SEC-02)
        // Allow only if empty or previous receipt was rejected (payment_status === 'failed') (Fixes F-09)
        if (!empty($order->payment_receipt_path) && $order->payment_status !== 'failed') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => __('Un reçu a déjà été envoyé et est en cours d\'examen par notre équipe.')], 422);
            }
            return back()->with('error', __('Un reçu a déjà été envoyé et est en cours d\'examen par notre équipe.'));
        }

        $rules = [
            'payment_receipt' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];

        if ($request->filled('cf-turnstile-response')) {
            $rules['cf-turnstile-response'] = [new TurnstileRule()];
        }

        $request->validate($rules);

        if ($request->hasFile('payment_receipt')) {
            // Delete old file if present and safe from traversal
            if ($order->payment_receipt_path && ! str_contains($order->payment_receipt_path, '..') && ! str_contains($order->payment_receipt_path, '\\')) {
                if (Storage::disk('local')->exists($order->payment_receipt_path)) {
                    Storage::disk('local')->delete($order->payment_receipt_path);
                }
                if (Storage::disk('public')->exists($order->payment_receipt_path)) {
                    Storage::disk('public')->delete($order->payment_receipt_path);
                }
            }

            $file = $request->file('payment_receipt');
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            $extension = strtolower($file->guessExtension() ?: 'jpg');
            if (! in_array($extension, $allowedExtensions, true)) {
                $extension = 'jpg';
            }

            $filename = 'receipt_' . time() . '_' . Str::random(16) . '.' . $extension;
            $path = $file->storeAs('receipts', $filename, 'local');

            $order->update([
                'payment_receipt_path' => $path,
                'payment_status' => 'uploaded',
                'status' => $order->status === 'pending_payment' ? 'processing' : $order->status,
            ]);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('Votre reçu a été téléversé avec succès ! Notre équipe vérifie le paiement.'),
            ]);
        }

        return back()->with('success', __('Votre reçu a été téléversé avec succès ! Notre équipe vérifie le paiement.'));
    }

    /**
     * Check whether the currently authenticated user is an authorized administrator.
     */
    private function isAdminUser(): bool
    {
        if (! auth()->check()) {
            return false;
        }

        $user = auth()->user();
        if ((bool) ($user->is_admin ?? false)) {
            return true;
        }

        $adminEmails = config('app.admin_emails', []);
        if (is_string($adminEmails)) {
            $adminEmails = array_filter(array_map('trim', explode(',', $adminEmails)));
        }

        return in_array($user->email ?? '', (array) $adminEmails, true);
    }

    /**
     * Stream receipt securely for phone-verified customer
     */
    public function streamCustomerReceipt(Request $request, Order $order)
    {
        $isVerified = session()->get('verified_tracking_' . $order->tracking_code) === true
            || $this->isAdminUser();

        if (! $isVerified) {
            abort(403, __('Accès non autorisé.'));
        }

        if (empty($order->payment_receipt_path) || str_contains($order->payment_receipt_path, '..') || str_contains($order->payment_receipt_path, '\\')) {
            abort(404, __('Reçu introuvable.'));
        }

        $disk = Storage::disk('local')->exists($order->payment_receipt_path)
            ? Storage::disk('local')
            : (Storage::disk('public')->exists($order->payment_receipt_path) ? Storage::disk('public') : null);

        if (! $disk) {
            abort(404, __('Reçu introuvable.'));
        }

        return $disk->response($order->payment_receipt_path);
    }

    /**
     * Stream receipt securely for authenticated administrator
     */
    public function streamAdminReceipt(Request $request, Order $order)
    {
        $isAdmin = $this->isAdminUser() || (auth()->check() && (int) auth()->id() === 1);

        if (! $isAdmin) {
            abort(403, 'Accès non autorisé.');
        }

        if (empty($order->payment_receipt_path) || str_contains($order->payment_receipt_path, '..') || str_contains($order->payment_receipt_path, '\\')) {
            abort(404, 'Reçu introuvable.');
        }

        $disk = Storage::disk('local')->exists($order->payment_receipt_path)
            ? Storage::disk('local')
            : (Storage::disk('public')->exists($order->payment_receipt_path) ? Storage::disk('public') : null);

        if (! $disk) {
            abort(404, 'Reçu introuvable.');
        }

        return $disk->response($order->payment_receipt_path);
    }

    /**
     * Categories Overview Page
     */
    public function categories()
    {
        $categories = Category::parents()
            ->active()
            ->ordered()
            ->with(['children' => fn ($q) => $q->active()->ordered()->withCount(['products' => fn ($p) => $p->where('is_active', true)])])
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->get();

        $storeName = StoreSetting::get('store_name', 'Spons Store');
        $storeTagline = StoreSetting::get('store_tagline', 'Le N°1 des abonnements et produits high-tech en Tunisie');
        $primaryColor = StoreSetting::get('primary_color', '#10b981');
        $whatsapp = StoreSetting::get('whatsapp_number', '21629888999');
        $announcement = StoreSetting::get('announcement_bar', 'Livraison Express 24h & Activation immédiate des abonnements par WhatsApp !');

        $seoTitle = __('all_categories') . ' - ' . ($storeName ?? 'Spons Store');
        $seoDesc = __('browse_categories_desc') . ' - ' . ($storeTagline ?? '');
        $seoKeywords = 'categories tunisie, netflix tunisie, gaming tunisie, high-tech tunisie';
        $pixelId = StoreSetting::get('facebook_pixel_id', '');

        return view('store.categories', compact(
            'categories',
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
     * Single Category Landing Page (SEO Optimized)
     */
    public function category(Request $request, string $slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->with(['children' => fn ($q) => $q->active()->ordered()->withCount(['products' => fn ($p) => $p->where('is_active', true)]), 'parent'])
            ->firstOrFail();

        $isParent = is_null($category->parent_id);
        $parentCategory = $isParent ? $category : $category->parent;
        $subcategories = $isParent ? $category->children : collect();

        $selectedSubSlug = $request->query('sub');
        $activeSubcategory = null;

        if ($isParent) {
            if (!empty($selectedSubSlug)) {
                $activeSubcategory = $category->children->firstWhere('slug', $selectedSubSlug);
            }

            if ($activeSubcategory) {
                $products = Product::where('is_active', true)
                    ->where(function ($q) use ($activeSubcategory) {
                        $q->where('subcategory_id', $activeSubcategory->id)
                          ->orWhere('category_id', $activeSubcategory->id);
                    })
                    ->with(['category', 'subcategory'])
                    ->orderBy('is_featured', 'desc')
                    ->latest()
                    ->get();
            } else {
                $categoryIds = $category->children->pluck('id')->push($category->id);
                $products = Product::where('is_active', true)
                    ->where(function ($q) use ($categoryIds) {
                        $q->whereIn('category_id', $categoryIds)
                          ->orWhereIn('subcategory_id', $categoryIds);
                    })
                    ->with(['category', 'subcategory'])
                    ->orderBy('is_featured', 'desc')
                    ->latest()
                    ->get();
            }
        } else {
            // It's a subcategory page directly
            $activeSubcategory = $category;
            $products = Product::where('is_active', true)
                ->where(function ($q) use ($category) {
                    $q->where('subcategory_id', $category->id)
                      ->orWhere('category_id', $category->id);
                })
                ->with(['category', 'subcategory'])
                ->orderBy('is_featured', 'desc')
                ->latest()
                ->get();
        }

        $storeName = StoreSetting::get('store_name', 'Spons Store');
        $storeTagline = StoreSetting::get('store_tagline', 'Le N°1 des abonnements et produits high-tech en Tunisie');
        $primaryColor = StoreSetting::get('primary_color', '#10b981');
        $whatsapp = StoreSetting::get('whatsapp_number', '21629888999');
        $announcement = StoreSetting::get('announcement_bar', 'Livraison Express 24h & Activation immédiate des abonnements par WhatsApp !');

        $seoTitle = $category->seo_meta_title ?: ($category->name . ' - ' . ($storeName ?? 'Spons Store') . ' Tunisie');
        $seoDesc = $category->seo_meta_description ?: ($category->description ?: ($category->name . ' aux meilleurs prix en Tunisie avec paiement D17, Sobflous et livraison rapide.'));
        $seoKeywords = Str::lower($category->name) . ' tunisie, ' . Str::lower($category->name) . ' d17, boutique tunisie';
        $pixelId = StoreSetting::get('facebook_pixel_id', '');

        return view('store.category', compact(
            'category',
            'parentCategory',
            'subcategories',
            'activeSubcategory',
            'products',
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
     * SEO Sitemap XML Generator
     */
    public function sitemap()
    {
        $products = Product::where('is_active', true)->get();
        $categories = Category::where('is_active', true)->get();
        $baseUrl = url('/');

        $xmlEscape = static fn (string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        // Homepage
        $xml .= '<url>';
        $xml .= '<loc>' . $xmlEscape($baseUrl) . '</loc>';
        $xml .= '<changefreq>daily</changefreq>';
        $xml .= '<priority>1.0</priority>';
        $xml .= '</url>';

        // Categories Overview
        $xml .= '<url>';
        $xml .= '<loc>' . $xmlEscape(route('categories.index')) . '</loc>';
        $xml .= '<changefreq>daily</changefreq>';
        $xml .= '<priority>0.9</priority>';
        $xml .= '</url>';

        // Single Category Pages
        foreach ($categories as $category) {
            $xml .= '<url>';
            $xml .= '<loc>' . $xmlEscape(route('category.show', $category->slug)) . '</loc>';
            $xml .= '<lastmod>' . $xmlEscape($category->updated_at->toAtomString()) . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.85</priority>';
            $xml .= '</url>';
        }

        // Products
        foreach ($products as $product) {
            $xml .= '<url>';
            $xml .= '<loc>' . $xmlEscape(route('product.show', $product->slug)) . '</loc>';
            $xml .= '<lastmod>' . $xmlEscape($product->updated_at->toAtomString()) . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.8</priority>';
            $xml .= '</url>';
        }

        // Track page
        $xml .= '<url>';
        $xml .= '<loc>' . $xmlEscape(route('order.track')) . '</loc>';
        $xml .= '<changefreq>monthly</changefreq>';
        $xml .= '<priority>0.5</priority>';
        $xml .= '</url>';

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'text/xml');
    }
}
