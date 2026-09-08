<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Tests\TestCase;

class CustomProductFieldsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->withoutMiddleware(ThrottleRequests::class);
    }

    /**
     * Tier 1: Dynamic custom fields configured on product are rendered on /p/{slug}.
     */
    public function test_dynamic_custom_fields_configured_on_product_rendered_on_storefront(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();
        
        $customFieldsConfig = [
            [
                'key' => 'player_id',
                'label' => 'Identifiant Joueur',
                'type' => 'text',
                'placeholder' => 'Ex: RIOT-9988',
                'is_required' => true,
            ],
            [
                'key' => 'server_region',
                'label' => 'Région du Serveur',
                'type' => 'select',
                'options' => 'Europe,Amérique du Nord,Moyen-Orient',
                'is_required' => true,
            ],
            [
                'key' => 'special_notes',
                'label' => 'Instructions Spéciales',
                'type' => 'textarea',
                'placeholder' => 'Précisions...',
                'is_required' => false,
            ],
        ];

        $product->update(['custom_fields' => $customFieldsConfig]);

        $response = $this->get('/p/' . $product->slug);

        $response->assertStatus(200);

        // Field labels and placeholders rendered
        $response->assertSee('Identifiant Joueur');
        $response->assertSee('Ex: RIOT-9988');
        $response->assertSee('Région du Serveur');
        $response->assertSee('Europe');
        $response->assertSee('Amérique du Nord');
        $response->assertSee('Instructions Spéciales');

        // Form inputs exist
        $response->assertSee('custom_fields[player_id]', false);
        $response->assertSee('custom_fields[server_region]', false);
    }

    /**
     * Tier 1: Missing required custom fields are rejected at checkout.
     */
    public function test_missing_required_custom_fields_rejected_at_checkout(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();
        $product->update([
            'custom_fields' => [
                [
                    'key' => 'player_id',
                    'label' => 'Player ID',
                    'type' => 'text',
                    'is_required' => true,
                ],
            ],
        ]);

        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Gamer Foulen',
            'customer_phone' => '22111333',
            'payment_method' => 'd17',
            // Omit custom_fields[player_id]
        ]);

        $response->assertSessionHasErrors(['custom_fields.player_id']);
    }

    /**
     * Tier 2: Invalid options for custom select fields are rejected at checkout.
     */
    public function test_invalid_select_option_rejected_at_checkout(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();
        $product->update([
            'custom_fields' => [
                [
                    'key' => 'server_region',
                    'label' => 'Server Region',
                    'type' => 'select',
                    'options' => 'Europe,America,Asia',
                    'is_required' => true,
                ],
            ],
        ]);

        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Gamer Two',
            'customer_phone' => '22111333',
            'payment_method' => 'd17',
            'custom_fields' => [
                'server_region' => 'Antarctica', // Not in allowed options
            ],
        ]);

        $response->assertSessionHasErrors(['custom_fields.server_region']);
    }

    /**
     * Tier 2: Optional custom fields can be omitted without validation error.
     */
    public function test_optional_custom_fields_can_be_omitted_without_error(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();
        $product->update([
            'custom_fields' => [
                [
                    'key' => 'player_id',
                    'label' => 'Player ID',
                    'type' => 'text',
                    'is_required' => true,
                ],
                [
                    'key' => 'delivery_notes',
                    'label' => 'Notes',
                    'type' => 'textarea',
                    'is_required' => false,
                ],
            ],
        ]);

        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'Gamer Three',
            'customer_phone' => '22111333',
            'payment_method' => 'd17',
            'custom_fields' => [
                'player_id' => 'VALO-998877',
            ],
        ]);

        $response->assertSessionHasNoErrors();
        $order = Order::where('customer_name', 'Gamer Three')->first();
        $this->assertNotNull($order);
    }

    /**
     * Tier 1 & Tier 3: Valid custom field values are stored in orders.custom_fields JSON snapshot.
     */
    public function test_valid_custom_field_values_stored_in_order_custom_fields_json(): void
    {
        $product = Product::where('type', 'digital_subscription')->first();
        $product->update([
            'custom_fields' => [
                [
                    'key' => 'account_email',
                    'label' => 'Email du Compte',
                    'type' => 'text',
                    'is_required' => true,
                ],
                [
                    'key' => 'membership_tier',
                    'label' => 'Niveau d\'abonnement',
                    'type' => 'select',
                    'options' => 'Standard,Premium,VIP',
                    'is_required' => true,
                ],
            ],
        ]);

        $response = $this->post('/p/' . $product->slug . '/checkout', [
            'customer_name' => 'VIP Gamer',
            'customer_phone' => '20123456',
            'payment_method' => 'd17',
            'custom_fields' => [
                'account_email' => 'client_account@gaming.com',
                'membership_tier' => 'VIP',
            ],
        ]);

        $response->assertSessionHasNoErrors();

        $order = Order::where('customer_name', 'VIP Gamer')->first();
        $this->assertNotNull($order);

        // Check custom_fields column
        $this->assertNotNull($order->custom_fields);
        $fields = is_array($order->custom_fields) ? $order->custom_fields : json_decode($order->custom_fields, true);

        // Must be structured list containing key, label, value, type
        $accountField = collect($fields)->firstWhere('key', 'account_email');
        $tierField = collect($fields)->firstWhere('key', 'membership_tier');

        $this->assertNotNull($accountField);
        $this->assertEquals('client_account@gaming.com', $accountField['value']);
        $this->assertEquals('Email du Compte', $accountField['label']);

        $this->assertNotNull($tierField);
        $this->assertEquals('VIP', $tierField['value']);
    }

    /**
     * Tier 1: Custom fields are displayed on verified tracking page /track/{code}.
     */
    public function test_custom_fields_displayed_on_verified_tracking_page(): void
    {
        $order = Order::create([
            'tracking_code' => 'ORD-FIELDTEST1',
            'type' => 'digital_subscription',
            'customer_name' => 'Custom Field User',
            'customer_phone' => '22111333',
            'subtotal' => 40.00,
            'total_amount' => 40.00,
            'payment_method' => 'd17',
            'custom_fields' => [
                [
                    'key' => 'player_id',
                    'label' => 'Identifiant Joueur',
                    'value' => 'STEAM-ID-999888',
                    'type' => 'text',
                ],
                [
                    'key' => 'server_region',
                    'label' => 'Région Serveur',
                    'value' => 'Europe de l\'Ouest',
                    'type' => 'select',
                ],
            ],
        ]);

        $response = $this->withSession([
            'verified_tracking_' . $order->tracking_code => true,
        ])->get('/track/' . $order->tracking_code);

        $response->assertStatus(200);
        $response->assertSee('Identifiant Joueur');
        $response->assertSee('STEAM-ID-999888');
        $response->assertSee('Région Serveur');
        $response->assertSee('Europe de l\'Ouest');
    }

    /**
     * Tier 2: Unverified tracking page does not expose sensitive custom fields.
     */
    public function test_unverified_tracking_page_does_not_expose_custom_fields(): void
    {
        $order = Order::create([
            'tracking_code' => 'ORD-FIELDTEST2',
            'type' => 'digital_subscription',
            'customer_name' => 'Secret User',
            'customer_phone' => '22111333',
            'subtotal' => 40.00,
            'total_amount' => 40.00,
            'payment_method' => 'd17',
            'custom_fields' => [
                [
                    'key' => 'secret_account_id',
                    'label' => 'Secret Account Key',
                    'value' => 'TOP-SECRET-ID-12345',
                    'type' => 'text',
                ],
            ],
        ]);

        // Unauthenticated guest without session
        $response = $this->get('/track/' . $order->tracking_code);

        $response->assertStatus(200);
        $response->assertDontSee('TOP-SECRET-ID-12345');
    }
}
