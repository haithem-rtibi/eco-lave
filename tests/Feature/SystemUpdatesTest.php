<?php

namespace Tests\Feature;

use App\Filament\Pages\SystemUpdates;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use Tests\TestCase;

class SystemUpdatesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_access_system_updates_page(): void
    {
        $admin = User::first();

        $response = $this->actingAs($admin)->get('/admin/system-updates');

        $response->assertSuccessful();
        $response->assertSee('Journal des Déploiements', false);
        $response->assertSee('Production Stable');
        $response->assertSee('CI/CD Webhook Actif');
    }

    public function test_page_renders_defensively_with_legacy_or_corrupted_cache(): void
    {
        $admin = User::first();

        // Simulate legacy cache without 'version' key
        Cache::put('system_git_updates', [
            'current_commit' => 'a1b2c3d',
            'total_commits' => 5,
        ], 1800);

        // Also test with incomplete array in new cache key
        $versionKey = 'system_git_updates_v' . config('app.version', '1.2.1');
        Cache::put($versionKey, [
            'some_random_key' => 'test',
        ], 1800);

        $response = $this->actingAs($admin)->get('/admin/system-updates');

        $response->assertSuccessful();
        $response->assertSee('v' . config('app.version', '1.2.1'));
    }

    public function test_system_updates_refresh_action_works(): void
    {
        $admin = User::first();

        Livewire::actingAs($admin)
            ->test(SystemUpdates::class)
            ->callAction('refresh')
            ->assertHasNoErrors();
    }

    public function test_system_updates_can_generate_and_download_markdown_report(): void
    {
        $admin = User::first();

        $component = Livewire::actingAs($admin)
            ->test(SystemUpdates::class);

        /** @var SystemUpdates $instance */
        $instance = $component->instance();
        $response = $instance->downloadMarkdownReport();

        $this->assertInstanceOf(\Symfony\Component\HttpFoundation\StreamedResponse::class, $response);
        $this->assertEquals('text/markdown; charset=UTF-8', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('RAPPORT_MISES_A_JOUR_', (string) $response->headers->get('Content-Disposition'));

        ob_start();
        $response->sendContent();
        $content = ob_get_clean();

        $this->assertStringContainsString('# 📦 Rapport des Mises à Jour & Déploiements - Spons Store', $content);
        $this->assertStringContainsString('Informations Système & Environnement', $content);
        $this->assertStringContainsString('Synthèse des Déploiements', $content);
        $this->assertStringContainsString('Protocole de Déploiement & Vérification', $content);
    }

    public function test_system_updates_disables_git_log_by_default(): void
    {
        config(['app.system_updates_git_log' => false]);
        Cache::forget('system_git_updates_v' . config('app.version', '1.9.2'));

        $page = new SystemUpdates();
        $info = $page->getSystemInfo();

        $this->assertSame([], $info['commits']);
        $this->assertSame(0, $info['total_commits']);
        $this->assertSame('master', $info['current_commit']);
    }
}
