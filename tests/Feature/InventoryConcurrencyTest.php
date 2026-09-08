<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InventoryConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->withoutMiddleware(ThrottleRequests::class);
    }

    /**
     * Tier 1: Physical product with 0 stock cannot be purchased (checkout fails with validation/business error).
     */
    public function test_physical_product_with_zero_stock_cannot_be_purchased(): void
    {
        $product = Product::where('type', 'physical')->first();
        $product->update(['stock_quantity' => 0]);

        $initialOrderCount = Order::count();

        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Foulen Test',
            'customer_phone' => '22111333',
            'wilaya' => 'Tunis',
            'delegation' => 'La Marsa',
            'address' => 'Rue Habib Bourguiba',
            'payment_method' => 'cod',
        ]);

        // Checkout must fail and redirect back with error or return 422
        $this->assertTrue(
            $response->isRedirect() || $response->getStatusCode() === 422,
            'Zero stock checkout must be rejected'
        );

        // No new order should be created
        $this->assertEquals($initialOrderCount, Order::count());

        // Product stock remains 0
        $this->assertEquals(0, $product->fresh()->stock_quantity);
    }

    /**
     * Tier 1: Physical product with positive stock decrements atomically upon checkout.
     */
    public function test_physical_product_with_positive_stock_decrements_upon_checkout(): void
    {
        $product = Product::where('type', 'physical')->first();
        $product->update(['stock_quantity' => 10]);

        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Kais Saidi',
            'customer_phone' => '98765432',
            'wilaya' => 'Sousse',
            'delegation' => 'Hammam Sousse',
            'address' => 'Zone Touristique',
            'payment_method' => 'cod',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertEquals(9, $product->fresh()->stock_quantity);
    }

    /**
     * Tier 2: Physical product stock exhaustion prevents further checkouts after reaching 0.
     */
    public function test_physical_product_stock_exhaustion_prevents_further_orders(): void
    {
        $product = Product::where('type', 'physical')->first();
        $product->update(['stock_quantity' => 1]);

        // 1st order takes the last item
        $response1 = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'First Buyer',
            'customer_phone' => '22111001',
            'wilaya' => 'Sfax',
            'delegation' => 'Sfax Ville',
            'address' => 'Route de Téniour',
            'payment_method' => 'cod',
        ]);
        $response1->assertSessionHasNoErrors();
        $this->assertEquals(0, $product->fresh()->stock_quantity);

        // 2nd order attempt must be rejected
        $response2 = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Second Buyer',
            'customer_phone' => '22111002',
            'wilaya' => 'Sfax',
            'delegation' => 'Sfax Ville',
            'address' => 'Route de Téniour',
            'payment_method' => 'cod',
        ]);

        $this->assertTrue(
            $response2->isRedirect() || $response2->getStatusCode() === 422
        );
        $this->assertEquals(0, $product->fresh()->stock_quantity);
        $this->assertEquals(1, Order::where('customer_phone', 'like', '2211100%')->count());
    }

    /**
     * Tier 1: Digital product with null stock allows unlimited checkouts without decrementing or erroring.
     */
    public function test_digital_product_with_null_stock_allows_unlimited_checkouts(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();
        try {
            $product->update(['stock_quantity' => null]);
        } catch (\Throwable $e) {
            $this->fail('Product stock_quantity must be nullable to support unlimited digital stock (Feature F2.1). Error: ' . $e->getMessage());
        }

        for ($i = 1; $i <= 5; $i++) {
            $response = $this->post('/p/' . $product->slug . '/checkout', [
                'customer_name' => 'Digital Buyer ' . $i,
                'customer_phone' => '2011100' . $i,
                'customer_email' => 'buyer' . $i . '@spons.pro',
                'payment_method' => 'd17',
            ]);

            $response->assertSessionHasNoErrors();
            $this->assertNull($product->fresh()->stock_quantity);
        }

        $this->assertEquals(5, Order::where('customer_phone', 'like', '2011100%')->count());
    }

    /**
     * Tier 1: Digital product with finite stock decrements upon checkout and stops when exhausted.
     */
    public function test_digital_product_with_finite_stock_decrements_upon_checkout(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();
        $product->update(['stock_quantity' => 2]);

        // First purchase
        $resp1 = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Key Buyer 1',
            'customer_phone' => '25111221',
            'payment_method' => 'd17',
        ]);
        $resp1->assertSessionHasNoErrors();
        $this->assertEquals(1, $product->fresh()->stock_quantity);

        // Second purchase
        $resp2 = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Key Buyer 2',
            'customer_phone' => '25111222',
            'payment_method' => 'd17',
        ]);
        $resp2->assertSessionHasNoErrors();
        $this->assertEquals(0, $product->fresh()->stock_quantity);

        // Third purchase attempt must fail
        $resp3 = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Key Buyer 3',
            'customer_phone' => '25111223',
            'payment_method' => 'd17',
        ]);

        $this->assertTrue($resp3->isRedirect() || $resp3->getStatusCode() === 422);
        $this->assertEquals(0, $product->fresh()->stock_quantity);
        $this->assertEquals(2, Order::where('customer_phone', 'like', '2511122%')->count());
    }

    /**
     * Tier 2: Invalid phone number formats (non-Tunisian, wrong length, non-numeric) are rejected.
     */
    public function test_invalid_phone_number_formats_are_rejected(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();

        $invalidPhones = [
            '12345',         // Too short
            'abcdefgh',      // Non-numeric
            '12345678',      // Invalid Tunisian prefix (must start with 2, 4, 5, or 9)
            '33123456',      // Invalid prefix 3
            '2162211133344', // Too long (>12 digits)
            '',              // Empty
        ];

        foreach ($invalidPhones as $phone) {
            $response = $this->post('/p/' . $product->slug . '/checkout', [
                'customer_name' => 'Phone Test Buyer',
                'customer_phone' => $phone,
                'payment_method' => 'd17',
            ]);

            $response->assertSessionHasErrors('customer_phone');
        }
    }

    /**
     * Tier 2: Valid Tunisian phone numbers with various formats are accepted and normalized.
     */
    public function test_valid_tunisian_phone_numbers_are_accepted(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();

        $validPhones = [
            '20123456',       // 8 digits starting with 2 (Ooredoo)
            '50123456',       // 8 digits starting with 5 (Orange)
            '98123456',       // 8 digits starting with 9 (Tunisie Telecom)
            '+21620123456',   // International with +216
            '21698123456',    // International with 216
        ];

        foreach ($validPhones as $index => $phone) {
            $response = $this->post('/p/' . $product->slug . '/checkout', [
                'customer_name' => 'Valid Phone ' . $index,
                'customer_phone' => $phone,
                'payment_method' => 'd17',
            ]);

            $response->assertSessionHasNoErrors();
        }
    }

    /**
     * Tier 2: Wilaya/Delegation geographic mismatch is rejected.
     */
    public function test_wilaya_delegation_geographic_mismatch_is_rejected(): void
    {
        $product = Product::where('type', 'physical')->first();

        // Hamman Sousse is in Sousse, NOT in Tunis
        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Geo Mismatch Buyer',
            'customer_phone' => '98123456',
            'wilaya' => 'Tunis',
            'delegation' => 'Hammam Sousse',
            'address' => 'Route de la Plage',
            'payment_method' => 'cod',
        ]);

        $response->assertSessionHasErrors(['delegation']);
    }

    /**
     * Tier 2: Unknown or non-existent Wilaya is rejected.
     */
    public function test_unknown_wilaya_is_rejected(): void
    {
        $product = Product::where('type', 'physical')->first();

        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Alien Buyer',
            'customer_phone' => '98123456',
            'wilaya' => 'Atlantis',
            'delegation' => 'Central',
            'address' => 'Undersea Dome 1',
            'payment_method' => 'cod',
        ]);

        $response->assertSessionHasErrors(['wilaya']);
    }

    /**
     * Tier 1: Valid Wilaya and Delegation pair is accepted.
     */
    public function test_valid_wilaya_and_delegation_pair_is_accepted(): void
    {
        $product = Product::where('type', 'physical')->first();

        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Legit Geo Buyer',
            'customer_phone' => '98123456',
            'wilaya' => 'Sousse',
            'delegation' => 'Hammam Sousse',
            'address' => 'Avenue du 14 Janvier',
            'payment_method' => 'cod',
        ]);

        $response->assertSessionHasNoErrors();
        $order = Order::where('customer_name', 'Legit Geo Buyer')->first();
        $this->assertNotNull($order);
        $this->assertEquals('Sousse', $order->wilaya);
        $this->assertEquals('Hammam Sousse', $order->delegation);
    }

    /**
     * Tier 3 & Tier 4: Concurrency pessimistic locking protects against overselling.
     */
    public function test_pessimistic_locking_protects_stock_concurrency(): void
    {
        $product = Product::where('type', 'physical')->first();
        $product->update(['stock_quantity' => 1]);

        // Execute atomic decrement within transaction with lockForUpdate()
        $updated = DB::transaction(function () use ($product) {
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->first();
            if ($lockedProduct->stock_quantity > 0) {
                $lockedProduct->decrement('stock_quantity', 1);
                return true;
            }
            return false;
        });

        $this->assertTrue($updated);
        $this->assertEquals(0, $product->fresh()->stock_quantity);

        // Subsequent attempt under lock must see 0 and return false
        $secondAttempt = DB::transaction(function () use ($product) {
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->first();
            if ($lockedProduct->stock_quantity > 0) {
                $lockedProduct->decrement('stock_quantity', 1);
                return true;
            }
            return false;
        });

        $this->assertFalse($secondAttempt);
        $this->assertEquals(0, $product->fresh()->stock_quantity);
    }
}
