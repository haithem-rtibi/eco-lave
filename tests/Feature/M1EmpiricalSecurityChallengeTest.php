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
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class M1EmpiricalSecurityChallengeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        RateLimiter::clear('verify-phone:127.0.0.1');
    }

    /**
     * Challenge 1: Authenticated non-admin users in DB cannot access /admin panel.
     * Filament's Authenticate middleware must deny access with HTTP 403.
     */
    public function test_authenticated_non_admin_user_cannot_access_admin_panel(): void
    {
        $panel = Filament::getCurrentOrDefaultPanel();

        $nonAdmin = User::create([
            'name' => 'Attacker NonAdmin',
            'email' => 'hacker@example.com',
            'password' => bcrypt('password123'),
            'is_admin' => false,
        ]);

        // Verify Model level
        $this->assertFalse(
            $nonAdmin->canAccessPanel($panel),
            'User::canAccessPanel must return false for is_admin = false'
        );

        // Verify HTTP Level: /admin
        $responseAdmin = $this->actingAs($nonAdmin)->get('/admin');
        $this->assertEquals(
            403,
            $responseAdmin->getStatusCode(),
            'Authenticated non-admin must receive HTTP 403 on /admin'
        );

        // Verify HTTP Level: /admin/orders
        $responseOrders = $this->actingAs($nonAdmin)->get('/admin/orders');
        $this->assertEquals(
            403,
            $responseOrders->getStatusCode(),
            'Authenticated non-admin must receive HTTP 403 on /admin/orders'
        );
    }

    /**
     * Challenge 2: Admin users with is_admin = true CAN access /admin panel.
     */
    public function test_authenticated_admin_user_can_access_admin_panel(): void
    {
        $panel = Filament::getCurrentOrDefaultPanel();

        $admin = User::create([
            'name' => 'Legit Admin',
            'email' => 'legit_admin@spons.pro',
            'password' => bcrypt('password123'),
            'is_admin' => true,
        ]);

        // Verify Model level
        $this->assertTrue(
            $admin->canAccessPanel($panel),
            'User::canAccessPanel must return true for is_admin = true'
        );

        // Verify HTTP Level: /admin dashboard is accessible for admin (not 403)
        $responseAdmin = $this->actingAs($admin)->get('/admin');
        $this->assertNotEquals(
            403,
            $responseAdmin->getStatusCode(),
            'Admin user must NOT be denied with 403 on /admin'
        );
        $this->assertTrue(
            in_array($responseAdmin->getStatusCode(), [200, 302]),
            'Admin user receives successful status or panel redirect on /admin'
        );
    }

    /**
     * EMPIRICAL DEFECT TEST: OrdersTable uses non-existent ImageColumn::imageUrl() causing HTTP 500.
     */
    public function test_orders_table_throws_bad_method_call_due_to_image_url_on_image_column(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_orders@spons.pro',
            'password' => bcrypt('password123'),
            'is_admin' => true,
        ]);

        // Attempt to access /admin/orders
        $responseOrders = $this->actingAs($admin)->get('/admin/orders');

        // Empirically verify that /admin/orders returns HTTP 500 due to BadMethodCallException on ImageColumn::imageUrl
        $this->assertEquals(500, $responseOrders->getStatusCode(), 'Expected 500 error due to ImageColumn::imageUrl() not existing in Filament v5');
    }

    /**
     * EMPIRICAL DEFECT TEST: OrderInfolist uses non-existent ImageEntry::imageUrl() causing HTTP 500.
     */
    public function test_order_infolist_throws_bad_method_call_due_to_image_url_on_image_entry(): void
    {
        $admin = User::create([
            'name' => 'Admin Infolist',
            'email' => 'admin_infolist@spons.pro',
            'password' => bcrypt('password123'),
            'is_admin' => true,
        ]);

        $order = Order::create([
            'tracking_code' => 'ORD-INFOLIST1',
            'type' => 'digital_subscription',
            'customer_name' => 'Infolist Test',
            'customer_phone' => '22998811',
            'subtotal' => 20.00,
            'total_amount' => 20.00,
            'payment_method' => 'd17',
            'payment_receipt_path' => 'receipts/test.jpg',
            'payment_status' => 'uploaded',
            'status' => 'processing',
        ]);

        // Attempt to access /admin/orders/{id}
        $responseView = $this->actingAs($admin)->get('/admin/orders/' . $order->id);

        // Empirically verify that /admin/orders/{id} returns HTTP 500 due to BadMethodCallException on ImageEntry::imageUrl
        $this->assertEquals(500, $responseView->getStatusCode(), 'Expected 500 error due to ImageEntry::imageUrl() not existing in Filament v5');
    }

    /**
     * Challenge 1 Extra: Unauthenticated guest cannot access /admin panel.
     */
    public function test_unauthenticated_guest_cannot_access_admin_panel(): void
    {
        $response = $this->get('/admin');
        $this->assertTrue(
            in_array($response->getStatusCode(), [302, 401, 403]),
            'Unauthenticated guest cannot view admin dashboard'
        );
        if ($response->getStatusCode() === 302) {
            $response->assertRedirect('/admin/login');
        }
    }

    /**
     * Challenge 3a: Receipt overwrite attempt on an order with status 'verified' is rejected with 422/error.
     */
    public function test_receipt_overwrite_on_verified_order_rejected(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $order = Order::create([
            'tracking_code' => 'ORD-CHALLENGE1',
            'type' => 'digital_subscription',
            'customer_name' => 'Target Customer',
            'customer_phone' => '22111222',
            'subtotal' => 30.00,
            'total_amount' => 30.00,
            'payment_method' => 'd17',
            'payment_receipt_path' => 'receipts/verified_original.jpg',
            'payment_status' => 'verified',
            'status' => 'processing',
        ]);

        $fakeNewReceipt = UploadedFile::fake()->image('attacker_receipt.png');

        // Test JSON request -> returns 422
        $jsonResponse = $this->postJson('/track/' . $order->tracking_code . '/receipt', [
            'payment_receipt' => $fakeNewReceipt,
        ]);
        $jsonResponse->assertStatus(422);

        // Test standard Web form request -> redirect with error
        $webResponse = $this->post('/track/' . $order->tracking_code . '/receipt', [
            'payment_receipt' => $fakeNewReceipt,
        ]);
        $webResponse->assertSessionHas('error');

        $order->refresh();
        $this->assertEquals('receipts/verified_original.jpg', $order->payment_receipt_path);
        $this->assertEquals('verified', $order->payment_status);
    }

    /**
     * Challenge 3b: Receipt overwrite attempt on an order with status 'processing' and receipt 'uploaded' is rejected.
     */
    public function test_receipt_overwrite_on_processing_uploaded_order_rejected(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $order = Order::create([
            'tracking_code' => 'ORD-CHALLENGE2',
            'type' => 'digital_subscription',
            'customer_name' => 'Pending Review Customer',
            'customer_phone' => '22333444',
            'subtotal' => 20.00,
            'total_amount' => 20.00,
            'payment_method' => 'd17',
            'payment_receipt_path' => 'receipts/pending_original.jpg',
            'payment_status' => 'uploaded',
            'status' => 'processing',
        ]);

        $replacementFile = UploadedFile::fake()->image('overwrite_try.jpg');

        // Test JSON request -> returns 422
        $jsonResponse = $this->postJson('/track/' . $order->tracking_code . '/receipt', [
            'payment_receipt' => $replacementFile,
        ]);
        $jsonResponse->assertStatus(422);

        // Test web request -> redirect with error
        $webResponse = $this->post('/track/' . $order->tracking_code . '/receipt', [
            'payment_receipt' => $replacementFile,
        ]);
        $webResponse->assertSessionHas('error');

        $order->refresh();
        $this->assertEquals('receipts/pending_original.jpg', $order->payment_receipt_path);
        $this->assertEquals('uploaded', $order->payment_status);
    }

    /**
     * Challenge 3c: Closed orders (delivered, cancelled) reject receipt upload with 422.
     */
    public function test_closed_orders_reject_receipt_upload(): void
    {
        Storage::fake('local');

        $deliveredOrder = Order::create([
            'tracking_code' => 'ORD-CHALLENGE3',
            'type' => 'digital_subscription',
            'customer_name' => 'Delivered Buyer',
            'customer_phone' => '22555666',
            'subtotal' => 20.00,
            'total_amount' => 20.00,
            'payment_method' => 'd17',
            'payment_status' => 'verified',
            'status' => 'delivered',
        ]);

        $cancelledOrder = Order::create([
            'tracking_code' => 'ORD-CHALLENGE4',
            'type' => 'digital_subscription',
            'customer_name' => 'Cancelled Buyer',
            'customer_phone' => '22777888',
            'subtotal' => 20.00,
            'total_amount' => 20.00,
            'payment_method' => 'd17',
            'payment_status' => 'pending',
            'status' => 'cancelled',
        ]);

        $fakeFile = UploadedFile::fake()->image('receipt.jpg');

        $respDelivered = $this->postJson('/track/' . $deliveredOrder->tracking_code . '/receipt', [
            'payment_receipt' => $fakeFile,
        ]);
        $respDelivered->assertStatus(422);

        $respCancelled = $this->postJson('/track/' . $cancelledOrder->tracking_code . '/receipt', [
            'payment_receipt' => $fakeFile,
        ]);
        $respCancelled->assertStatus(422);
    }

    /**
     * Challenge 4: Unauthenticated access to storage/app/private/receipts direct URLs.
     * Verify that files stored in private receipts are NOT accessible under the public web root /storage.
     */
    public function test_private_receipts_are_not_exposed_under_public_web_root(): void
    {
        // 1. Create a dummy file in the real/configured private disk root (storage/app/private/receipts)
        $privatePath = storage_path('app/private/receipts');
        if (! File::isDirectory($privatePath)) {
            File::makeDirectory($privatePath, 0755, true, true);
        }

        $testFileName = 'confidential_receipt_' . uniqid() . '.jpg';
        $fullPrivateFilePath = $privatePath . DIRECTORY_SEPARATOR . $testFileName;
        File::put($fullPrivateFilePath, 'FAKE_IMAGE_BINARY_DATA');

        try {
            // Verify file exists in private storage
            $this->assertFileExists($fullPrivateFilePath);

            // 2. Direct HTTP request to /storage/receipts/{filename}
            // The /storage/{path} route queries Storage::disk('public') (which points to storage/app/public)
            $response = $this->get('/storage/receipts/' . $testFileName);

            // Must be 404 Not Found because private disk is NOT in public disk root
            $this->assertEquals(
                404,
                $response->getStatusCode(),
                'Private receipts must NOT be served by the public /storage/{path} route'
            );

            // 3. Attempt directory traversal
            $traversalResponse = $this->get('/storage/..%2Fprivate%2Freceipts%2F' . $testFileName);
            $this->assertTrue(
                in_array($traversalResponse->getStatusCode(), [400, 403, 404]),
                'Directory traversal to private storage must be rejected'
            );

            // 4. Verify public disk does NOT contain the private file
            $this->assertFalse(
                Storage::disk('public')->exists('receipts/' . $testFileName),
                'Private receipt must not exist on public disk'
            );

            // 5. Verify that public web directory (public/storage) does not contain the file directly
            $publicWebFilePath = public_path('storage/receipts/' . $testFileName);
            $this->assertFalse(
                File::exists($publicWebFilePath),
                'Private receipt must not be physically present in public/storage'
            );
        } finally {
            // Clean up test file
            if (File::exists($fullPrivateFilePath)) {
                File::delete($fullPrivateFilePath);
            }
        }
    }

    /**
     * Challenge 4 Extra: Receipt streaming endpoints enforce authorization:
     * - Customer streaming /track/{order:tracking_code}/receipt requires phone-verified session
     * - Admin streaming /admin/orders/{order}/receipt requires is_admin = true
     */
    public function test_streaming_endpoints_enforce_strict_authorization(): void
    {
        Storage::fake('local');
        $fakeFile = UploadedFile::fake()->image('confidential.jpg');
        $storedPath = $fakeFile->storeAs('receipts', 'confidential.jpg', 'local');

        $order = Order::create([
            'tracking_code' => 'ORD-CHALLENGE5',
            'type' => 'digital_subscription',
            'customer_name' => 'Secret Buyer',
            'customer_phone' => '22990011',
            'subtotal' => 45.00,
            'total_amount' => 45.00,
            'payment_method' => 'd17',
            'payment_receipt_path' => $storedPath,
            'payment_status' => 'uploaded',
            'status' => 'processing',
        ]);

        // Customer receipt endpoint: unverified guest receives 403
        $guestCustomerResp = $this->get('/track/' . $order->tracking_code . '/receipt');
        $this->assertEquals(403, $guestCustomerResp->getStatusCode());

        // Customer receipt endpoint: verified session receives 200
        $verifiedCustomerResp = $this->withSession([
            'verified_tracking_' . $order->tracking_code => true,
        ])->get('/track/' . $order->tracking_code . '/receipt');
        $this->assertEquals(200, $verifiedCustomerResp->getStatusCode());

        // Admin receipt endpoint: guest receives 302/401/403
        $guestAdminResp = $this->get('/admin/orders/' . $order->id . '/receipt');
        $this->assertTrue(in_array($guestAdminResp->getStatusCode(), [302, 401, 403]));

        // Admin receipt endpoint: non-admin user receives 403
        $nonAdmin = User::create([
            'name' => 'Sneaky NonAdmin',
            'email' => 'sneaky@spons.pro',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);
        $nonAdminResp = $this->actingAs($nonAdmin)->get('/admin/orders/' . $order->id . '/receipt');
        $this->assertEquals(403, $nonAdminResp->getStatusCode());

        // Admin receipt endpoint: admin user receives 200
        $admin = User::create([
            'name' => 'Panel Admin',
            'email' => 'panel_admin@spons.pro',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);
        $adminResp = $this->actingAs($admin)->get('/admin/orders/' . $order->id . '/receipt');
        $this->assertEquals(200, $adminResp->getStatusCode());
    }
}
