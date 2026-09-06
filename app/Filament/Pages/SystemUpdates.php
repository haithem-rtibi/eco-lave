<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class SystemUpdates extends Page
{
    protected string $view = 'filament.pages.system-updates';

    protected static ?string $navigationLabel = 'Mises à jour (Changelog)';
    protected static ?string $title = 'Mises à jour & Déploiements';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrow-path';
    protected static \UnitEnum|string|null $navigationGroup = 'Paramètres';
    protected static ?int $navigationSort = 99;

    public function getHeaderActions(): array
    {
        return [
            Action::make('github')
                ->label('Voir sur GitHub')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url('https://github.com/haithem-rtibi/eco-lave')
                ->openUrlInNewTab(),

            Action::make('refresh')
                ->label('Actualiser')
                ->icon('heroicon-o-arrow-path')
                ->color('primary')
                ->action(function () {
                    Cache::forget('system_git_updates');
                    Cache::forget('system_git_updates_v' . config('app.version', '1.2.1'));
                    Notification::make()
                        ->title('Historique et métriques actualisés avec succès')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function getSystemInfo(): array
    {
        $version = 'v' . config('app.version', '1.2.1');
        $cacheKey = 'system_git_updates_' . $version;

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && isset($cached['version'], $cached['commits'])) {
            return $cached;
        }

        // Invalidate any legacy cache
        Cache::forget('system_git_updates');

        $commits = [];
        try {
            $output = shell_exec('git log -n 30 --pretty=format:"%h###%an###%ad###%s" --date=iso 2>&1');
            if ($output) {
                $lines = explode("\n", trim($output));
                foreach ($lines as $line) {
                    $parts = explode('###', $line);
                    if (count($parts) === 4) {
                        $subject = trim($parts[3]);
                        $type = 'other';
                        if (str_starts_with($subject, 'feat')) $type = 'feat';
                        elseif (str_starts_with($subject, 'fix')) $type = 'fix';
                        elseif (str_starts_with($subject, 'chore') || str_starts_with($subject, 'docs')) $type = 'chore';
                        elseif (str_contains(strtolower($subject), 'security') || str_contains(strtolower($subject), 'turnstile')) $type = 'security';

                        $commits[] = [
                            'hash' => trim($parts[0]),
                            'author' => trim($parts[1]),
                            'date' => trim($parts[2]),
                            'subject' => $subject,
                            'type' => $type,
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            // Graceful fallback
        }

        $data = [
            'version' => $version,
            'current_commit' => $commits[0]['hash'] ?? 'master',
            'total_commits' => count($commits),
            'branch' => 'master',
            'auto_deploy' => 'CI/CD Webhook Actif (~0.8s)',
            'commits' => $commits,
            'last_checked' => now()->format('d/m/Y H:i:s'),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
        ];

        Cache::put($cacheKey, $data, 1800);

        return $data;
    }
}
