<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->withoutMiddleware(ThrottleRequests::class);
    }

    /**
     * Tier 1: Double-click or rapid duplicate checkout requests are handled idempotently.
     */
    public function test_rapid_duplicate_checkout_requests_handled_idempotently(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();

        $payload = [
            'customer_name' => 'Rapid Clicker',
            'customer_phone' => '22998811',
            'payment_method' => 'd17',
        ];

        // First click/request
        $response1 = $this->post('/p/' . $product->slug . '/checkout', $payload);
        $response1->assertRedirect();

        // Second click/request immediately following
        $response2 = $this->post('/p/' . $product->slug . '/checkout', $payload);

        // System must handle duplicate request idempotently:
        // Only ONE order must exist in database for this checkout submission
        $orderCount = Order::where('customer_phone', '22998811')->count();
        $this->assertEquals(1, $orderCount, 'Double-click must not create duplicate orders in the database');

        // Second response should gracefully redirect without 500 error
        $this->assertTrue($response2->isRedirect());
    }

    /**
     * Tier 1 & Tier 2: Generated tracking codes follow ORD-XXXXXXXX format.
     */
    public function test_generated_tracking_codes_follow_ord_format(): void
    {
        $product = Product::first();

        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Format Checker',
            'customer_phone' => '20123456',
            'payment_method' => 'd17',
        ]);

        $order = Order::where('customer_phone', '20123456')->latest()->first();
        $this->assertNotNull($order);

        // Tracking code must start with ORD- followed by uppercase alphanumeric characters (6 to 10 chars)
        $this->assertMatchesRegularExpression('/^ORD-[A-Z0-9]{6,10}$/', $order->tracking_code);
    }

    /**
     * Tier 2: Generated tracking codes are unique across multiple rapid orders (collision resistance).
     */
    public function test_generated_tracking_codes_are_unique_across_rapid_orders(): void
    {
        $product = Product::first();
        $trackingCodes = [];

        for ($i = 1; $i <= 15; $i++) {
            $response = $this->post('/p/' . $product->slug . '/checkout', [
                'customer_name' => 'Unique User ' . $i,
                'customer_phone' => '211122' . str_pad((string)$i, 2, '0', STR_PAD_LEFT),
                'payment_method' => 'd17',
            ]);

            $order = Order::where('customer_name', 'Unique User ' . $i)->first();
            $this->assertNotNull($order);
            $trackingCodes[] = $order->tracking_code;
        }

        // All 15 tracking codes must be distinct
        $this->assertCount(15, array_unique($trackingCodes));
    }

    /**
     * Tier 1: WhatsApp chat URLs are generated cleanly as https://wa.me/ without raw emojis.
     */
    public function test_whatsapp_chat_url_is_clean_wa_me_link_without_raw_emojis(): void
    {
        $product = Product::first();

        $order = Order::create([
            'tracking_code' => 'ORD-WATEST1',
            'type' => 'digital_subscription',
            'customer_name' => 'Ahmed Trabelsi',
            'customer_phone' => '22111333',
            'subtotal' => 30.00,
            'total_amount' => 30.00,
            'payment_method' => 'd17',
            'status' => 'pending_payment',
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

        $url = $order->whatsapp_chat_url;

        // Must be clean wa.me link with international prefix 216
        $this->assertStringStartsWith('https://wa.me/21622111333', $url);

        // Decoded URL parameters must NOT contain any raw Unicode emojis
        $decodedUrl = urldecode($url);

        // Common emoji Unicode ranges to detect raw emojis:
        // Miscellaneous Symbols & Pictographs, Emoticons, Transport/Map, Supplemental Symbols, Flags
        $emojiRegex = '/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}\x{1F900}-\x{1F9FF}\x{1F1E0}-\x{1F1FF}]/u';

        $this->assertDoesNotMatchRegularExpression(
            $emojiRegex,
            $decodedUrl,
            'WhatsApp chat URL message must strictly follow Zero Raw Emoji mandate (no 👋, 🔥, etc.)'
        );

        // Order reference and customer name must be in the message
        $this->assertStringContainsString('ORD-WATEST1', $decodedUrl);
        $this->assertStringContainsString('Ahmed Trabelsi', $decodedUrl);
    }

    /**
     * Tier 2: Tracking page WhatsApp link renders without raw emojis in HTML.
     */
    public function test_tracking_page_whatsapp_contact_has_no_raw_emojis(): void
    {
        $order = Order::create([
            'tracking_code' => 'ORD-WAPAGE1',
            'type' => 'physical',
            'customer_name' => 'Bilel Riahi',
            'customer_phone' => '50123456',
            'wilaya' => 'Tunis',
            'delegation' => 'La Marsa',
            'address' => 'Avenue Bourguiba',
            'subtotal' => 45.00,
            'shipping_cost' => 7.00,
            'total_amount' => 52.00,
            'payment_method' => 'cod',
            'status' => 'pending_payment',
        ]);

        $response = $this->withSession([
            'verified_tracking_' . $order->tracking_code => true,
        ])->get('/track/' . $order->tracking_code);

        $response->assertStatus(200);

        $emojiRegex = '/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}\x{1F900}-\x{1F9FF}\x{1F1E0}-\x{1F1FF}]/u';

        $this->assertDoesNotMatchRegularExpression(
            $emojiRegex,
            $response->getContent(),
            'Tracking page HTML must not contain raw Unicode emojis'
        );
    }

    /**
     * Tier 4: End-to-end digital subscription purchase journey.
     */
    public function test_tier4_end_to_end_digital_subscription_purchase_journey(): void
    {
        Storage::fake('public');

        $product = Product::where('type', 'digital_subscription')->first();
        $payment = PaymentMethod::where('code', 'd17')->first();

        // 1. Customer places order
        $checkoutResponse = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Youssef Chahed',
            'customer_phone' => '22556677',
            'customer_email' => 'youssef@chahed.tn',
            'payment_method' => $payment->code,
        ]);

        $order = Order::where('customer_phone', '22556677')->latest()->first();
        $this->assertNotNull($order);
        $checkoutResponse->assertRedirect('/track/' . $order->tracking_code);

        // 2. Customer uploads payment receipt
        $receiptFile = UploadedFile::fake()->image('d17_receipt.jpg');
        $uploadResponse = $this->post('/track/' . $order->tracking_code . '/receipt', [
            'payment_receipt' => $receiptFile,
        ]);
        $uploadResponse->assertRedirect();

        $order->refresh();
        $this->assertNotNull($order->payment_receipt_path);
        $this->assertEquals('uploaded', $order->payment_status);

        // 3. Admin delivers credentials
        $order->update([
            'status' => 'delivered',
            'payment_status' => 'verified',
            'digital_credentials' => 'Login: youssef_stream@spons.pro | Pin: 4321',
        ]);

        // 4. Customer accesses tracking with verified session and retrieves credentials
        $trackResponse = $this->withSession([
            'verified_tracking_' . $order->tracking_code => true,
        ])->get('/track/' . $order->tracking_code);

        $trackResponse->assertStatus(200);
        $trackResponse->assertSee('youssef_stream@spons.pro');
        $trackResponse->assertSee('4321');
    }

    /**
     * Tier 4: End-to-end physical Cash on Delivery (COD) purchase journey.
     */
    public function test_tier4_end_to_end_physical_cod_purchase_journey(): void
    {
        $product = Product::where('type', 'physical')->first();
        $initialStock = $product->stock_quantity;

        // Customer completes physical COD order
        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Fatma Ben Amor',
            'customer_phone' => '98112233',
            'customer_email' => 'fatma@amor.tn',
            'wilaya' => 'Monastir',
            'delegation' => 'Skanes',
            'address' => 'Boulevard Habib Bourguiba, Immeuble Ribat',
            'payment_method' => 'cod',
        ]);

        $order = Order::where('customer_phone', '98112233')->latest()->first();
        $this->assertNotNull($order);

        // Verifications
        $this->assertEquals('Monastir', $order->wilaya);
        $this->assertEquals('Skanes', $order->delegation);
        $this->assertEquals('cod', $order->payment_method);
        $this->assertEquals('pending_payment', $order->status);

        // Total must include shipping fee
        $this->assertTrue($order->total_amount > $order->subtotal);

        // Stock must have decremented
        $this->assertEquals($initialStock - 1, $product->fresh()->stock_quantity);

        // Tracking page loads cleanly
        $trackResponse = $this->withSession([
            'verified_tracking_' . $order->tracking_code => true,
        ])->get('/track/' . $order->tracking_code);

        $trackResponse->assertStatus(200);
        $trackResponse->assertSee('Monastir');
        $trackResponse->assertSee('Skanes');
    }
}
