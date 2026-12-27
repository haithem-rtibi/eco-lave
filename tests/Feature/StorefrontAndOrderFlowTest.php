<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StorefrontAndOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_loads_and_displays_products(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Abonnements Digitaux');
        $response->assertSee('Produits Physiques');
    }

    public function test_single_product_landing_page_loads(): void
    {
        $product = Product::first();

        $response = $this->get('/p/' . $product->slug);

        $response->assertStatus(200);
        $response->assertSee($product->title);
        $response->assertSee('Vos Coordonnées');
        $response->assertSee('Mode de Paiement');
    }

    public function test_digital_order_placement_and_tracking_redirection(): void
    {
        Storage::fake('public');

        $product = Product::where('type', 'digital_subscription')->first();
        $payment = PaymentMethod::where('code', 'd17')->first();

        $fakeReceipt = UploadedFile::fake()->image('recu_d17.jpg');

        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Foulen Ben Foulen',
            'customer_phone' => '22111333',
            'customer_email' => 'foulen@test.tn',
            'payment_method' => $payment->code,
            'payment_receipt' => $fakeReceipt,
            'order_notes' => 'Merci de livrer rapidement sur WhatsApp',
        ]);

        $order = Order::latest()->first();

        $this->assertNotNull($order);
        $this->assertEquals('Foulen Ben Foulen', $order->customer_name);
        $this->assertEquals('22111333', $order->customer_phone);
        $this->assertEquals('d17', $order->payment_method);
        $this->assertNull($order->payment_receipt_path); // Receipts are now cleanly attached on the tracking page

        $response->assertRedirect('/track/' . $order->tracking_code);
    }

    public function test_physical_order_placement_with_tunisian_wilaya(): void
    {
        $product = Product::where('type', 'physical')->first();
        $payment = PaymentMethod::where('code', 'cod')->first();

        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Kais Saidi',
            'customer_phone' => '98765432',
            'customer_email' => 'kais@test.tn',
            'wilaya' => 'Sousse',
            'delegation' => 'Hammam Sousse',
            'address' => 'Route Touristique, Résidence Les Palmiers',
            'payment_method' => $payment->code,
        ]);

        $order = Order::latest()->first();

        $this->assertNotNull($order);
        $this->assertEquals('Kais Saidi', $order->customer_name);
        $this->assertEquals('Sousse', $order->wilaya);
        $this->assertEquals('Hammam Sousse', $order->delegation);
        $this->assertEquals('cod', $order->payment_method);

        $response->assertRedirect('/track/' . $order->tracking_code);
    }

    public function test_order_tracking_page_displays_details_and_whatsapp_link(): void
    {
        $product = Product::first();

        $order = Order::create([
            'tracking_code' => 'ORD-TEST1',
            'type' => $product->type,
            'customer_name' => 'Amine Trabelsi',
            'customer_phone' => '25123456',
            'customer_email' => 'amine@test.tn',
            'subtotal' => $product->price,
            'total_amount' => $product->price,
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

        $response = $this->get('/track/' . $order->tracking_code);

        $response->assertStatus(200);
        $response->assertSee($order->tracking_code);
        $response->assertSee($order->customer_name);
        $response->assertSee('Contacter notre Support sur WhatsApp');
    }

    public function test_receipt_upload_from_tracking_page(): void
    {
        Storage::fake('public');

        $order = Order::create([
            'tracking_code' => 'ORD-TEST2',
            'type' => 'digital_subscription',
            'customer_name' => 'Yassine Karray',
            'customer_phone' => '21999888',
            'subtotal' => 20.00,
            'total_amount' => 20.00,
            'payment_method' => 'd17',
            'status' => 'pending_payment',
        ]);

        $fakeReceipt = UploadedFile::fake()->image('d17_screenshot.png');

        $response = $this->post('/track/' . $order->tracking_code . '/receipt', [
            'payment_receipt' => $fakeReceipt,
        ]);

        $order->refresh();

        $this->assertNotNull($order->payment_receipt_path);
        $this->assertEquals('processing', $order->status);
        $response->assertRedirect();
    }

    public function test_filament_admin_login_page_accessible(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertSee('admin');
    }

    public function test_language_switcher_and_arabic_rtl(): void
    {
        $response = $this->get('/lang/ar');
        $response->assertRedirect();
        $response->assertSessionHas('locale', 'ar');

        $storefront = $this->withSession(['locale' => 'ar'])->get('/');
        $storefront->assertStatus(200);
        $storefront->assertSee('dir="rtl"', false);
        $storefront->assertSee('اشتراكات رقمية');

        $derja = $this->withSession(['locale' => 'tn'])->get('/');
        $derja->assertStatus(200);
        $derja->assertSee('أبونمانات ديجيتال');
    }

    public function test_sitemap_xml_generates_valid_urls(): void
    {
        $product = Product::first();

        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/xml; charset=UTF-8');
        $response->assertSee('<urlset', false);
        $response->assertSee('/p/' . $product->slug, false);
    }

    public function test_faqs_display_on_product_page(): void
    {
        $product = Product::first();

        $response = $this->get('/p/' . $product->slug);
        $response->assertStatus(200);
        $response->assertSee('Questions Fréquentes');
        $response->assertSee('FAQPage');
    }

    public function test_admin_system_updates_page_accessible_for_authenticated_admin(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        $response = $this->actingAs($user)->get('/admin/system-updates');
        $response->assertStatus(200);
        $response->assertSee('Mises à jour');
        $response->assertSee('v' . config('app.version', '1.9.2'));
    }

    public function test_footer_displays_application_version(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('v' . config('app.version', '1.2.0'));
    }

    public function test_payment_methods_filtered_by_product_type(): void
    {
        $digitalProduct = Product::where('type', 'digital_subscription')->first();
        $physicalProduct = Product::where('type', 'physical')->first();

        // Digital product page should show D17 and hide COD
        $digitalResponse = $this->get('/p/' . $digitalProduct->slug);
        $digitalResponse->assertStatus(200);
        $digitalResponse->assertSee('D17');
        $digitalResponse->assertDontSee('Paiement à la livraison (Espèces)');

        // Physical product page should show COD
        $physicalResponse = $this->get('/p/' . $physicalProduct->slug);
        $physicalResponse->assertStatus(200);
        $physicalResponse->assertSee('Paiement à la livraison (Espèces)');
    }

    public function test_security_headers_are_attached_to_responses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_storage_route_blocks_path_traversal_and_forbidden_extensions(): void
    {
        Storage::fake('public');

        // Path traversal attempts must be blocked (403 or 404)
        $traversal1 = $this->get('/storage/sub/../secret.txt');
        $this->assertTrue(in_array($traversal1->status(), [403, 404]));

        $traversal2 = $this->get('/storage/../.env');
        $this->assertTrue(in_array($traversal2->status(), [403, 404]));

        // Forbidden file extensions must return 403
        $this->get('/storage/evil.php')->assertStatus(403);
        $this->get('/storage/shell.sh')->assertStatus(403);
        $this->get('/storage/dump.sql')->assertStatus(403);

        // Legitimate existing public file must be served
        Storage::disk('public')->put('test.jpg', 'fake-image-bytes');
        $response = $this->get('/storage/test.jpg');
        $response->assertStatus(200);
    }

    public function test_upload_receipt_rejected_on_closed_or_delivered_order(): void
    {
        Storage::fake('public');

        $order = Order::create([
            'tracking_code' => 'ORD-DELIV1',
            'type' => 'digital_subscription',
            'customer_name' => 'Foulen Test',
            'customer_phone' => '22111333',
            'subtotal' => 30.00,
            'shipping_cost' => 0.00,
            'total_amount' => 30.00,
            'payment_method' => 'd17',
            'payment_status' => 'verified',
            'status' => 'delivered',
            'digital_credentials' => 'Email: test@netflix.com',
        ]);

        $fakeReceipt = UploadedFile::fake()->image('late_receipt.png');

        $response = $this->post('/track/' . $order->tracking_code . '/receipt', [
            'payment_receipt' => $fakeReceipt,
        ]);

        $response->assertSessionHas('error');
        $order->refresh();
        $this->assertNull($order->payment_receipt_path);
        $this->assertEquals('delivered', $order->status);
    }
}
