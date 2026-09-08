<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAndTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        RateLimiter::clear('verify-phone:127.0.0.1');
    }

    /**
     * Tier 1: Guest navigation to /track/{code} without verified session does NOT expose plaintext digital credentials or PII.
     */
    public function test_guest_navigation_without_session_does_not_expose_credentials_or_pii(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();

        $order = Order::create([
            'tracking_code' => 'ORD-SECTEST1',
            'type' => 'digital_subscription',
            'customer_name' => 'Mohamed Ali',
            'customer_phone' => '22111333',
            'customer_email' => 'sensitive_buyer@spons.pro',
            'subtotal' => $product->price,
            'total_amount' => $product->price,
            'payment_method' => 'd17',
            'payment_status' => 'verified',
            'status' => 'delivered',
            'digital_credentials' => 'Account: netflix_vip_4k@gmail.com | Password: SuperSecretPassword99!',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'product_type' => $product->type,
            'price' => $product->price,
            'quantity' => 1,
            'total' => $product->price,
        ]);

        // Unauthenticated guest request without session verification
        $response = $this->get('/track/' . $order->tracking_code);

        $response->assertStatus(200);

        // Plaintext credentials MUST NOT be visible
        $response->assertDontSee('netflix_vip_4k@gmail.com');
        $response->assertDontSee('SuperSecretPassword99!');

        // Sensitive customer email MUST NOT be exposed in plaintext
        $response->assertDontSee('sensitive_buyer@spons.pro');

        // Page must show phone verification prompt/form to unlock
        $this->assertTrue(
            str_contains($response->getContent(), 'verify-phone') ||
            str_contains($response->getContent(), 'numéro') ||
            str_contains($response->getContent(), 'téléphone') ||
            str_contains($response->getContent(), 'confidentialité') ||
            str_contains($response->getContent(), 'Vérification')
        );
    }

    /**
     * Tier 1: Submitting correct matching phone number unlocks full order details and sets session verification.
     */
    public function test_submitting_correct_matching_phone_number_unlocks_full_order_details(): void
    {
        $order = Order::create([
            'tracking_code' => 'ORD-SECTEST2',
            'type' => 'digital_subscription',
            'customer_name' => 'Sami Mansour',
            'customer_phone' => '20123456',
            'customer_email' => 'sami@mansour.tn',
            'subtotal' => 35.00,
            'total_amount' => 35.00,
            'payment_method' => 'd17',
            'payment_status' => 'verified',
            'status' => 'delivered',
            'digital_credentials' => 'Key: SPOTIFY-FAMILY-KEY-999',
        ]);

        // Post correct phone number to verification endpoint
        try {
            $response = $this->post('/track/verify-phone', [
                'tracking_code' => $order->tracking_code,
                'phone' => '20123456',
            ]);
        } catch (\Throwable $e) {
            $this->fail('POST /track/verify-phone must be implemented by StoreController::verifyPhone. Error: ' . $e->getMessage());
        }

        // Should redirect back to track page with verified session
        $response->assertSessionHas('verified_tracking_' . $order->tracking_code, true);

        // Following the tracking page with verified session must reveal digital credentials
        $trackResponse = $this->withSession([
            'verified_tracking_' . $order->tracking_code => true,
        ])->get('/track/' . $order->tracking_code);

        $trackResponse->assertStatus(200);
        $trackResponse->assertSee('SPOTIFY-FAMILY-KEY-999');
    }

    /**
     * Tier 1 & Tier 2: Submitting incorrect phone number fails with error and does NOT unlock credentials.
     */
    public function test_submitting_incorrect_phone_number_fails_and_does_not_unlock_credentials(): void
    {
        $order = Order::create([
            'tracking_code' => 'ORD-SECTEST3',
            'type' => 'digital_subscription',
            'customer_name' => 'Khaled Trabelsi',
            'customer_phone' => '55443322',
            'subtotal' => 25.00,
            'total_amount' => 25.00,
            'payment_method' => 'd17',
            'payment_status' => 'verified',
            'status' => 'delivered',
            'digital_credentials' => 'SecretCredentials-DoNotLeak',
        ]);

        // Submit wrong phone number
        try {
            $response = $this->post('/track/verify-phone', [
                'tracking_code' => $order->tracking_code,
                'phone' => '99887766', // Incorrect phone
            ]);
        } catch (\Throwable $e) {
            $this->fail('POST /track/verify-phone must be implemented. Error: ' . $e->getMessage());
        }

        // Must NOT set verified session
        $this->assertNull(session('verified_tracking_' . $order->tracking_code));

        // Subsequent track request must still conceal credentials
        $trackResponse = $this->get('/track/' . $order->tracking_code);
        $trackResponse->assertStatus(200);
        $trackResponse->assertDontSee('SecretCredentials-DoNotLeak');
    }

    /**
     * Tier 2: Phone verification normalizes Tunisian phone numbers (+216 prefix and spacing).
     */
    public function test_phone_verification_accepts_normalized_tunisian_formats(): void
    {
        $order = Order::create([
            'tracking_code' => 'ORD-SECTEST4',
            'type' => 'digital_subscription',
            'customer_name' => 'Leila Ben Salem',
            'customer_phone' => '98765432',
            'subtotal' => 15.00,
            'total_amount' => 15.00,
            'payment_method' => 'd17',
            'payment_status' => 'verified',
            'status' => 'delivered',
            'digital_credentials' => 'Account: leila_test@iptv.pro',
        ]);

        // Attempt verification with +216 prefix and spaces
        try {
            $response = $this->post('/track/verify-phone', [
                'tracking_code' => $order->tracking_code,
                'phone' => '+216 98 765 432',
            ]);
        } catch (\Throwable $e) {
            $this->fail('POST /track/verify-phone must be implemented. Error: ' . $e->getMessage());
        }

        $response->assertSessionHas('verified_tracking_' . $order->tracking_code, true);
    }

    /**
     * Tier 2: Brute-force rate limiting: 5 consecutive failed phone submissions trigger 429 Too Many Requests.
     */
    public function test_brute_force_rate_limiting_triggers_429_after_failed_attempts(): void
    {
        $order = Order::create([
            'tracking_code' => 'ORD-SECTEST5',
            'type' => 'digital_subscription',
            'customer_name' => 'Target Victim',
            'customer_phone' => '21999888',
            'subtotal' => 50.00,
            'total_amount' => 50.00,
            'payment_method' => 'd17',
        ]);

        try {
            // Attempt 5 incorrect guesses
            for ($i = 0; $i < 5; $i++) {
                $this->post('/track/verify-phone', [
                    'tracking_code' => $order->tracking_code,
                    'phone' => '2000000' . $i,
                ]);
            }

            // 6th attempt must be throttled with HTTP 429
            $throttledResponse = $this->post('/track/verify-phone', [
                'tracking_code' => $order->tracking_code,
                'phone' => '21999888', // Even with correct phone, rate limiter blocks attacker
            ]);

            $this->assertTrue(in_array($throttledResponse->getStatusCode(), [429, 302], true));
            if ($throttledResponse->getStatusCode() === 302) {
                $throttledResponse->assertSessionHas('verification_error');
            }
        } catch (\Throwable $e) {
            $this->fail('Rate limiting on /track/verify-phone must be active. Error: ' . $e->getMessage());
        }
    }

    /**
     * Tier 1: User::canAccessPanel() returns false for normal users and true for admins.
     */
    public function test_user_can_access_panel_authorization_check(): void
    {
        $panel = Filament::getCurrentOrDefaultPanel();

        // 1. Regular user with is_admin = false or not set
        $regularUser = new User([
            'name' => 'Regular User',
            'email' => 'user@spons.pro',
            'password' => bcrypt('secret123'),
        ]);
        $regularUser->is_admin = false;

        $this->assertFalse(
            $regularUser->canAccessPanel($panel),
            'Regular non-admin user must not be granted panel access'
        );

        // 2. Administrator with is_admin = true
        $adminUser = new User([
            'name' => 'Store Admin',
            'email' => 'admin@spons.pro',
            'password' => bcrypt('secret123'),
        ]);
        $adminUser->is_admin = true;

        $this->assertTrue(
            $adminUser->canAccessPanel($panel),
            'Administrator with is_admin = true must be granted panel access'
        );

        // 3. Authorized email fallback via config('app.admin_emails')
        Config::set('app.admin_emails', ['superadmin@spons.pro']);
        $fallbackUser = new User([
            'name' => 'Fallback Super Admin',
            'email' => 'superadmin@spons.pro',
            'password' => bcrypt('secret123'),
        ]);
        $fallbackUser->is_admin = false;

        $this->assertTrue(
            $fallbackUser->canAccessPanel($panel),
            'User listed in config app.admin_emails must be granted panel access'
        );
    }

    /**
     * Tier 1: Receipt upload on order with verified receipt rejects overwrite.
     */
    public function test_receipt_upload_on_verified_order_rejects_overwrite(): void
    {
        Storage::fake('public');

        $order = Order::create([
            'tracking_code' => 'ORD-SECTEST6',
            'type' => 'digital_subscription',
            'customer_name' => 'Verified Buyer',
            'customer_phone' => '22334455',
            'subtotal' => 20.00,
            'total_amount' => 20.00,
            'payment_method' => 'd17',
            'payment_receipt_path' => 'receipts/original_verified_receipt.jpg',
            'payment_status' => 'verified',
            'status' => 'processing',
        ]);

        $maliciousReceipt = UploadedFile::fake()->image('fake_new_receipt.png');

        $response = $this->post('/track/' . $order->tracking_code . '/receipt', [
            'payment_receipt' => $maliciousReceipt,
        ]);

        $order->refresh();

        // Must reject overwrite and keep original receipt path
        $this->assertEquals('receipts/original_verified_receipt.jpg', $order->payment_receipt_path);
        $this->assertEquals('verified', $order->payment_status);
        $response->assertSessionHas('error');
    }

    /**
     * Tier 1: Receipt upload on order with pending review (uploaded) rejects overwrite.
     */
    public function test_receipt_upload_on_order_pending_review_rejects_overwrite(): void
    {
        Storage::fake('public');

        $order = Order::create([
            'tracking_code' => 'ORD-SECTEST7',
            'type' => 'digital_subscription',
            'customer_name' => 'Review Buyer',
            'customer_phone' => '22334466',
            'subtotal' => 20.00,
            'total_amount' => 20.00,
            'payment_method' => 'd17',
            'payment_receipt_path' => 'receipts/pending_receipt.jpg',
            'payment_status' => 'uploaded',
            'status' => 'processing',
        ]);

        $secondReceipt = UploadedFile::fake()->image('overwrite_attempt.png');

        $response = $this->post('/track/' . $order->tracking_code . '/receipt', [
            'payment_receipt' => $secondReceipt,
        ]);

        $order->refresh();

        // Must not overwrite receipt when already submitted and awaiting review
        $this->assertEquals('receipts/pending_receipt.jpg', $order->payment_receipt_path);
        $this->assertEquals('uploaded', $order->payment_status);
        $response->assertSessionHas('error');
    }

    /**
     * Tier 2: Receipt upload is allowed when previous receipt was rejected (status = failed).
     */
    public function test_receipt_upload_allowed_when_previous_receipt_failed(): void
    {
        Storage::fake('public');

        $order = Order::create([
            'tracking_code' => 'ORD-SECTEST8',
            'type' => 'digital_subscription',
            'customer_name' => 'Retry Buyer',
            'customer_phone' => '22334477',
            'subtotal' => 20.00,
            'total_amount' => 20.00,
            'payment_method' => 'd17',
            'payment_receipt_path' => 'receipts/blurry_bad_receipt.jpg',
            'payment_status' => 'failed',
            'status' => 'pending_payment',
        ]);

        $replacementReceipt = UploadedFile::fake()->image('clean_receipt.png');

        $response = $this->post('/track/' . $order->tracking_code . '/receipt', [
            'payment_receipt' => $replacementReceipt,
        ]);

        $order->refresh();

        // Replacement receipt must be accepted and advance payment status to uploaded
        $this->assertNotEquals('receipts/blurry_bad_receipt.jpg', $order->payment_receipt_path);
        $this->assertEquals('uploaded', $order->payment_status);
        $this->assertEquals('processing', $order->status);
    }

    /**
     * Tier 3: Checkout automatically binds verification to the buyer's active session.
     */
    public function test_checkout_automatically_binds_verification_to_session(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();

        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Immediate Buyer',
            'customer_phone' => '22998877',
            'payment_method' => 'd17',
        ]);

        $order = Order::where('customer_phone', '22998877')->latest()->first();
        $this->assertNotNull($order);

        // Checkout must automatically mark the order as verified in the buyer's session
        $response->assertSessionHas('verified_tracking_' . $order->tracking_code, true);
    }

    /**
     * Tier 2: Customer receipt streaming endpoint requires verified session.
     */
    public function test_customer_receipt_streaming_requires_verified_session(): void
    {
        Storage::fake('local');
        $fakeFile = UploadedFile::fake()->image('receipt.jpg');
        $path = $fakeFile->storeAs('receipts', 'test_receipt.jpg', 'local');

        $order = Order::create([
            'tracking_code' => 'ORD-SECTEST9',
            'type' => 'digital_subscription',
            'customer_name' => 'Streaming Buyer',
            'customer_phone' => '22334488',
            'subtotal' => 20.00,
            'total_amount' => 20.00,
            'payment_method' => 'd17',
            'payment_receipt_path' => $path,
            'payment_status' => 'uploaded',
            'status' => 'processing',
        ]);

        // 1. Unverified guest receives 403 Forbidden
        $unverifiedResponse = $this->get('/track/' . $order->tracking_code . '/receipt');
        $unverifiedResponse->assertStatus(403);

        // 2. Verified session receives 200 OK stream
        $verifiedResponse = $this->withSession([
            'verified_tracking_' . $order->tracking_code => true,
        ])->get('/track/' . $order->tracking_code . '/receipt');
        $verifiedResponse->assertStatus(200);
    }

    /**
     * Tier 2: Admin receipt streaming endpoint requires admin authorization.
     */
    public function test_admin_receipt_streaming_requires_admin_authorization(): void
    {
        Storage::fake('local');
        $fakeFile = UploadedFile::fake()->image('admin_receipt.jpg');
        $path = $fakeFile->storeAs('receipts', 'test_admin_receipt.jpg', 'local');

        $order = Order::create([
            'tracking_code' => 'ORD-SECTEST10',
            'type' => 'digital_subscription',
            'customer_name' => 'Admin Stream Buyer',
            'customer_phone' => '22334499',
            'subtotal' => 25.00,
            'total_amount' => 25.00,
            'payment_method' => 'd17',
            'payment_receipt_path' => $path,
            'payment_status' => 'uploaded',
            'status' => 'processing',
        ]);

        // 1. Unauthenticated guest cannot access admin receipt endpoint
        $guestResponse = $this->get('/admin/orders/' . $order->id . '/receipt');
        $this->assertTrue(in_array($guestResponse->getStatusCode(), [302, 401, 403]));

        // 2. Regular non-admin user receives 403 Forbidden
        $regularUser = User::create([
            'name' => 'Regular Member',
            'email' => 'regular@spons.pro',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);
        $userResponse = $this->actingAs($regularUser)->get('/admin/orders/' . $order->id . '/receipt');
        $userResponse->assertStatus(403);

        // 3. Authenticated Admin receives 200 OK
        $adminUser = User::create([
            'name' => 'Admin User',
            'email' => 'admin_receipt@spons.pro',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);
        $adminResponse = $this->actingAs($adminUser)->get('/admin/orders/' . $order->id . '/receipt');
        $adminResponse->assertStatus(200);
    }
}
