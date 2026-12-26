<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ar', 'tn']) ? 'rtl' : 'ltr' }}" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <title>@yield('title', $seoTitle ?? ($storeName ?? 'Spons Store'))</title>
    <meta name="description" content="@yield('meta_description', $seoDesc ?? ($storeTagline ?? 'Le N°1 des abonnements et produits high-tech en Tunisie'))">
    <meta name="keywords" content="@yield('meta_keywords', $seoKeywords ?? 'e-commerce tunisie, d17, abonnements netflix spotify, sobflous tunisie')">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- OpenGraph (Facebook Ads & WhatsApp Sharing) -->
    <meta property="og:site_name" content="{{ $storeName ?? 'Spons Store' }}">
    <meta property="og:title" content="@yield('og_title', $seoTitle ?? ($storeName ?? 'Spons Store'))">
    <meta property="og:description" content="@yield('og_description', $seoDesc ?? ($storeTagline ?? 'Le N°1 des abonnements et produits high-tech en Tunisie'))">
    <meta property="og:image" content="@yield('og_image', 'https://images.unsplash.com/photo-1574375927938-d5a98e8ffe85?w=1200&auto=format&fit=crop&q=80')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="{{ in_array(app()->getLocale(), ['ar', 'tn']) ? 'ar_AR' : (app()->getLocale() === 'en' ? 'en_US' : 'fr_FR') }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', $seoTitle ?? ($storeName ?? 'Spons Store'))">
    <meta name="twitter:description" content="@yield('og_description', $seoDesc ?? ($storeTagline ?? 'Le N°1 des abonnements et produits high-tech en Tunisie'))">
    <meta name="twitter:image" content="@yield('og_image', 'https://images.unsplash.com/photo-1574375927938-d5a98e8ffe85?w=1200&auto=format&fit=crop&q=80')">

    @if(!empty($pwaEnabled))
    <!-- PWA Web App Manifest & Mobile Meta -->
    <link rel="manifest" href="{{ route('pwa.manifest') }}">
    <meta name="theme-color" content="{{ $pwaThemeColor ?? ($primaryColor ?? '#059669') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ $pwaShortName ?? ($storeName ?? 'Spons') }}">
    <link rel="apple-touch-icon" href="{{ $pwaIconUrl }}">
    @endif

    @php
        $cleanPixelId = preg_replace('/[^0-9]/', '', (string) ($pixelId ?? ''));
    @endphp
    @if(!empty($cleanPixelId))
        <!-- Meta Pixel Code (Facebook Ads Conversion Engine) -->
        <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ $cleanPixelId }}');
        fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id={{ $cleanPixelId }}&ev=PageView&noscript=1"/></noscript>
    @endif

    <!-- Fonts & Icons: Inter, Tajawal & Google Material Symbols Outlined -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <!-- Dynamic Theme Color Setup from StoreSettings -->
    @php
        $brandColor = $primaryColor ?? \App\Models\StoreSetting::get('primary_color', '#10b981');
        if (empty($brandColor)) {
            $brandColor = '#10b981';
        }
        
        // Calculate RGB and color variants
        $cleanHex = ltrim($brandColor, '#');
        if (strlen($cleanHex) === 3) {
            $cleanHex = $cleanHex[0].$cleanHex[0].$cleanHex[1].$cleanHex[1].$cleanHex[2].$cleanHex[2];
        }
        if (strlen($cleanHex) !== 6) {
            $cleanHex = '10b981';
        }
        $r = hexdec(substr($cleanHex, 0, 2));
        $g = hexdec(substr($cleanHex, 2, 2));
        $b = hexdec(substr($cleanHex, 4, 2));

        // Darker shade for hover (approx 18% darker)
        $darkR = max(0, min(255, (int)($r * 0.82)));
        $darkG = max(0, min(255, (int)($g * 0.82)));
        $darkB = max(0, min(255, (int)($b * 0.82)));
        $brandColorDark = sprintf('#%02x%02x%02x', $darkR, $darkG, $darkB);

        // Soft tints
        $brandColor50 = sprintf('rgba(%d, %d, %d, 0.08)', $r, $g, $b);
        $brandColor100 = sprintf('rgba(%d, %d, %d, 0.15)', $r, $g, $b);
        $brandColor200 = sprintf('rgba(%d, %d, %d, 0.25)', $r, $g, $b);
    @endphp

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    screens: {
                        'xs': '400px',
                    },
                    fontFamily: {
                        sans: ['{{ in_array(app()->getLocale(), ["ar", "tn"]) ? "Tajawal" : "Inter" }}', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            DEFAULT: '{{ $brandColor }}',
                            50: '{{ $brandColor50 }}',
                            100: '{{ $brandColor100 }}',
                            500: '{{ $brandColor }}',
                            600: '{{ $brandColor }}',
                            700: '{{ $brandColorDark }}',
                        },
                        emerald: {
                            50: '{{ $brandColor50 }}',
                            100: '{{ $brandColor100 }}',
                            200: '{{ $brandColor200 }}',
                            500: '{{ $brandColor }}',
                            600: '{{ $brandColor }}',
                            700: '{{ $brandColorDark }}',
                            800: '{{ $brandColorDark }}',
                            900: '{{ $brandColorDark }}',
                            950: '#0b1120',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --brand-primary: {{ $brandColor }};
            --brand-dark: {{ $brandColorDark }};
            --brand-50: {{ $brandColor50 }};
            --brand-100: {{ $brandColor100 }};
        }
        html, body {
            overflow-x: hidden;
            max-width: 100vw;
        }
        body {
            font-family: '{{ in_array(app()->getLocale(), ["ar", "tn"]) ? "Tajawal" : "Inter" }}', sans-serif;
            background-color: #f8fafc;
        }
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined';
            font-weight: normal;
            font-style: normal;
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            -webkit-font-smoothing: antialiased;
            user-select: none;
        }

        /* Dynamic Brand Overrides guaranteeing exact color change from Admin */
        .bg-emerald-600 { background-color: {{ $brandColor }} !important; }
        .hover\:bg-emerald-700:hover { background-color: {{ $brandColorDark }} !important; }
        .text-emerald-600 { color: {{ $brandColor }} !important; }
        .text-emerald-700 { color: {{ $brandColorDark }} !important; }
        .text-emerald-500 { color: {{ $brandColor }} !important; }
        .border-emerald-500 { border-color: {{ $brandColor }} !important; }
        .border-emerald-600 { border-color: {{ $brandColor }} !important; }
        .focus\:border-emerald-500:focus { border-color: {{ $brandColor }} !important; }
        .focus\:ring-emerald-500:focus { --tw-ring-color: {{ $brandColor }} !important; }
        .bg-emerald-50 { background-color: {{ $brandColor50 }} !important; }
        .bg-emerald-600\/10 { background-color: {{ $brandColor50 }} !important; }
        .bg-emerald-500\/20 { background-color: {{ $brandColor100 }} !important; }
        .border-emerald-200 { border-color: {{ $brandColor100 }} !important; }
        .border-emerald-400\/30 { border-color: {{ $brandColor200 }} !important; }
        .from-emerald-600 { --tw-gradient-from: {{ $brandColor }} var(--tw-gradient-from-position, 0%) !important; }
        .to-emerald-700 { --tw-gradient-to: {{ $brandColorDark }} var(--tw-gradient-to-position, 100%) !important; }

        .bg-brand { background-color: var(--brand-primary) !important; }
        .text-brand { color: var(--brand-primary) !important; }
        .border-brand { border-color: var(--brand-primary) !important; }
        .hover\:bg-brand-dark:hover { background-color: var(--brand-dark) !important; }
        .focus\:ring-brand:focus { --tw-ring-color: var(--brand-primary) !important; }
        [x-cloak] { display: none !important; }

        /* Custom mobile scrollbar hide */
        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @yield('schema_org')
