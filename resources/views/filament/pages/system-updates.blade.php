<x-filament-panels::page>
    @php
        $info = $this->getSystemInfo();
    @endphp

    <div class="space-y-6">
        <!-- Hero Banner with Live Deployment Pulse -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-700 via-emerald-800 to-teal-950 p-6 sm:p-8 text-white shadow-lg">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-white/20 backdrop-blur-md text-white border border-white/20 tracking-wider font-mono">
                            {{ $info['version'] ?? ('v' . config('app.version', '1.2.1')) }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/30 text-emerald-200 border border-emerald-400/30">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            Production Stable
                        </span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-black tracking-tight text-white">
                        Journal des Déploiements & Mises à Jour
                    </h2>
                    <p class="text-xs sm:text-sm text-emerald-100 max-w-2xl leading-relaxed">
                        Chaque mise à jour de code validée est automatiquement testée et déployée sur le serveur cPanel en moins d'une seconde via GitHub Webhooks.
                    </p>
                </div>

                <div class="flex items-center gap-3 shrink-0 bg-white/10 backdrop-blur-md px-4 py-3 rounded-xl border border-white/10">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-emerald-200 block">Commit Actif</span>
                        <span class="font-mono text-sm font-black text-white">{{ $info['current_commit'] ?? 'master' }}</span>
                    </div>
                    <a href="https://github.com/haithem-rtibi/eco-lave/commit/{{ $info['current_commit'] ?? 'master' }}" target="_blank"
                       class="px-2.5 py-1.5 bg-white/20 hover:bg-white/30 text-white rounded-lg text-xs font-bold transition">
                        GitHub ➔
                    </a>
                </div>
            </div>

            <!-- Background Decorative Circles -->
            <div class="absolute -right-12 -bottom-12 w-64 h-64 rounded-full bg-emerald-500/10 pointer-events-none"></div>
            <div class="absolute right-32 -top-12 w-48 h-48 rounded-full bg-teal-400/10 pointer-events-none"></div>
        </div>

        <!-- 4 Stat Metric Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Metric 1: Version -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-4 sm:p-5 shadow-xs flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 flex items-center justify-center text-xl shrink-0">
                    🏷️
                </div>
                <div>
                    <span class="text-[11px] text-gray-400 dark:text-gray-500 font-bold uppercase tracking-wider block">Version Release</span>
                    <span class="text-base font-black text-gray-900 dark:text-white font-mono">{{ $info['version'] ?? ('v' . config('app.version', '1.2.1')) }}</span>
                </div>
            </div>

            <!-- Metric 2: CI/CD -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-4 sm:p-5 shadow-xs flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-blue-100 dark:bg-blue-950 text-blue-700 dark:text-blue-300 flex items-center justify-center text-xl shrink-0">
                    ⚡
                </div>
                <div>
                    <span class="text-[11px] text-gray-400 dark:text-gray-500 font-bold uppercase tracking-wider block">Pipeline CI/CD</span>
                    <span class="text-xs font-extrabold text-emerald-600 dark:text-emerald-400 block">{{ $info['auto_deploy'] ?? 'Auto-Sync cPanel (~0.8s)' }}</span>
                </div>
            </div>

            <!-- Metric 3: Server & PHP -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-4 sm:p-5 shadow-xs flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-amber-100 dark:bg-amber-950 text-amber-700 dark:text-amber-300 flex items-center justify-center text-xl shrink-0">
                    🖥️
                </div>
                <div>
                    <span class="text-[11px] text-gray-400 dark:text-gray-500 font-bold uppercase tracking-wider block">Environnement</span>
                    <span class="text-xs font-extrabold text-gray-900 dark:text-white block">PHP {{ explode('-', $info['php_version'] ?? PHP_VERSION)[0] }} • LiteSpeed</span>
                </div>
            </div>

            <!-- Metric 4: Commits count -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-4 sm:p-5 shadow-xs flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-purple-100 dark:bg-purple-950 text-purple-700 dark:text-purple-300 flex items-center justify-center text-xl shrink-0">
                    📦
                </div>
                <div>
                    <span class="text-[11px] text-gray-400 dark:text-gray-500 font-bold uppercase tracking-wider block">Commits Récents</span>
                    <span class="text-base font-black text-gray-900 dark:text-white">{{ $info['total_commits'] ?? count($info['commits'] ?? []) }} Déployés</span>
                </div>
            </div>
        </div>

        <!-- Changelog Timeline Feed -->
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800 flex flex-wrap items-center justify-between gap-2 bg-gray-50/50 dark:bg-gray-800/30">
                <div class="flex items-center gap-2">
                    <span class="text-base">📜</span>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Historique Chronologique des Déploiements</h3>
                </div>
                <span class="text-[11px] text-gray-400">Actualisé à : {{ $info['last_checked'] ?? now()->format('d/m/Y H:i:s') }}</span>
            </div>

            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse(($info['commits'] ?? []) as $index => $commit)
                    @php
                        $type = $commit['type'] ?? 'other';
                    @endphp
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition">
                        <div class="space-y-1.5 flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap text-xs">
                                <!-- Type Pill -->
                                @if($type === 'feat')
                                    <span class="px-2.5 py-0.5 text-[10px] font-black rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 flex items-center gap-1">
                                        <span>✨</span> <span>Fonctionnalité</span>
                                    </span>
                                @elseif($type === 'fix')
                                    <span class="px-2.5 py-0.5 text-[10px] font-black rounded-full bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300 flex items-center gap-1">
                                        <span>🛠️</span> <span>Correctif</span>
                                    </span>
                                @elseif($type === 'security')
                                    <span class="px-2.5 py-0.5 text-[10px] font-black rounded-full bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300 flex items-center gap-1">
                                        <span>🛡️</span> <span>Sécurité</span>
                                    </span>
                                @elseif($type === 'chore')
                                    <span class="px-2.5 py-0.5 text-[10px] font-black rounded-full bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300 flex items-center gap-1">
                                        <span>⚙️</span> <span>Maintenance</span>
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 text-[10px] font-black rounded-full bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300 flex items-center gap-1">
                                        <span>🚀</span> <span>Mise à jour</span>
                                    </span>
                                @endif

                                <!-- Commit Hash Badge -->
                                <a href="https://github.com/haithem-rtibi/eco-lave/commit/{{ $commit['hash'] ?? 'master' }}" target="_blank"
                                   class="font-mono text-[11px] font-bold text-gray-700 dark:text-gray-300 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 px-2 py-0.5 rounded transition">
                                    #{{ $commit['hash'] ?? 'master' }}
                                </a>

                                <span class="text-xs text-gray-400">par <strong class="text-gray-600 dark:text-gray-400">{{ $commit['author'] ?? 'Admin' }}</strong></span>
                            </div>

                            <!-- Commit Message -->
                            <p class="text-xs sm:text-sm font-bold text-gray-900 dark:text-white leading-relaxed">
                                {{ $commit['subject'] ?? 'Mise à jour' }}
                            </p>
                        </div>

                        <!-- Date & Status Badge -->
                        <div class="flex items-center gap-3 shrink-0 text-xs text-gray-500 self-start sm:self-center">
                            <span class="text-[11px] text-gray-400">
                                {{ rescue(fn() => \Carbon\Carbon::parse($commit['date'] ?? '')->format('d/m/Y à H:i'), $commit['date'] ?? now()->format('d/m/Y à H:i')) }}
                            </span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                <span>✓</span> <span>Déployé</span>
                            </span>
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

