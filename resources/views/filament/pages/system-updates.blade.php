<x-filament-panels::page>
    @php
        $info = $this->getSystemInfo();
    @endphp

    <div class="space-y-6">
        <!-- Top Status Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Active Commit -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl p-4 shadow-sm space-y-1">
                <span class="text-xs text-gray-500 dark:text-gray-400 font-medium block">Dernier Commit Actif</span>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-1 bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 rounded-lg text-xs font-mono font-bold">
                        {{ $info['current_commit'] }}
                    </span>
                    <span class="text-xs text-gray-400 font-normal">({{ $info['branch'] }})</span>
                </div>
            </div>

            <!-- CI/CD Status -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl p-4 shadow-sm space-y-1">
                <span class="text-xs text-gray-500 dark:text-gray-400 font-medium block">Déploiement Automatique</span>
                <div class="flex items-center gap-1.5 text-xs font-bold text-emerald-600 dark:text-emerald-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>{{ $info['auto_deploy'] }}</span>
                </div>
            </div>

            <!-- Total Updates -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl p-4 shadow-sm space-y-1">
                <span class="text-xs text-gray-500 dark:text-gray-400 font-medium block">Total Déploiements Récents</span>
                <span class="text-lg font-black text-gray-900 dark:text-white">
                    {{ $info['total_commits'] }} commits
                </span>
            </div>

            <!-- Cloudflare Turnstile Status -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl p-4 shadow-sm space-y-1">
                <span class="text-xs text-gray-500 dark:text-gray-400 font-medium block">Sécurité Cloudflare</span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300">
                    🛡️ Turnstile Actif
                </span>
            </div>
        </div>

        <!-- Changelog Timeline / Table -->
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Historique Récent des Mises à Jour</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Suivi des modifications déployées via GitHub CI/CD</p>
                </div>
                <span class="text-xs text-gray-400">Vérifié à : {{ $info['last_checked'] }}</span>
            </div>

            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse($info['commits'] as $commit)
                    <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-gray-50/50 dark:hover:bg-gray-800/50 transition">
                        <div class="space-y-1 flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                @if($commit['type'] === 'feat')
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                                        ✨ Nouvelle fonctionnalité
                                    </span>
                                @elseif($commit['type'] === 'fix')
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300">
                                        🛠️ Correction de bug
                                    </span>
                                @elseif($commit['type'] === 'chore')
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        ⚙️ Maintenance
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300">
                                        📌 Mise à jour
                                    </span>
                                @endif

                                <span class="font-mono text-xs font-bold text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded">
                                    {{ $commit['hash'] }}
                                </span>

                                <span class="text-xs text-gray-400">par {{ $commit['author'] }}</span>
                            </div>

                            <p class="text-xs sm:text-sm font-semibold text-gray-900 dark:text-white leading-relaxed">
                                {{ $commit['subject'] }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3 shrink-0 text-xs text-gray-500">
                            <span>{{ \Carbon\Carbon::parse($commit['date'])->format('d/m/Y H:i') }}</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                ✓ Déployé
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500 text-xs">
                        Aucun historique git trouvé sur ce serveur.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-filament-panels::page>
