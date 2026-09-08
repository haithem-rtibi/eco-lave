<x-filament-panels::page>
    @php
        $info = $this->getSystemInfo();
        $commits = $info['commits'] ?? [];
        $counts = $info['counts'] ?? [
            'total' => count($commits),
            'feat' => 0,
            'fix' => 0,
            'security' => 0,
            'chore' => 0,
        ];
    @endphp

    <style>
        .su-wrap svg {
            max-width: 100%;
        }
        .su-wrap .fi-icon svg {
            width: 100% !important;
            height: 100% !important;
            max-width: 100% !important;
            max-height: 100% !important;
            display: block;
        }
        .su-ic-sm {
            width: 16px !important;
            height: 16px !important;
            min-width: 16px !important;
            min-height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            display: inline-block !important;
            vertical-align: middle;
        }
        .su-ic-md {
            width: 20px !important;
            height: 20px !important;
            min-width: 20px !important;
            min-height: 20px !important;
            max-width: 20px !important;
            max-height: 20px !important;
            display: inline-block !important;
            vertical-align: middle;
        }
        .su-pulse-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #10b981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: su-pulse-key 2s infinite;
        }
        @keyframes su-pulse-key {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }
    </style>

    <div class="su-wrap space-y-6" x-data="{
        selectedType: 'all',
        searchQuery: '',
        matches(type, subject, hash, author) {
            const matchesType = this.selectedType === 'all' || type === this.selectedType;
            if (!matchesType) return false;
            if (!this.searchQuery.trim()) return true;
            const q = this.searchQuery.toLowerCase();
            return subject.toLowerCase().includes(q) 
                || hash.toLowerCase().includes(q) 
                || author.toLowerCase().includes(q);
        }
    }">

        <!-- 1. Hero Header Card -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-gray-900 to-emerald-950 p-6 text-white shadow-md border border-slate-800">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-mono font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            {{ $info['version'] ?? ('v' . config('app.version', '1.4.0')) }}
                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-300 border border-emerald-500/20">
                            <span class="su-pulse-dot"></span>
                            <span>Production Stable</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/15 text-blue-300 border border-blue-500/20">
                            <x-filament::icon icon="heroicon-m-bolt" class="w-3.5 h-3.5" />
                            <span>CI/CD Webhook Actif</span>
                        </span>
                    </div>

                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-white">
                            Journal des Déploiements & Mises à Jour
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-2xl leading-relaxed">
                            Déploiement continu vers le serveur cPanel en ~0.8s dès chaque push sur la branche <code class="px-1 py-0.5 rounded bg-white/10 text-emerald-300 font-mono text-xs">{{ $info['branch'] ?? 'master' }}</code>.
                        </p>
                    </div>
                </div>

                <!-- Action Hub Buttons -->
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="https://github.com/haithem-rtibi/eco-lave/commit/{{ $info['current_commit'] ?? 'master' }}" target="_blank"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-medium bg-white/10 hover:bg-white/20 text-white transition border border-white/10">
                        <span class="font-mono text-emerald-400 font-bold">#{{ $info['current_commit'] ?? 'master' }}</span>
                        <span>Voir sur GitHub ↗</span>
                    </a>

                    <x-filament::button wire:click="downloadMarkdownReport" color="success" icon="heroicon-m-arrow-down-tray">
                        Télécharger Rapport (.md)
                    </x-filament::button>
                </div>
            </div>
        </div>

        <!-- 2. Metric Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Stat 1: Version -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl p-4 shadow-sm flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-100 dark:border-emerald-900/40">
                    <x-filament::icon icon="heroicon-o-tag" class="su-ic-md" />
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[11px] text-gray-500 dark:text-gray-400 font-semibold uppercase tracking-wider block">Version Release</span>
                    <span class="text-base font-bold text-gray-900 dark:text-white font-mono block truncate">{{ $info['version'] ?? ('v' . config('app.version', '1.3.4')) }}</span>
                    <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-medium">Semantic Release</span>
                </div>
            </div>

            <!-- Stat 2: CI/CD -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl p-4 shadow-sm flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 border border-blue-100 dark:border-blue-900/40">
                    <x-filament::icon icon="heroicon-o-bolt" class="su-ic-md" />
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[11px] text-gray-500 dark:text-gray-400 font-semibold uppercase tracking-wider block">Pipeline CI/CD</span>
                    <span class="text-xs font-bold text-gray-900 dark:text-white block truncate">{{ $info['auto_deploy'] ?? 'Auto-Sync cPanel (~0.8s)' }}</span>
                    <span class="text-[10px] text-blue-600 dark:text-blue-400 font-medium">Branche {{ $info['branch'] ?? 'master' }}</span>
                </div>
            </div>

            <!-- Stat 3: Environment -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl p-4 shadow-sm flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 border border-amber-100 dark:border-amber-900/40">
                    <x-filament::icon icon="heroicon-o-server-stack" class="su-ic-md" />
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[11px] text-gray-500 dark:text-gray-400 font-semibold uppercase tracking-wider block">Environnement</span>
                    <span class="text-xs font-bold text-gray-900 dark:text-white block truncate">PHP {{ explode('-', $info['php_version'] ?? PHP_VERSION)[0] }} • Laravel {{ app()->version() }}</span>
                    <span class="text-[10px] text-amber-600 dark:text-amber-400 font-medium">Fuseau {{ config('app.timezone', 'Africa/Tunis') }}</span>
                </div>
            </div>

            <!-- Stat 4: Commits -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl p-4 shadow-sm flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-purple-50 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0 border border-purple-100 dark:border-purple-900/40">
                    <x-filament::icon icon="heroicon-o-clock" class="su-ic-md" />
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[11px] text-gray-500 dark:text-gray-400 font-semibold uppercase tracking-wider block">Historique Commits</span>
                    <span class="text-base font-bold text-gray-900 dark:text-white block">{{ $counts['total'] }} Déployés</span>
                    <span class="text-[10px] text-gray-500 font-medium block truncate">
                        <strong class="text-emerald-600">{{ $counts['feat'] }}</strong> feats • <strong class="text-amber-600">{{ $counts['fix'] }}</strong> fixes
                    </span>
                </div>
            </div>
        </div>

        <!-- 3. Export Callout Section -->
        <div class="bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-900/50 rounded-xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shrink-0 font-mono shadow-xs">
                    .md
                </div>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <span>Exporter le Rapport Complet en Markdown (.md)</span>
                    </h4>
                    <p class="text-[11px] text-gray-600 dark:text-gray-400 mt-0.5">
                        Générez un rapport détaillé prêt pour vos documentations d'équipe ou vos GitHub Releases.
                    </p>
                </div>
            </div>

            <x-filament::button wire:click="downloadMarkdownReport" color="primary" size="sm" icon="heroicon-m-arrow-down-tray">
                Télécharger le Fichier .md
            </x-filament::button>
        </div>

        <!-- 4. Interactive Changelog Timeline -->
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm overflow-hidden">
            
            <!-- Controls Bar: Filter Chips & Search -->
            <div class="p-4 border-b border-gray-200 dark:border-gray-800 bg-gray-50/70 dark:bg-gray-800/40 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                
                <!-- Category Filter Pills -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0">
                    <button type="button"
                            @click="selectedType = 'all'"
                            :class="selectedType === 'all' ? 'bg-gray-900 text-white dark:bg-white dark:text-gray-900 font-bold' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-700'"
                            class="px-3 py-1.5 rounded-lg text-xs transition shrink-0 flex items-center gap-1.5">
                        <span>Tous</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-black/10 dark:bg-white/20">{{ $counts['total'] }}</span>
                    </button>

                    <button type="button"
                            @click="selectedType = 'feat'"
                            :class="selectedType === 'feat' ? 'bg-emerald-600 text-white font-bold' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-emerald-50 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-700'"
                            class="px-3 py-1.5 rounded-lg text-xs transition shrink-0 flex items-center gap-1.5">
                        <x-filament::icon icon="heroicon-m-sparkles" class="w-3.5 h-3.5" />
                        <span>Fonctionnalités</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-black/10 dark:bg-white/20">{{ $counts['feat'] }}</span>
                    </button>

                    <button type="button"
                            @click="selectedType = 'fix'"
                            :class="selectedType === 'fix' ? 'bg-amber-600 text-white font-bold' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-amber-50 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-700'"
                            class="px-3 py-1.5 rounded-lg text-xs transition shrink-0 flex items-center gap-1.5">
                        <x-filament::icon icon="heroicon-m-wrench" class="w-3.5 h-3.5" />
                        <span>Correctifs</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-black/10 dark:bg-white/20">{{ $counts['fix'] }}</span>
                    </button>

                    <button type="button"
                            @click="selectedType = 'security'"
                            :class="selectedType === 'security' ? 'bg-red-600 text-white font-bold' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-red-50 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-700'"
                            class="px-3 py-1.5 rounded-lg text-xs transition shrink-0 flex items-center gap-1.5">
                        <x-filament::icon icon="heroicon-m-shield-check" class="w-3.5 h-3.5" />
                        <span>Sécurité</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-black/10 dark:bg-white/20">{{ $counts['security'] }}</span>
                    </button>

                    <button type="button"
                            @click="selectedType = 'chore'"
                            :class="selectedType === 'chore' ? 'bg-indigo-600 text-white font-bold' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-indigo-50 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-700'"
                            class="px-3 py-1.5 rounded-lg text-xs transition shrink-0 flex items-center gap-1.5">
                        <x-filament::icon icon="heroicon-m-cog-6-tooth" class="w-3.5 h-3.5" />
                        <span>Maintenance</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-black/10 dark:bg-white/20">{{ $counts['chore'] }}</span>
                    </button>
                </div>

                <!-- Instant Search Input -->
                <div class="relative min-w-[220px]">
                    <input type="text"
                           x-model="searchQuery"
                           placeholder="Filtrer par mot-clé, #commit..."
                           class="w-full px-3 py-1.5 text-xs bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg text-gray-800 dark:text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition">
                    <button type="button"
                            x-show="searchQuery"
                            @click="searchQuery = ''"
                            class="absolute inset-y-0 right-2 flex items-center text-gray-400 hover:text-gray-600 text-xs">
                        ✕
                    </button>
                </div>
            </div>

            <!-- Timeline Entries -->
            <div class="p-4 sm:p-6 space-y-4">
                @forelse($commits as $index => $commit)
                    @php
                        $type = $commit['type'] ?? 'other';
                        $badgeColor = match($type) {
                            'feat' => 'success',
                            'fix' => 'warning',
                            'security' => 'danger',
                            'chore' => 'info',
                            default => 'gray',
                        };
                        $iconName = match($type) {
                            'feat' => 'heroicon-m-sparkles',
                            'fix' => 'heroicon-m-wrench-screwdriver',
                            'security' => 'heroicon-m-shield-check',
                            'chore' => 'heroicon-m-cog-6-tooth',
                            default => 'heroicon-m-cube',
                        };
                    @endphp
                    <div x-show="matches('{{ $type }}', '{{ addslashes($commit['subject'] ?? '') }}', '{{ $commit['hash'] ?? '' }}', '{{ addslashes($commit['author'] ?? '') }}')"
                         class="flex items-start gap-3.5 p-3.5 sm:p-4 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/40 dark:bg-gray-800/30 hover:bg-gray-50 dark:hover:bg-gray-800/60 transition">
                        
                        <!-- Mini Circle Node with strictly sized icon -->
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 mt-0.5
                            @if($type === 'feat') bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300
                            @elseif($type === 'fix') bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300
                            @elseif($type === 'security') bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300
                            @elseif($type === 'chore') bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300
                            @else bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300 @endif">
                            <x-filament::icon :icon="$iconName" class="su-ic-sm" />
                        </div>

                        <!-- Card Content -->
                        <div class="flex-1 min-w-0 space-y-1.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <x-filament::badge :color="$badgeColor" size="sm">
                                        {{ $type }}
                                    </x-filament::badge>

                                    <a href="https://github.com/haithem-rtibi/eco-lave/commit/{{ $commit['hash'] ?? 'master' }}" target="_blank"
                                       class="font-mono text-xs font-bold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-emerald-500 hover:text-emerald-600 px-2 py-0.5 rounded transition inline-flex items-center gap-1">
                                        <span>#{{ $commit['hash'] ?? 'master' }}</span>
                                        <span class="text-[10px] opacity-70">↗</span>
                                    </a>

                                    <span class="text-xs text-gray-400">par <strong class="text-gray-600 dark:text-gray-300 font-medium">{{ $commit['author'] ?? 'Admin' }}</strong></span>
                                </div>

                                <!-- Date & Deployed Status -->
                                <div class="flex items-center gap-2 text-xs text-gray-400">
                                    <span class="text-[11px]">
                                        {{ rescue(fn() => \Carbon\Carbon::parse($commit['date'] ?? '')->format('d/m/Y à H:i'), $commit['date'] ?? '') }}
                                    </span>
                                    <x-filament::badge color="success" size="sm" icon="heroicon-m-check">
                                        Déployé
                                    </x-filament::badge>
                                </div>
                            </div>

                            <!-- Commit Subject -->
                            <p class="text-xs sm:text-sm font-semibold text-gray-900 dark:text-white leading-relaxed">
                                {{ $commit['subject'] ?? 'Mise à jour' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500 text-xs">
                        Aucun historique git trouvé.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-filament-panels::page>


