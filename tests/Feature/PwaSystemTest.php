<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSettings;
use App\Models\StoreSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PwaSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_manifest_endpoint_returns_valid_pwa_json(): void
    {
        StoreSetting::set('pwa_name', 'Spons Pro Mobile');
        StoreSetting::set('pwa_short_name', 'SponsPro');
        StoreSetting::set('pwa_theme_color', '#059669');
        StoreSetting::set('pwa_background_color', '#ffffff');

        $response = $this->get('/manifest.json');

        $response->assertSuccessful();
        $response->assertHeader('Content-Type', 'application/manifest+json; charset=utf-8');
        $response->assertJson([
            'name' => 'Spons Pro Mobile',
            'short_name' => 'SponsPro',
            'theme_color' => '#059669',
            'background_color' => '#ffffff',
            'display' => 'standalone',
        ]);
    }

    public function test_webmanifest_alias_endpoint_works(): void
    {
        $response = $this->get('/manifest.webmanifest');

        $response->assertSuccessful();
        $response->assertHeader('Content-Type', 'application/manifest+json; charset=utf-8');
    }

    public function test_storefront_renders_pwa_meta_tags_and_manifest_link(): void
    {
        $response = $this->get('/');

        $response->assertSuccessful();
        $response->assertSee('rel="manifest"', false);
        $response->assertSee('/manifest.json', false);
        $response->assertSee('name="apple-mobile-web-app-capable"', false);
    }

    public function test_homepage_includes_pwa_install_prompt_component(): void
    {
        $response = $this->get('/');

        $response->assertSuccessful();
        $response->assertSee('showInstallBanner', false);
        $response->assertSee('pwa_dismissed', false);
    }

    public function test_admin_can_update_pwa_settings(): void
    {
        $admin = User::first();

        Livewire::actingAs($admin)
            ->test(ManageSettings::class)
            ->assertSchemaExists('form')
            ->fillForm([
                'store_name' => 'Spons Store PWA',
                'primary_color' => '#059669',
                'timezone' => 'Africa/Tunis',
                'shipping_fee' => '7.00',
                'pwa_enabled' => true,
                'pwa_name' => 'Spons Store Progressive App',
                'pwa_short_name' => 'SponsApp',
                'pwa_theme_color' => '#10b981',
                'pwa_background_color' => '#0f172a',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals('1', StoreSetting::get('pwa_enabled'));
        $this->assertEquals('Spons Store Progressive App', StoreSetting::get('pwa_name'));
        $this->assertEquals('SponsApp', StoreSetting::get('pwa_short_name'));
        $this->assertEquals('#10b981', StoreSetting::get('pwa_theme_color'));
        $this->assertEquals('#0f172a', StoreSetting::get('pwa_background_color'));
    }

    public function test_service_worker_file_exists(): void
    {
        $this->assertFileExists(public_path('sw.js'));
        $content = file_get_contents(public_path('sw.js'));
        $this->assertStringContainsString('CACHE_NAME', $content);
        $this->assertStringContainsString('addEventListener(\'fetch\'', $content);
    }
}
