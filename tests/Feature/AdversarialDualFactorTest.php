<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdversarialDualFactorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        RateLimiter::clear('verify_phone:ORD-ADVTEST1:127.0.0.1');
        RateLimiter::clear('verify_phone:ORD-ADVBRUTE:127.0.0.1');
        RateLimiter::clear('verify_phone:ORD-ADVWEBBRUTE:127.0.0.1');
    }

    /**
     * Test 1: Redaction of digital credentials, customer phone, delivery address, and receipt URL.
     */
    public function test_adversarial_unverified_guest_receives_complete_server_side_redaction(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();

        $secretCreds = 'VIP-NETFLIX-ACCOUNT-LOGIN: master@secret.pro | PASS: Zx#99!_super_secret_payload';
        $customerEmail = 'classified_user_99@secure.tn';
        $customerPhone = '22111222';
        $secretAddress = 'Villa 42, Avenue Habib Bourguiba, Carthage Présidence';

        $order = Order::create([
            'tracking_code' => 'ORD-ADVTEST1',
            'type' => 'digital_subscription',
            'customer_name' => 'Adversarial Buyer',
            'customer_phone' => $customerPhone,
            'customer_email' => $customerEmail,
            'wilaya' => 'Tunis',
            'delegation' => 'Carthage',
            'address' => $secretAddress,
            'subtotal' => $product->price,
            'total_amount' => $product->price,
            'payment_method' => 'd17',
            'payment_receipt_path' => 'receipts/adv_confidential_receipt.jpg',
            'payment_status' => 'uploaded',
            'status' => 'delivered',
            'digital_credentials' => $secretCreds,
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

        // Scenario 1a: Standard unauthenticated guest GET /track/{code}
        $response = $this->get('/track/' . $order->tracking_code);
        $response->assertStatus(200);

        // Plaintext credentials must not appear anywhere in the body
        $response->assertDontSee($secretCreds);
        $response->assertDontSee('master@secret.pro');
        $response->assertDontSee('Zx#99!_super_secret_payload');

        // Customer email must not leak
        $response->assertDontSee($customerEmail);

        // Full phone number must not be exposed (only masked version •••••222)
        $response->assertDontSee('22111222');
        $response->assertSee('•••••222');

        // Address detail must not leak
        $response->assertDontSee($secretAddress);
        $response->assertDontSee('Carthage Présidence');
        $response->assertSee('••••••••');

        // Payment receipt path and link must not leak to unverified guest
        $response->assertDontSee('adv_confidential_receipt.jpg');
        $response->assertDontSee('/receipt');

        // Must display the phone verification challenge card
        $response->assertSee(__('privacy_verification_title'));

        // Scenario 1b: Attempting bypass via malicious query parameters
        $tamperedResponse = $this->get('/track/' . $order->tracking_code . '?verified=1&isVerified=true&is_admin=1&phone=99999999');
        $tamperedResponse->assertStatus(200);
        $tamperedResponse->assertDontSee($secretCreds);
        $tamperedResponse->assertDontSee('22111222');

        // Scenario 1c: Direct unverified access to private receipt endpoint must return 403 Forbidden
        $receiptResponse = $this->get('/track/' . $order->tracking_code . '/receipt');
        $receiptResponse->assertStatus(403);
    }

    /**
     * Test 2: Phone normalization matrix covering local 8 digits, +216, 00216, spaces, hyphens, and reverse matching.
     */
    public function test_phone_verification_normalization_matrix(): void
    {
        $order = Order::create([
            'tracking_code' => 'ORD-ADVTEST2',
            'type' => 'digital_subscription',
            'customer_name' => 'Format Tester',
            'customer_phone' => '22111222',
            'subtotal' => 20.00,
            'total_amount' => 20.00,
            'payment_method' => 'd17',
            'payment_status' => 'verified',
            'status' => 'delivered',
            'digital_credentials' => 'FORMAT-TEST-KEY-XYZ',
        ]);

        $validFormats = [
            '22111222',            // Exact local 8 digits
            '+21622111222',        // International with plus
            '0021622111222',       // International with double zero
            '22 111 222',          // Local with spaces
            '+216 22 111 222',     // International with plus and spaces
            '00216 22 111 222',    // International with 00 and spaces
            ' 22111222 ',          // Leading / trailing whitespace
            '22-111-222',          // Hyphenated
            '+216-22-111-222',     // International with hyphens
            '21622111222',         // 216 prefix without plus
        ];

        foreach ($validFormats as $index => $phoneInput) {
            RateLimiter::clear('verify_phone:' . $order->tracking_code . ':127.0.0.1');

            $postResponse = $this->withSession([])->post('/track/verify-phone', [
                'tracking_code' => $order->tracking_code,
                'phone' => $phoneInput,
            ]);

            $this->assertTrue(
                session('verified_tracking_' . $order->tracking_code) === true,
                "Failed to verify phone with format #{$index}: '{$phoneInput}'"
            );
        }

        // Test Reverse: Order stored in database with +216 format, user inputs 8 digits
        $orderReverse = Order::create([
            'tracking_code' => 'ORD-ADVTEST2-REV',
            'type' => 'digital_subscription',
            'customer_name' => 'Reverse Format Tester',
            'customer_phone' => '+216 25 333 444',
            'subtotal' => 20.00,
            'total_amount' => 20.00,
            'payment_method' => 'd17',
            'payment_status' => 'verified',
            'status' => 'delivered',
            'digital_credentials' => 'REVERSE-KEY-123',
        ]);

        RateLimiter::clear('verify_phone:' . $orderReverse->tracking_code . ':127.0.0.1');
        $reverseResponse = $this->withSession([])->post('/track/verify-phone', [
            'tracking_code' => $orderReverse->tracking_code,
            'phone' => '25333444',
        ]);

        $this->assertTrue(
            session('verified_tracking_' . $orderReverse->tracking_code) === true,
            "Failed reverse matching when DB has '+216 25 333 444' and input is '25333444'"
        );
    }

    /**
     * Test 3: Invalid phone formats and wrong numbers must be rejected.
     */
    public function test_invalid_and_wrong_phones_are_rejected(): void
    {
        $order = Order::create([
            'tracking_code' => 'ORD-ADVTEST3',
            'type' => 'digital_subscription',
            'customer_name' => 'Negative Tester',
            'customer_phone' => '22111222',
            'subtotal' => 20.00,
            'total_amount' => 20.00,
            'payment_method' => 'd17',
            'payment_status' => 'verified',
            'status' => 'delivered',
            'digital_credentials' => 'NEGATIVE-KEY-ABC',
        ]);

        $invalidInputs = [
            '22111223',           // Off by one digit
            '99111222',           // Same suffix, wrong prefix
            '111222',             // Partial (only 6 digits)
            '0021622111223',      // International off by one
            '00000000',           // All zeroes
            'abcdefgh',           // Letters only
        ];

        foreach ($invalidInputs as $invalidPhone) {
            RateLimiter::clear('verify_phone:' . $order->tracking_code . ':127.0.0.1');

            $response = $this->withSession([])->postJson('/track/verify-phone', [
                'tracking_code' => $order->tracking_code,
                'phone' => $invalidPhone,
            ]);

            $this->assertNotEquals(200, $response->getStatusCode(), "Invalid phone '{$invalidPhone}' was incorrectly accepted!");
            $this->assertNull(session('verified_tracking_' . $order->tracking_code));
        }
    }

    /**
     * Test 4: Brute-force rate limiting: exactly 5 attempts allowed, 6th attempt triggers HTTP 429 Too Many Requests.
     */
    public function test_brute_force_rate_limiting_enforces_429_on_6th_attempt(): void
    {
        $order = Order::create([
            'tracking_code' => 'ORD-ADVBRUTE',
            'type' => 'digital_subscription',
            'customer_name' => 'Brute Force Target',
            'customer_phone' => '24555666',
            'subtotal' => 50.00,
            'total_amount' => 50.00,
            'payment_method' => 'd17',
        ]);

        RateLimiter::clear('verify_phone:' . $order->tracking_code . ':127.0.0.1');

        // Submissions 1 through 5: should fail with 422 Unprocessable Entity
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $response = $this->postJson('/track/verify-phone', [
                'tracking_code' => $order->tracking_code,
                'phone' => '2000000' . $attempt,
            ]);

            $this->assertEquals(
                422,
                $response->getStatusCode(),
                "Expected attempt {$attempt} to return 422, got {$response->getStatusCode()}"
            );
        }

        // 6th submission: must trigger HTTP 429 Too Many Requests
        $attempt6Response = $this->postJson('/track/verify-phone', [
            'tracking_code' => $order->tracking_code,
            'phone' => '20000006',
        ]);

        $this->assertEquals(
            429,
            $attempt6Response->getStatusCode(),
            "Expected 6th attempt to be throttled with HTTP 429, got {$attempt6Response->getStatusCode()}"
        );

        // 7th submission with the ACTUAL CORRECT phone: must STILL be blocked by 429!
        $attempt7WithCorrectPhone = $this->postJson('/track/verify-phone', [
            'tracking_code' => $order->tracking_code,
            'phone' => '24555666', // The correct customer phone
        ]);

        $this->assertEquals(
            429,
            $attempt7WithCorrectPhone->getStatusCode(),
            "Attacker was able to unlock order after hitting rate limiter!"
        );

        $this->assertNull(
            session('verified_tracking_' . $order->tracking_code),
            "Session must not be verified when request was throttled by rate limiter"
        );
    }

    /**
     * Test 5: Standard web form rate limiting blocks attacker and retains lock.
     */
    public function test_web_form_rate_limiting_protects_order_page(): void
    {
        $order = Order::create([
            'tracking_code' => 'ORD-ADVWEBBRUTE',
            'type' => 'digital_subscription',
            'customer_name' => 'Web Form Target',
            'customer_phone' => '23777888',
            'subtotal' => 30.00,
            'total_amount' => 30.00,
            'payment_method' => 'd17',
        ]);

        RateLimiter::clear('verify_phone:' . $order->tracking_code . ':127.0.0.1');

        // 5 failed form submissions
        for ($i = 1; $i <= 5; $i++) {
            $this->post('/track/verify-phone', [
                'tracking_code' => $order->tracking_code,
                'phone' => '9000000' . $i,
            ]);
        }

        // 6th submission using correct phone via standard form
        $res = $this->post('/track/verify-phone', [
            'tracking_code' => $order->tracking_code,
            'phone' => '23777888',
        ]);

        // Must NOT verify session
        $this->assertNull(session('verified_tracking_' . $order->tracking_code));

        // Must redirect with throttle error message
        $res->assertSessionHas('verification_error');
        $errorMsg = session('verification_error');
        $this->assertTrue(
            str_contains($errorMsg, 'Trop de tentatives') || str_contains($errorMsg, 'minutes'),
            "Expected throttle error message in session, got: {$errorMsg}"
        );
    }
}
