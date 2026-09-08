<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSettings;
use App\Models\StoreSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StoreSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_access_settings_page(): void
    {
        $admin = User::first();

        $response = $this->actingAs($admin)->get('/admin/manage-settings');

        $response->assertSuccessful();
        $response->assertSee('Personnalisation & Paramètres');
        $response->assertSee('Couleur & Identité Visuelle');
    }

    public function test_settings_can_be_updated_and_persisted(): void
    {
        $admin = User::first();

        Livewire::actingAs($admin)
            ->test(ManageSettings::class)
            ->assertSchemaExists('form')
            ->fillForm([
                'store_name' => 'Elite Gaming TN',
                'primary_color' => '#7c3aed',
                'timezone' => 'Africa/Tunis',
                'facebook_pixel_id' => '998877665544',
                'shipping_fee' => '8.50',
                'cloudflare_turnstile_enabled' => true,
                'cloudflare_turnstile_site_key' => '0x4AAAAAAATestKey',
                'cloudflare_turnstile_secret_key' => '0x4AAAAAAATestSecret',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals('Elite Gaming TN', StoreSetting::get('store_name'));
        $this->assertEquals('#7c3aed', StoreSetting::get('primary_color'));
        $this->assertEquals('Africa/Tunis', StoreSetting::get('timezone'));
        $this->assertEquals('998877665544', StoreSetting::get('facebook_pixel_id'));
        $this->assertEquals(8.50, (float) StoreSetting::get('shipping_fee'));
        $this->assertEquals('1', StoreSetting::get('cloudflare_turnstile_enabled'));
        $this->assertEquals('0x4AAAAAAATestKey', StoreSetting::get('cloudflare_turnstile_site_key'));
        $this->assertEquals('0x4AAAAAAATestSecret', StoreSetting::get('cloudflare_turnstile_secret_key'));
        $this->assertEquals('Africa/Tunis', config('app.timezone'));
    }
}
