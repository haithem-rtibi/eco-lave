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
        /* Scoped System Updates Theme - 100% independent of external Tailwind utilities */
        .su-container {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        /* Scoped SVG Icon sizing overrides (only inside dedicated icon containers) */
        .su-icon-box svg,
        .su-stat-icon svg,
        .su-badge-icon svg,
        .su-item-icon svg {
            display: block;
            flex-shrink: 0;
        }
        .su-icon-box {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .su-icon-box svg,
        .su-stat-icon svg {
            width: 1.25rem;
            height: 1.25rem;
        }
        .su-badge-icon svg {
            width: 0.875rem;
            height: 0.875rem;
        }

        /* 1. Hero Card */
        .su-hero {
            background: linear-gradient(135deg, #090d16 0%, #0f172a 50%, #064e3b 100%);
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: 1rem;
            padding: 1.25rem;
            color: #ffffff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
            display: flex;
            flex-direction: column;
            gap: 0.875rem;
        }
        @media (min-width: 640px) {
            .su-hero {
                padding: 1.5rem;
            }
        }

        .su-hero-pills {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
        }
        .su-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: 0.02em;
        }
        .su-pill-emerald {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.35);
        }
        .su-pill-blue {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.35);
        }
        .su-pill-gray {
            background: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.15);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .su-pill-gray:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }
        .su-pulse-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #10b981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: su-pulse 2s infinite;
        }
        @keyframes su-pulse {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .su-hero-title {
            font-size: 1.125rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.3;
            margin: 0;
        }
        @media (min-width: 640px) {
            .su-hero-title {
                font-size: 1.375rem;
            }
        }
        .su-hero-desc {
            font-size: 0.75rem;
            color: #94a3b8;
            line-height: 1.5;
            margin: 0;
            max-width: 48rem;
        }
        .su-code-tag {
            padding: 0.125rem 0.375rem;
            border-radius: 0.375rem;
            background: rgba(255, 255, 255, 0.12);
            color: #34d399;
            font-family: ui-monospace, monospace;
            font-size: 0.6875rem;
        }

        /* 2. Stat Cards Grid */
        .su-stats-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        @media (min-width: 480px) {
            .su-stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (min-width: 1024px) {
            .su-stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .su-stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.875rem;
            padding: 0.875rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.875rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .dark .su-stat-card {
            background: #111827;
            border-color: #1f2937;
        }
        .su-stat-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.625rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .su-icon-emerald { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .dark .su-icon-emerald { background: rgba(5, 150, 105, 0.15); color: #34d399; border-color: rgba(5, 150, 105, 0.3); }

        .su-icon-blue { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
        .dark .su-icon-blue { background: rgba(37, 99, 235, 0.15); color: #60a5fa; border-color: rgba(37, 99, 235, 0.3); }

        .su-icon-amber { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
        .dark .su-icon-amber { background: rgba(217, 119, 6, 0.15); color: #fbbf24; border-color: rgba(217, 119, 6, 0.3); }

        .su-icon-purple { background: #faf5ff; color: #7c3aed; border: 1px solid #e9d5ff; }
        .dark .su-icon-purple { background: rgba(124, 58, 237, 0.15); color: #c084fc; border-color: rgba(124, 58, 237, 0.3); }

        .su-stat-info {
            display: flex;
            flex-direction: column;
            gap: 0.125rem;
            min-width: 0;
            flex: 1;
        }
        .su-stat-label {
            font-size: 0.6875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
        }
        .dark .su-stat-label { color: #94a3b8; }

        .su-stat-val {
            font-size: 0.9375rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dark .su-stat-val { color: #f8fafc; }

        .su-stat-sub {
            font-size: 0.6875rem;
            font-weight: 500;
            color: #94a3b8;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dark .su-stat-sub { color: #64748b; }

        /* 3. Changelog Card */
        .su-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .dark .su-card {
            background: #111827;
            border-color: #1f2937;
        }

        .su-controls-bar {
            padding: 0.875rem 1rem;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        @media (min-width: 768px) {
            .su-controls-bar {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 1rem 1.25rem;
            }
        }
        .dark .su-controls-bar {
            background: rgba(17, 24, 39, 0.6);
            border-color: #1f2937;
        }

        .su-filter-pills {
            display: flex;
            align-items: center;
            gap: 0.375rem;
            overflow-x: auto;
            padding-bottom: 0.25rem;
            -webkit-overflow-scrolling: touch;
        }
        @media (min-width: 768px) {
            .su-filter-pills {
                padding-bottom: 0;
            }
        }

        .su-filter-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.75rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            transition: all 0.15s ease;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .dark .su-filter-btn {
            background: #1e293b;
            border-color: #334155;
            color: #cbd5e1;
        }
        .su-filter-btn:hover {
            border-color: #10b981;
            color: #059669;
        }
        .su-filter-btn.active-all {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }
        .dark .su-filter-btn.active-all {
            background: #ffffff;
            color: #0f172a;
            border-color: #ffffff;
        }
        .su-filter-btn.active-feat {
            background: #059669;
            color: #ffffff;
            border-color: #059669;
        }
        .su-filter-btn.active-fix {
            background: #d97706;
            color: #ffffff;
            border-color: #d97706;
        }
        .su-filter-btn.active-security {
            background: #dc2626;
            color: #ffffff;
            border-color: #dc2626;
        }
        .su-filter-btn.active-chore {
            background: #4f46e5;
            color: #ffffff;
            border-color: #4f46e5;
        }
        .su-pill-count {
            font-size: 0.625rem;
            padding: 0.125rem 0.375rem;
            border-radius: 9999px;
            background: rgba(0, 0, 0, 0.08);
            font-weight: 700;
        }
        .active-all .su-pill-count,
        .active-feat .su-pill-count,
        .active-fix .su-pill-count,
        .active-security .su-pill-count,
        .active-chore .su-pill-count {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }

        .su-search-box {
            position: relative;
            width: 100%;
        }
        @media (min-width: 768px) {
            .su-search-box {
                max-width: 18rem;
            }
        }
        .su-search-input {
            width: 100%;
            padding: 0.4375rem 2rem 0.4375rem 0.75rem;
            font-size: 0.75rem;
            border-radius: 0.5rem;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .dark .su-search-input {
            background: #1e293b;
            border-color: #334155;
            color: #f8fafc;
        }
        .su-search-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
        }
        .su-search-clear {
            position: absolute;
            right: 0.625rem;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #94a3b8;
            cursor: pointer;
            font-size: 0.75rem;
            padding: 0;
            line-height: 1;
        }

        /* 4. Timeline Feed */
        .su-feed {
            padding: 0.875rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        @media (min-width: 640px) {
            .su-feed {
                padding: 1.25rem;
                gap: 0.875rem;
            }
        }

        .su-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 0.875rem 1rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            transition: all 0.15s ease;
        }
        .dark .su-item {
            background: rgba(30, 41, 59, 0.4);
            border-color: #1f2937;
        }
        .su-item:hover {
            border-color: #cbd5e1;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }
        .dark .su-item:hover {
            border-color: #334155;
            background: rgba(30, 41, 59, 0.7);
        }

        .su-item-icon {
            width: 2rem;
            height: 2rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 0.125rem;
        }
        .su-item-icon svg {
            width: 1rem !important;
            height: 1rem !important;
        }

        .su-item-content {
            display: flex;
            flex-direction: column;
            gap: 0.375rem;
            flex: 1;
            min-width: 0;
        }

        .su-item-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }
        .su-item-tags {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.375rem;
        }

        .su-badge-tag {
            font-size: 0.6875rem;
            font-weight: 700;
            padding: 0.125rem 0.5rem;
            border-radius: 0.375rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            line-height: 1.2;
        }
        .su-badge-feat { background: #dcfce7; color: #15803d; }
        .dark .su-badge-feat { background: rgba(22, 163, 74, 0.2); color: #4ade80; }

        .su-badge-fix { background: #fef3c7; color: #b45309; }
        .dark .su-badge-fix { background: rgba(217, 119, 6, 0.2); color: #fbbf24; }

        .su-badge-security { background: #fee2e2; color: #b91c1c; }
        .dark .su-badge-security { background: rgba(220, 38, 38, 0.2); color: #f87171; }

        .su-badge-chore { background: #e0e7ff; color: #4338ca; }
        .dark .su-badge-chore { background: rgba(79, 70, 229, 0.2); color: #818cf8; }

        .su-badge-other { background: #f1f5f9; color: #475569; }
        .dark .su-badge-other { background: #334155; color: #94a3b8; }

        .su-hash-link {
            font-family: ui-monospace, monospace;
            font-size: 0.6875rem;
            font-weight: 700;
            color: #475569;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            padding: 0.125rem 0.375rem;
            border-radius: 0.375rem;
            text-decoration: none;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.125rem;
        }
        .dark .su-hash-link {
            background: #1e293b;
            border-color: #334155;
            color: #cbd5e1;
        }
        .su-hash-link:hover {
            border-color: #10b981;
            color: #059669;
        }

        .su-author {
            font-size: 0.6875rem;
            color: #64748b;
        }
        .dark .su-author { color: #94a3b8; }

        .su-date-box {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.6875rem;
            color: #64748b;
        }
        .dark .su-date-box { color: #94a3b8; }

        .su-deployed-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.625rem;
            font-weight: 700;
            color: #15803d;
            background: #dcfce7;
            padding: 0.125rem 0.375rem;
            border-radius: 0.25rem;
        }
        .dark .su-deployed-badge {
            background: rgba(22, 163, 74, 0.2);
            color: #4ade80;
        }

        .su-subject {
            font-size: 0.8125rem;
            font-weight: 600;
            color: #0f172a;
            line-height: 1.4;
            margin: 0;
            word-break: break-word;
        }
        .dark .su-subject { color: #f1f5f9; }

        .su-empty {
            padding: 3rem 1rem;
            text-align: center;
            color: #94a3b8;
            font-size: 0.8125rem;
        }
    </style>

    <div class="su-container" x-data="{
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

        <!-- 1. Hero Card: Live Pipeline Status -->
        <div class="su-hero">
            <div class="su-hero-pills">
                <span class="su-pill su-pill-emerald">
                    <span class="su-pulse-dot"></span>
                    <span>Production Stable {{ $info['version'] ?? ('v' . config('app.version', '1.8.0')) }}</span>
                </span>
                <span class="su-pill su-pill-blue">
                    <span class="su-badge-icon">
                        <x-filament::icon icon="heroicon-m-bolt" />
                    </span>
                    <span>CI/CD Webhook Actif (~0.8s)</span>
                </span>
                <a href="{{ rtrim((string) config('app.repo_url', 'https://github.com/haithem-rtibi/eco-lave'), '/') }}/commit/{{ $info['current_commit'] ?? 'master' }}" target="_blank" rel="noopener noreferrer" class="su-pill su-pill-gray">
                    <span>#{{ $info['current_commit'] ?? 'master' }}</span>
                </a>
            </div>

            <div>
                <h2 class="su-hero-title">
                    Journal des Déploiements & Mises à Jour
                </h2>
                <p class="su-hero-desc">
                    Déploiement continu vers le serveur cPanel en ~0.8s dès chaque push sur la branche <span class="su-code-tag">{{ $info['branch'] ?? 'master' }}</span>.
                </p>
            </div>
        </div>

        <!-- 2. Metric Stat Cards Grid -->
        <div class="su-stats-grid">
            <!-- Stat 1: Version Release -->
            <div class="su-stat-card">
                <div class="su-stat-icon su-icon-emerald">
                    <x-filament::icon icon="heroicon-o-tag" />
                </div>
                <div class="su-stat-info">
                    <span class="su-stat-label">Version Release</span>
                    <span class="su-stat-val">{{ $info['version'] ?? ('v' . config('app.version', '1.8.0')) }}</span>
                    <span class="su-stat-sub">Semantic Versioning</span>
                </div>
            </div>

            <!-- Stat 2: Pipeline CI/CD -->
            <div class="su-stat-card">
                <div class="su-stat-icon su-icon-blue">
                    <x-filament::icon icon="heroicon-o-bolt" />
                </div>
                <div class="su-stat-info">
                    <span class="su-stat-label">Pipeline CI/CD</span>
                    <span class="su-stat-val">Auto-Sync (~0.8s)</span>
                    <span class="su-stat-sub">Branche {{ $info['branch'] ?? 'master' }}</span>
                </div>
            </div>

            <!-- Stat 3: Environment -->
            <div class="su-stat-card">
                <div class="su-stat-icon su-icon-amber">
                    <x-filament::icon icon="heroicon-o-server-stack" />
                </div>
                <div class="su-stat-info">
                    <span class="su-stat-label">Environnement</span>
                    <span class="su-stat-val">PHP {{ explode('-', $info['php_version'] ?? PHP_VERSION)[0] }}</span>
                    <span class="su-stat-sub">Laravel {{ app()->version() }} • Tunis</span>
                </div>
            </div>

            <!-- Stat 4: Commits -->
            <div class="su-stat-card">
                <div class="su-stat-icon su-icon-purple">
                    <x-filament::icon icon="heroicon-o-clock" />
                </div>
                <div class="su-stat-info">
                    <span class="su-stat-label">Historique Commits</span>
                    <span class="su-stat-val">{{ $counts['total'] }} Déployés</span>
                    <span class="su-stat-sub">{{ $counts['feat'] }} feats • {{ $counts['fix'] }} fixes</span>
                </div>
            </div>
        </div>

        <!-- 3. Changelog Card -->
        <div class="su-card">
            <!-- Controls Bar: Filter Chips & Search -->
            <div class="su-controls-bar">
                <!-- Filter Pills -->
                <div class="su-filter-pills">
                    <button type="button"
                            @click="selectedType = 'all'"
                            :class="selectedType === 'all' ? 'active-all' : ''"
                            class="su-filter-btn">
                        <span>Tous</span>
                        <span class="su-pill-count">{{ $counts['total'] }}</span>
                    </button>

                    <button type="button"
                            @click="selectedType = 'feat'"
                            :class="selectedType === 'feat' ? 'active-feat' : ''"
                            class="su-filter-btn">
                        <span class="su-badge-icon"><x-filament::icon icon="heroicon-m-sparkles" /></span>
                        <span>Feats</span>
                        <span class="su-pill-count">{{ $counts['feat'] }}</span>
                    </button>

                    <button type="button"
                            @click="selectedType = 'fix'"
                            :class="selectedType === 'fix' ? 'active-fix' : ''"
                            class="su-filter-btn">
                        <span class="su-badge-icon"><x-filament::icon icon="heroicon-m-wrench" /></span>
                        <span>Fixes</span>
                        <span class="su-pill-count">{{ $counts['fix'] }}</span>
                    </button>

                    <button type="button"
                            @click="selectedType = 'security'"
                            :class="selectedType === 'security' ? 'active-security' : ''"
                            class="su-filter-btn">
                        <span class="su-badge-icon"><x-filament::icon icon="heroicon-m-shield-check" /></span>
                        <span>Sécurité</span>
                        <span class="su-pill-count">{{ $counts['security'] }}</span>
                    </button>

                    <button type="button"
                            @click="selectedType = 'chore'"
                            :class="selectedType === 'chore' ? 'active-chore' : ''"
                            class="su-filter-btn">
                        <span class="su-badge-icon"><x-filament::icon icon="heroicon-m-cog-6-tooth" /></span>
                        <span>Chore</span>
                        <span class="su-pill-count">{{ $counts['chore'] }}</span>
                    </button>
                </div>

                <!-- Instant Search Input -->
                <div class="su-search-box">
                    <input type="text"
                           x-model="searchQuery"
                           placeholder="Rechercher #hash, mot-clé..."
                           class="su-search-input">
                    <button type="button"
                            x-show="searchQuery"
                            @click="searchQuery = ''"
                            class="su-search-clear">
                        ✕
                    </button>
                </div>
            </div>

            <!-- Commit Timeline Feed -->
            <div class="su-feed">
                @forelse($commits as $commit)
                    @php
                        $type = $commit['type'] ?? 'other';
                        $iconName = match($type) {
                            'feat' => 'heroicon-m-sparkles',
                            'fix' => 'heroicon-m-wrench',
                            'security' => 'heroicon-m-shield-check',
                            'chore' => 'heroicon-m-cog-6-tooth',
                            default => 'heroicon-m-cube',
                        };
                        $iconClass = match($type) {
                            'feat' => 'su-icon-emerald',
                            'fix' => 'su-icon-amber',
                            'security' => 'su-icon-purple',
                            'chore' => 'su-icon-blue',
                            default => '',
                        };
                        $badgeClass = match($type) {
                            'feat' => 'su-badge-feat',
                            'fix' => 'su-badge-fix',
                            'security' => 'su-badge-security',
                            'chore' => 'su-badge-chore',
                            default => 'su-badge-other',
                        };
                    @endphp
                    <div x-show="matches('{{ $type }}', @js($commit['subject'] ?? ''), @js($commit['hash'] ?? ''), @js($commit['author'] ?? ''))"
                         class="su-item">
                        
                        <!-- Mini Icon Node -->
                        <div class="su-item-icon {{ $iconClass }}">
                            <x-filament::icon :icon="$iconName" />
                        </div>

                        <!-- Card Body -->
                        <div class="su-item-content">
                            <div class="su-item-header">
                                <div class="su-item-tags">
                                    <span class="su-badge-tag {{ $badgeClass }}">
                                        {{ $type }}
                                    </span>

                                    <a href="{{ rtrim((string) config('app.repo_url', 'https://github.com/haithem-rtibi/eco-lave'), '/') }}/commit/{{ $commit['hash'] ?? 'master' }}" target="_blank" rel="noopener noreferrer"
                                       class="su-hash-link">
                                        <span>#{{ $commit['hash'] ?? 'master' }}</span>
                                    </a>

                                    <span class="su-author">par <strong>{{ $commit['author'] ?? 'Admin' }}</strong></span>
                                </div>

                                <div class="su-date-box">
                                    <span>
                                        {{ rescue(fn() => \Carbon\Carbon::parse($commit['date'] ?? '')->format('d/m/Y à H:i'), $commit['date'] ?? '') }}
                                    </span>
                                    <span class="su-deployed-badge">
                                        ✓ Déployé
                                    </span>
                                </div>
                            </div>

                            <!-- Subject Message -->
                            <p class="su-subject">
                                {{ $commit['subject'] ?? 'Mise à jour' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="su-empty">
                        Aucun historique git trouvé.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</x-filament-panels::page>


