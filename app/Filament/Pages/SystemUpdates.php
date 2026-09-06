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
            Action::make('refresh')
                ->label('Actualiser')
                ->icon('heroicon-o-arrow-path')
                ->color('primary')
                ->action(function () {
                    Cache::forget('system_git_updates');
                    Notification::make()
                        ->title('Historique actualisé avec succès')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function getSystemInfo(): array
    {
        return Cache::remember('system_git_updates', 1800, function () {
            $commits = [];
            try {
                $output = shell_exec('git log -n 25 --pretty=format:"%h###%an###%ad###%s" --date=iso 2>&1');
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
                // Fallback
            }

            return [
                'current_commit' => $commits[0]['hash'] ?? 'master',
                'total_commits' => count($commits),
                'branch' => 'master',
                'auto_deploy' => 'CI/CD Webhook Actif',
                'commits' => $commits,
                'last_checked' => now()->format('d/m/Y H:i:s'),
            ];
        });
    }
}
