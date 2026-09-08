<x-filament-panels::page>
    @php
        $info = $this->getSystemInfo();
        $counts = $info['counts'] ?? [
            'total' => count($info['commits'] ?? []),
            'feat' => 0,
            'fix' => 0,
            'security' => 0,
            'chore' => 0,
        ];
    @endphp

    <div class="space-y-6" x-data="{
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

        <!-- 1. Hero Header with Live Deployment Pulse & Quick Export -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-emerald-950 p-6 sm:p-8 text-white shadow-xl border border-slate-800">
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-black bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 tracking-wider font-mono">
                            {{ $info['version'] ?? ('v' . config('app.version', '1.3.4')) }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/20 shadow-xs">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            Production Stable
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-500/15 text-blue-300 border border-blue-500/20">
                            <span>⚡</span> CI/CD Webhook Actif
                        </span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                        Journal des Déploiements & Mises à Jour
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                        Chaque commit poussé sur la branche <code class="px-1.5 py-0.5 rounded bg-white/10 text-emerald-300 font-mono text-xs">master</code> est automatiquement déployé sur le serveur cPanel en moins d'une seconde (~0.8s) avec validation de santé continue.
                    </p>
                </div>

                <!-- Action Hub: Active Commit & Markdown Report Export -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                    <div class="bg-white/5 backdrop-blur-md px-4 py-3 rounded-2xl border border-white/10 flex items-center justify-between gap-3">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 block">Commit Actif</span>
                            <span class="font-mono text-sm font-black text-emerald-400">#{{ $info['current_commit'] ?? 'master' }}</span>
                        </div>
                        <a href="https://github.com/haithem-rtibi/eco-lave/commit/{{ $info['current_commit'] ?? 'master' }}" target="_blank"
                           class="px-2.5 py-1.5 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs font-bold transition flex items-center gap-1">
                            <span>GitHub</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                    </div>

                    <button type="button"
                            wire:click="downloadMarkdownReport"
                            class="px-4 py-3 bg-emerald-600 hover:bg-emerald-500 active:scale-95 text-white rounded-2xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-lg shadow-emerald-950/50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>Télécharger Rapport (.md)</span>
                    </button>
                </div>
            </div>

            <!-- Background Glow Effects -->
            <div class="absolute -right-16 -bottom-16 w-80 h-80 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>
            <div class="absolute right-40 -top-16 w-60 h-60 rounded-full bg-teal-500/10 blur-2xl pointer-events-none"></div>
        </div>

        <!-- 2. Metric Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Metric 1: Version Release -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200/80 dark:border-gray-800 rounded-2xl p-4 sm:p-5 shadow-xs flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] text-gray-500 dark:text-gray-400 font-bold uppercase tracking-wider block">Version Release</span>
                    <span class="text-base font-black text-gray-900 dark:text-white font-mono block truncate">{{ $info['version'] ?? ('v' . config('app.version', '1.3.4')) }}</span>
                    <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold">Semantic Release</span>
                </div>
            </div>

            <!-- Metric 2: CI/CD Pipeline -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200/80 dark:border-gray-800 rounded-2xl p-4 sm:p-5 shadow-xs flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] text-gray-500 dark:text-gray-400 font-bold uppercase tracking-wider block">Pipeline CI/CD</span>
                    <span class="text-xs font-black text-gray-900 dark:text-white block truncate">{{ $info['auto_deploy'] ?? 'Auto-Sync cPanel (~0.8s)' }}</span>
                    <span class="text-[10px] text-blue-600 dark:text-blue-400 font-semibold">Branche {{ $info['branch'] ?? 'master' }}</span>
                </div>
            </div>

            <!-- Metric 3: Server & PHP Environment -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200/80 dark:border-gray-800 rounded-2xl p-4 sm:p-5 shadow-xs flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path></svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] text-gray-500 dark:text-gray-400 font-bold uppercase tracking-wider block">Environnement</span>
                    <span class="text-xs font-black text-gray-900 dark:text-white block truncate">PHP {{ explode('-', $info['php_version'] ?? PHP_VERSION)[0] }} • Laravel {{ app()->version() }}</span>
                    <span class="text-[10px] text-amber-600 dark:text-amber-400 font-semibold">Fuseau {{ config('app.timezone', 'Africa/Tunis') }}</span>
                </div>
            </div>

            <!-- Metric 4: Commits History & Types -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200/80 dark:border-gray-800 rounded-2xl p-4 sm:p-5 shadow-xs flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-purple-100 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 flex items-center justify-center text-xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] text-gray-500 dark:text-gray-400 font-bold uppercase tracking-wider block">Historique Commits</span>
                    <span class="text-base font-black text-gray-900 dark:text-white block">{{ $counts['total'] }} Déployés</span>
                    <div class="flex items-center gap-1.5 text-[10px] font-bold text-gray-500 mt-0.5">
                        <span class="text-emerald-600 font-extrabold">{{ $counts['feat'] }} feats</span>
                        <span>•</span>
                        <span class="text-amber-600 font-extrabold">{{ $counts['fix'] }} fixes</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Dedicated Markdown Report Download Callout -->
        <div class="bg-gradient-to-r from-slate-50 via-emerald-50/40 to-teal-50/30 dark:from-gray-900 dark:via-gray-900 dark:to-emerald-950/20 border border-emerald-200/80 dark:border-emerald-900/40 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-sm">
                    .md
                </div>
                <div>
                    <h4 class="text-xs sm:text-sm font-black text-gray-900 dark:text-white flex items-center gap-2">
                        <span>Exporter le Rapport Complet en Markdown (.md)</span>
                        <span class="px-2 py-0.5 text-[9px] font-extrabold uppercase rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-300">Format Standard</span>
                    </h4>
                    <p class="text-[11px] sm:text-xs text-gray-500 dark:text-gray-400">
                        Téléchargez le journal complet avec métadonnées, synthèse des fonctionnalités et liste exhaustive des commits pour votre documentation ou GitHub Releases.
                    </p>
                </div>
            </div>

            <button type="button"
                    wire:click="downloadMarkdownReport"
                    class="w-full sm:w-auto px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition flex items-center justify-center gap-2 shrink-0 shadow-xs active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Télécharger le Fichier .md</span>
            </button>
        </div>

        <!-- 4. Interactive Changelog Timeline Feed with Tabs & Search -->
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-3xl shadow-sm overflow-hidden">
            
            <!-- Controls Bar: Filter Chips & Real-time Search -->
            <div class="p-4 sm:p-5 border-b border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/30 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
                
                <!-- Category Filter Pills -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 scrollbar-none">
                    <button type="button"
                            @click="selectedType = 'all'"
                            :class="selectedType === 'all' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900 shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-100 border border-gray-200 dark:border-gray-700'"
                            class="px-3 py-1.5 rounded-xl text-xs font-bold transition shrink-0 flex items-center gap-1.5">
                        <span>Tous</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-black/10 dark:bg-white/20">{{ $counts['total'] }}</span>
                    </button>

                    <button type="button"
                            @click="selectedType = 'feat'"
                            :class="selectedType === 'feat' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-emerald-50 border border-gray-200 dark:border-gray-700'"
                            class="px-3 py-1.5 rounded-xl text-xs font-bold transition shrink-0 flex items-center gap-1.5">
                        <span>✨ Fonctionnalités</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-black/10 dark:bg-white/20">{{ $counts['feat'] }}</span>
                    </button>

                    <button type="button"
                            @click="selectedType = 'fix'"
                            :class="selectedType === 'fix' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-amber-50 border border-gray-200 dark:border-gray-700'"
                            class="px-3 py-1.5 rounded-xl text-xs font-bold transition shrink-0 flex items-center gap-1.5">
                        <span>🛠️ Correctifs</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-black/10 dark:bg-white/20">{{ $counts['fix'] }}</span>
                    </button>

                    <button type="button"
                            @click="selectedType = 'security'"
                            :class="selectedType === 'security' ? 'bg-red-600 text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-red-50 border border-gray-200 dark:border-gray-700'"
                            class="px-3 py-1.5 rounded-xl text-xs font-bold transition shrink-0 flex items-center gap-1.5">
                        <span>🛡️ Sécurité</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-black/10 dark:bg-white/20">{{ $counts['security'] }}</span>
                    </button>

                    <button type="button"
                            @click="selectedType = 'chore'"
                            :class="selectedType === 'chore' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-indigo-50 border border-gray-200 dark:border-gray-700'"
                            class="px-3 py-1.5 rounded-xl text-xs font-bold transition shrink-0 flex items-center gap-1.5">
                        <span>⚙️ Maintenance</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-black/10 dark:bg-white/20">{{ $counts['chore'] }}</span>
                    </button>
                </div>

                <!-- Instant Search Input -->
                <div class="relative min-w-[240px]">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text"
                           x-model="searchQuery"
                           placeholder="Filtrer par mot-clé, #commit..."
                           class="w-full pl-9 pr-8 py-1.5 text-xs bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-800 dark:text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                    <button type="button"
                            x-show="searchQuery"
                            @click="searchQuery = ''"
                            class="absolute inset-y-0 right-2.5 flex items-center text-gray-400 hover:text-gray-600">
                        ✕
                    </button>
                </div>
            </div>

            <!-- Timeline Entries -->
            <div class="relative p-4 sm:p-6 space-y-6">
                <!-- Vertical continuous connector line -->
                <div class="absolute left-7 sm:left-9 top-8 bottom-8 w-0.5 bg-gray-200 dark:bg-gray-800 pointer-events-none"></div>

                @forelse(($info['commits'] ?? []) as $index => $commit)
                    @php
                        $type = $commit['type'] ?? 'other';
                    @endphp
                    <div x-show="matches('{{ $type }}', '{{ addslashes($commit['subject'] ?? '') }}', '{{ $commit['hash'] ?? '' }}', '{{ addslashes($commit['author'] ?? '') }}')"
                         class="relative flex items-start gap-4 group">
                        
                        <!-- Timeline Node Dot with Icon -->
                        <div class="relative z-10 w-8 h-8 sm:w-10 sm:h-10 rounded-2xl flex items-center justify-center shrink-0 shadow-xs ring-4 ring-white dark:ring-gray-900 transition group-hover:scale-110
                            @if($type === 'feat') bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300
                            @elseif($type === 'fix') bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300
                            @elseif($type === 'security') bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300
                            @elseif($type === 'chore') bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300
                            @else bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300 @endif">
                            
                            @if($type === 'feat')
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                            @elseif($type === 'fix')
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            @elseif($type === 'security')
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            @else
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                            @endif
                        </div>

                        <!-- Card Content -->
                        <div class="flex-1 bg-gray-50/60 dark:bg-gray-800/40 hover:bg-gray-50 dark:hover:bg-gray-800/70 p-4 sm:p-5 rounded-2xl border border-gray-200/80 dark:border-gray-800 transition space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <!-- Badge Type -->
                                    <span class="px-2.5 py-0.5 text-[10px] font-black rounded-full uppercase tracking-wider
                                        @if($type === 'feat') bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300
                                        @elseif($type === 'fix') bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300
                                        @elseif($type === 'security') bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300
                                        @elseif($type === 'chore') bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300
                                        @else bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300 @endif">
                                        {{ $type }}
                                    </span>

                                    <!-- Commit Hash Button -->
                                    <a href="https://github.com/haithem-rtibi/eco-lave/commit/{{ $commit['hash'] ?? 'master' }}" target="_blank"
                                       class="font-mono text-xs font-black text-gray-800 dark:text-gray-200 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 hover:border-emerald-500 hover:text-emerald-600 px-2 py-0.5 rounded-lg transition flex items-center gap-1 shadow-2xs">
                                        <span>#{{ $commit['hash'] ?? 'master' }}</span>
                                        <svg class="w-3 h-3 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>

                                    <span class="text-xs text-gray-500">par <strong class="text-gray-700 dark:text-gray-300 font-semibold">{{ $commit['author'] ?? 'Admin' }}</strong></span>
                                </div>

                                <!-- Date & Deployed Seal -->
                                <div class="flex items-center gap-2 text-xs text-gray-400">
                                    <span class="text-[11px] font-medium">
                                        {{ rescue(fn() => \Carbon\Carbon::parse($commit['date'] ?? '')->format('d/m/Y à H:i'), $commit['date'] ?? '') }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-400 border border-emerald-200/80 dark:border-emerald-800">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        <span>Déployé</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Commit Message Title -->
                            <p class="text-xs sm:text-sm font-bold text-gray-900 dark:text-white leading-relaxed">
                                {{ $commit['subject'] ?? 'Mise à jour' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-gray-500 text-xs">
                        Aucun historique git trouvé.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-filament-panels::page>

