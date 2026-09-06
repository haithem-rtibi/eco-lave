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
}