</head>
<body class="bg-slate-50 text-slate-900 antialiased flex flex-col min-h-screen overflow-x-clip w-full pb-20 md:pb-0">

    @if(!empty($announcement))
        <!-- Top Announcement Bar -->
        <div class="bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 text-white text-[11px] sm:text-xs font-bold py-2 px-3 sm:px-4 text-center tracking-wide shadow-sm flex items-center justify-center gap-2">
            <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-200 shrink-0"></span>
            <span>{{ $announcement }}</span>
        </div>
    @endif

    <!-- Header Navigation -->
    <header class="bg-white/95 backdrop-blur-md border-b border-gray-200/80 sticky top-0 z-40 shadow-xs">
        <div class="max-w-6xl mx-auto px-3 sm:px-6 h-14 sm:h-16 flex items-center justify-between gap-3">
            
            <!-- Store Brand & Logo (Linked to StoreSettings CMS) -->
            <a href="{{ route('store.index') }}" class="flex items-center gap-2 group min-w-0 shrink">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-600 text-white font-black flex items-center justify-center text-sm sm:text-base shadow-sm group-hover:scale-105 transition shrink-0">
                    <span class="material-symbols-outlined text-[20px]">bolt</span>
                </div>
                <div class="min-w-0">
                    <span class="font-extrabold text-sm sm:text-base md:text-lg tracking-tight text-gray-900 block leading-tight truncate group-hover:text-emerald-600 transition">
                        {{ explode(' - ', $storeName ?? 'Spons Store')[0] }}
                    </span>
                    <span class="inline-flex items-center gap-1 text-[9px] sm:text-[10px] text-emerald-600 font-extrabold uppercase tracking-wider truncate">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <span>Tunisie</span>
                    </span>
                </div>
            </a>

            <!-- Right Nav: Language Switcher & Actions -->
            <div class="flex items-center gap-2 shrink-0">

                <!-- Language Switcher Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.outside="open = false"
                            class="flex items-center gap-1 text-[11px] sm:text-xs font-bold bg-gray-100 hover:bg-gray-200 text-gray-700 px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl transition">
                        <span class="material-symbols-outlined text-[16px] text-gray-500">translate</span>
                        <span class="uppercase font-bold text-[11px]">{{ app()->getLocale() }}</span>
                        <span class="material-symbols-outlined text-[16px] text-gray-400">expand_more</span>
                    </button>

                    <div x-show="open" x-cloak
                         class="absolute {{ in_array(app()->getLocale(), ['ar', 'tn']) ? 'left-0' : 'right-0' }} mt-1.5 w-40 bg-white rounded-2xl shadow-xl border border-gray-100 py-1.5 z-50 text-xs font-semibold overflow-hidden">
                        <a href="{{ route('lang.switch', 'fr') }}"
                           class="flex items-center gap-2.5 px-3 py-2 hover:bg-emerald-50 transition {{ app()->getLocale() === 'fr' ? 'text-emerald-600 font-bold bg-emerald-50/60' : 'text-gray-700' }}">
                            <span class="w-5 h-5 rounded-md bg-gray-100 flex items-center justify-center font-bold text-[9px] text-gray-700 uppercase shrink-0">FR</span> <span>Français</span>
                        </a>
                        <a href="{{ route('lang.switch', 'tn') }}"
                           class="flex items-center gap-2.5 px-3 py-2 hover:bg-emerald-50 transition {{ app()->getLocale() === 'tn' ? 'text-emerald-600 font-bold bg-emerald-50/60' : 'text-gray-700' }}">
                            <span class="w-5 h-5 rounded-md bg-gray-100 flex items-center justify-center font-bold text-[9px] text-gray-700 uppercase shrink-0">TN</span> <span>تونسي (دارجة)</span>
                        </a>
                        <a href="{{ route('lang.switch', 'ar') }}"
                           class="flex items-center gap-2.5 px-3 py-2 hover:bg-emerald-50 transition {{ app()->getLocale() === 'ar' ? 'text-emerald-600 font-bold bg-emerald-50/60' : 'text-gray-700' }}">
                            <span class="w-5 h-5 rounded-md bg-gray-100 flex items-center justify-center font-bold text-[9px] text-gray-700 uppercase shrink-0">AR</span> <span>العربية</span>
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}"
                           class="flex items-center gap-2.5 px-3 py-2 hover:bg-emerald-50 transition {{ app()->getLocale() === 'en' ? 'text-emerald-600 font-bold bg-emerald-50/60' : 'text-gray-700' }}">
                            <span class="w-5 h-5 rounded-md bg-gray-100 flex items-center justify-center font-bold text-[9px] text-gray-700 uppercase shrink-0">EN</span> <span>English</span>
                        </a>
                    </div>
                </div>

                <!-- Categories Link (Desktop) -->
                <a href="{{ route('categories.index') }}"
                   title="{{ __('categories') }}"
                   class="hidden sm:inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-bold text-gray-700 hover:text-emerald-600 bg-gray-100 hover:bg-gray-200 px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl transition {{ request()->routeIs('categories.*') || request()->routeIs('category.*') ? 'text-emerald-600 bg-emerald-50 font-black' : '' }}">
                    <span class="material-symbols-outlined text-[16px]">category</span>
                    <span>{{ __('categories') }}</span>
                </a>

                <!-- Track Order Button (Desktop) -->
                <a href="{{ route('order.track') }}"
                   title="{{ __('track_order') }}"
                   class="hidden sm:inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-bold text-gray-700 hover:text-emerald-600 bg-gray-100 hover:bg-gray-200 px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl transition {{ request()->routeIs('order.track') ? 'text-emerald-600 bg-emerald-50 font-black' : '' }}">
                    <span class="material-symbols-outlined text-[16px] text-gray-600">local_shipping</span>
                    <span>{{ __('track_order') }}</span>
                </a>

                <!-- WhatsApp Top Header Button -->
                @if(!empty($whatsapp))
                    <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Bonjour, j\'ai une question sur vos offres.') }}"
                       target="_blank"
                       title="WhatsApp"
                       class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl shadow-xs transition">
                        <span class="material-symbols-outlined text-[16px]">chat</span>
                        <span class="hidden md:inline">WhatsApp</span>
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow w-full pb-16 sm:pb-8">
        <!-- Prominent Fixed Top Notification (Visible at top on Mobile & Desktop) -->
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms
                 class="fixed top-4 inset-x-3 sm:inset-x-auto {{ in_array(app()->getLocale(), ['ar', 'tn']) ? 'sm:left-6' : 'sm:right-6' }} sm:max-w-md z-50 shadow-2xl rounded-2xl bg-emerald-700 text-white p-3.5 sm:p-4 flex items-center justify-between gap-3 border border-emerald-500 animate-in fade-in slide-in-from-top-4 duration-300">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="material-symbols-outlined text-[22px] text-emerald-200 shrink-0">check_circle</span>
                    <span class="text-xs sm:text-sm font-bold leading-tight">{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-emerald-200 hover:text-white transition p-1 shrink-0" aria-label="Fermer">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms
                 class="fixed top-4 inset-x-3 sm:inset-x-auto {{ in_array(app()->getLocale(), ['ar', 'tn']) ? 'sm:left-6' : 'sm:right-6' }} sm:max-w-md z-50 shadow-2xl rounded-2xl bg-red-700 text-white p-3.5 sm:p-4 flex items-center justify-between gap-3 border border-red-500 animate-in fade-in slide-in-from-top-4 duration-300">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="material-symbols-outlined text-[22px] text-red-200 shrink-0">error</span>
                    <span class="text-xs sm:text-sm font-bold leading-tight">{{ session('error') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-red-200 hover:text-white transition p-1 shrink-0" aria-label="Fermer">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Floating WhatsApp Widget for Desktop -->
    @if(!empty($whatsapp))
        <div class="hidden md:block fixed bottom-6 {{ in_array(app()->getLocale(), ['ar', 'tn']) ? 'left-6' : 'right-6' }} z-50">
            <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Bonjour, je souhaite commander ou poser une question.') }}"
               target="_blank"
               class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-3 rounded-full shadow-xl hover:scale-105 transition transform duration-200">
                <span class="material-symbols-outlined text-[24px]">chat</span>
                <span class="text-sm">{{ __('need_help') }}</span>
            </a>
        </div>
    @endif

    <!-- Mobile Bottom Navigation Bar -->
    @if(!request()->routeIs('product.show'))
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-gray-200/90 shadow-[0_-4px_20px_rgba(0,0,0,0.06)] flex items-center justify-around h-14 sm:h-16 px-1">
        <!-- Accueil -->
        <a href="{{ route('store.index') }}"
           class="flex-1 flex flex-col items-center justify-center py-1 text-center transition {{ request()->routeIs('store.index') && !request('type') && !request('category') ? 'text-emerald-600 font-bold' : 'text-gray-500 hover:text-emerald-600' }}">
            <span class="material-symbols-outlined text-[20px] leading-none">home</span>
            <span class="text-[9px] font-semibold mt-1 whitespace-nowrap leading-none">{{ __('nav_home') }}</span>
        </a>

        <!-- Catégories -->
        <a href="{{ route('categories.index') }}"
           class="flex-1 flex flex-col items-center justify-center py-1 text-center transition {{ request()->routeIs('categories.*') || request()->routeIs('category.*') ? 'text-emerald-600 font-bold' : 'text-gray-500 hover:text-emerald-600' }}">
            <span class="material-symbols-outlined text-[20px] leading-none">category</span>
            <span class="text-[9px] font-semibold mt-1 whitespace-nowrap leading-none">{{ __('nav_categories') }}</span>
        </a>

        <!-- Suivi -->
        <a href="{{ route('order.track') }}"
           class="flex-1 flex flex-col items-center justify-center py-1 text-center transition {{ request()->routeIs('order.track') ? 'text-emerald-600 font-bold' : 'text-gray-500 hover:text-emerald-600' }}">
            <span class="material-symbols-outlined text-[20px] leading-none">local_shipping</span>
            <span class="text-[9px] font-semibold mt-1 whitespace-nowrap leading-none">{{ __('nav_track') }}</span>
        </a>

        <!-- WhatsApp -->
        @if(!empty($whatsapp))
            <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Bonjour, j\'ai une question sur vos offres.') }}"
               target="_blank"
               class="flex-1 flex flex-col items-center justify-center py-1 text-center transition text-gray-500 hover:text-emerald-600">
                <span class="material-symbols-outlined text-[20px] leading-none">chat</span>
                <span class="text-[9px] font-semibold mt-1 whitespace-nowrap leading-none">{{ __('nav_whatsapp') }}</span>
            </a>
        @endif
    </nav>
    @endif

    <!-- Footer with Tunisian Trust Seals & CMS Binding -->
    <footer class="bg-white border-t border-gray-200 py-6 sm:py-10 text-center text-xs text-gray-500 mt-8 sm:mt-14 pb-20 md:pb-10">
        <div class="max-w-6xl mx-auto px-4 space-y-4">
            <!-- Trust Pillars -->
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-6 text-gray-700 font-bold text-xs sm:text-sm">
                <span class="inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-emerald-600 text-[16px]">verified_user</span>
                    <span>{{ __('safe_payment') }}</span>
                </span>
                <span class="text-gray-300">•</span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-emerald-600 text-[16px]">bolt</span>
                    <span>{{ __('express_activation') }}</span>
                </span>
                <span class="text-gray-300">•</span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-emerald-600 text-[16px]">local_shipping</span>
                    <span>{{ __('delivery_24h') }}</span>
                </span>
                <span class="text-gray-300">•</span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-emerald-600 text-[16px]">shield</span>
                    <span>{{ __('guaranteed_100') }}</span>
                </span>
            </div>

            <!-- Accepted Payment Badges in Tunisia -->
            <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 font-bold text-[10px] border border-gray-200">
                    <span class="material-symbols-outlined text-[14px] text-gray-500">payments</span>
                    <span>D17 Poste Tunisienne</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 font-bold text-[10px] border border-gray-200">
                    <span class="material-symbols-outlined text-[14px] text-gray-500">credit_card</span>
                    <span>Sobflous</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 font-bold text-[10px] border border-gray-200">
                    <span class="material-symbols-outlined text-[14px] text-gray-500">local_shipping</span>
                    <span>Paiement à la Livraison (COD)</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 font-bold text-[10px] border border-gray-200">
                    <span class="material-symbols-outlined text-[14px] text-gray-500">account_balance</span>
                    <span>Virement Bancaire (RIB)</span>
                </span>
            </div>

            <!-- Copyright & App Version -->
            <div class="pt-2 border-t border-gray-100 flex items-center justify-center gap-2 text-[11px] sm:text-xs flex-wrap text-gray-400">
                <p>© {{ date('Y') }} {{ $storeName ?? 'Spons Store' }} - {{ __('all_rights_reserved') }}</p>
                <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 font-mono text-[10px] font-black border border-emerald-200">v{{ config('app.version', '1.3.0') }}</span>
            </div>
        </div>
    </footer>

    @if(!empty($pwaEnabled))
    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js').then(function(registration) {
                    console.log('PWA ServiceWorker registered with scope: ', registration.scope);
                }).catch(function(error) {
                    console.warn('PWA ServiceWorker registration failed: ', error);
                });
            });
        }
    </script>
    @endif

</body>
</html>

