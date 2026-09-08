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

    @if(!empty($pixelId))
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
        fbq('init', '{{ $pixelId }}');
        fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id={{ $pixelId }}&ev=PageView&noscript=1"/></noscript>
    @endif

    <!-- Fonts: Inter for Stitch Design System + Tajawal for Arabic/Tunisian RTL -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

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
                        emerald: {
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Dynamic Theme Color Setup from StoreSettings (Default #10b981 Stitch Emerald) -->
    @php
        $brandColor = $primaryColor ?? '#10b981';
    @endphp
    <style>
        :root {
            --brand-primary: {{ $brandColor }};
        }
        html, body {
            overflow-x: hidden;
            max-width: 100vw;
        }
        body {
            font-family: '{{ in_array(app()->getLocale(), ["ar", "tn"]) ? "Tajawal" : "Inter" }}', sans-serif;
        }
        .bg-brand { background-color: var(--brand-primary) !important; }
        .text-brand { color: var(--brand-primary) !important; }
        .border-brand { border-color: var(--brand-primary) !important; }
        .hover\:bg-brand-dark:hover { filter: brightness(0.9); }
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
<body class="bg-gray-50/70 text-gray-800 antialiased flex flex-col min-h-screen overflow-x-hidden w-full max-w-full">

    @if(!empty($announcement))
        <!-- Top Announcement Bar -->
        <div class="bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 text-white text-[11px] sm:text-xs font-bold py-2 px-3 sm:px-4 text-center tracking-wide shadow-sm flex items-center justify-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full bg-emerald-300 animate-ping"></span>
            <span>{{ $announcement }}</span>
        </div>
    @endif

    <!-- Header Navigation -->
    <header class="bg-white/95 backdrop-blur-md border-b border-gray-200/80 sticky top-0 z-40 shadow-xs">
        <div class="max-w-6xl mx-auto px-3 sm:px-6 h-14 sm:h-16 flex items-center justify-between gap-2">
            
            <!-- Store Brand & Logo (Linked to StoreSettings CMS) -->
            <a href="{{ route('store.index') }}" class="flex items-center gap-2 group min-w-0 shrink">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-400 text-white font-black flex items-center justify-center text-sm sm:text-base shadow-sm group-hover:scale-105 transition shrink-0">
                    ⚡
                </div>
                <div class="min-w-0">
                    <span class="font-black text-sm sm:text-base md:text-lg tracking-tight text-gray-900 block leading-tight truncate group-hover:text-emerald-600 transition">
                        {{ explode(' - ', $storeName ?? 'Spons Store')[0] }}
                    </span>
                    <span class="text-[9px] sm:text-[10px] text-emerald-600 font-extrabold uppercase tracking-wider block truncate">
                        Tunisie 🇹🇳
                    </span>
                </div>
            </a>

            <!-- Right Nav: Language Switcher & Actions -->
            <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">

                <!-- Language Switcher Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.outside="open = false"
                            class="flex items-center gap-1 text-[11px] sm:text-xs font-bold bg-gray-100 hover:bg-gray-200 text-gray-700 px-2 sm:px-3 py-1.5 sm:py-2 rounded-xl transition">
                        @if(app()->getLocale() === 'ar')
                            <span>🇸🇦 <span class="hidden sm:inline">عربي</span></span>
                        @elseif(app()->getLocale() === 'tn')
                            <span>🇹🇳 <span class="hidden sm:inline">تونسي</span></span>
                        @elseif(app()->getLocale() === 'en')
                            <span>🇬🇧 <span class="hidden sm:inline">EN</span></span>
                        @else
                            <span>🇫🇷 <span class="hidden sm:inline">FR</span></span>
                        @endif
                        <span class="text-[9px] text-gray-400">▼</span>
                    </button>

                    <div x-show="open" x-cloak
                         class="absolute {{ in_array(app()->getLocale(), ['ar', 'tn']) ? 'left-0' : 'right-0' }} mt-1.5 w-40 bg-white rounded-2xl shadow-xl border border-gray-100 py-1.5 z-50 text-xs font-semibold overflow-hidden">
                        <a href="{{ route('lang.switch', 'fr') }}"
                           class="flex items-center gap-2 px-3 py-2 hover:bg-emerald-50 transition {{ app()->getLocale() === 'fr' ? 'text-emerald-600 font-bold bg-emerald-50/60' : 'text-gray-700' }}">
                            <span>🇫🇷</span> <span>Français</span>
                        </a>
                        <a href="{{ route('lang.switch', 'tn') }}"
                           class="flex items-center gap-2 px-3 py-2 hover:bg-emerald-50 transition {{ app()->getLocale() === 'tn' ? 'text-emerald-600 font-bold bg-emerald-50/60' : 'text-gray-700' }}">
                            <span>🇹🇳</span> <span>تونسي (دارجة)</span>
                        </a>
                        <a href="{{ route('lang.switch', 'ar') }}"
                           class="flex items-center gap-2 px-3 py-2 hover:bg-emerald-50 transition {{ app()->getLocale() === 'ar' ? 'text-emerald-600 font-bold bg-emerald-50/60' : 'text-gray-700' }}">
                            <span>🇸🇦</span> <span>العربية</span>
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}"
                           class="flex items-center gap-2 px-3 py-2 hover:bg-emerald-50 transition {{ app()->getLocale() === 'en' ? 'text-emerald-600 font-bold bg-emerald-50/60' : 'text-gray-700' }}">
                            <span>🇬🇧</span> <span>English</span>
                        </a>
                    </div>
                </div>

                <!-- Track Order Button -->
                <a href="{{ route('order.track') }}"
                   title="{{ __('track_order') }}"
                   class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-bold text-gray-700 hover:text-emerald-600 bg-gray-100 hover:bg-gray-200 px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl transition">
                    <span>📦</span>
                    <span class="hidden md:inline">{{ __('track_order') }}</span>
                </a>

                <!-- WhatsApp Top Header Button -->
                @if(!empty($whatsapp))
                    <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Bonjour, j\'ai une question sur vos offres.') }}"
                       target="_blank"
                       title="WhatsApp"
                       class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl shadow-xs transition">
                        <span>💬</span>
                        <span class="hidden md:inline">WhatsApp</span>
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow w-full max-w-full pb-16 sm:pb-8">
        @if(session('success'))
            <div class="max-w-4xl mx-auto px-3 sm:px-4 mt-4">
                <div class="p-3 sm:p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold flex items-center gap-2.5 shadow-xs">
                    <span class="text-lg shrink-0">✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-4xl mx-auto px-3 sm:px-4 mt-4">
                <div class="p-3 sm:p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm font-bold flex items-center gap-2.5 shadow-xs">
                    <span class="text-lg shrink-0">⚠️</span>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Floating WhatsApp Widget for Instant Conversion -->
    @if(!empty($whatsapp))
        <div class="fixed bottom-20 sm:bottom-6 {{ in_array(app()->getLocale(), ['ar', 'tn']) ? 'left-3 sm:left-6' : 'right-3 sm:right-6' }} z-50">
            <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Bonjour, je souhaite commander ou poser une question.') }}"
               target="_blank"
               class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold p-3 sm:px-4 sm:py-3 rounded-full shadow-xl hover:scale-105 transition transform duration-200">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 fill-current" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                </svg>
                <span class="text-xs sm:text-sm hidden sm:inline">{{ __('need_help') }}</span>
            </a>
        </div>
    @endif

    <!-- Footer with Tunisian Trust Seals & CMS Binding -->
    <footer class="bg-white border-t border-gray-200 py-6 sm:py-10 text-center text-xs text-gray-500 mt-8 sm:mt-14">
        <div class="max-w-6xl mx-auto px-4 space-y-4">
            <!-- Trust Pillars -->
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-6 text-gray-700 font-bold text-xs sm:text-sm">
                <span class="inline-flex items-center gap-1.5">🇹🇳 {{ __('safe_payment') }}</span>
                <span class="text-gray-300">•</span>
                <span class="inline-flex items-center gap-1.5">⚡ {{ __('express_activation') }}</span>
                <span class="text-gray-300">•</span>
                <span class="inline-flex items-center gap-1.5">🚚 {{ __('delivery_24h') }}</span>
                <span class="text-gray-300">•</span>
                <span class="inline-flex items-center gap-1.5">🛡️ {{ __('guaranteed_100') }}</span>
            </div>

            <!-- Accepted Payment Badges in Tunisia -->
            <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 font-bold text-[10px] border border-gray-200">📬 D17 Poste Tunisienne</span>
                <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 font-bold text-[10px] border border-gray-200">💳 Sobflous</span>
                <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 font-bold text-[10px] border border-gray-200">🚚 Paiement à la Livraison (COD)</span>
                <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 font-bold text-[10px] border border-gray-200">🏦 Virement Bancaire (RIB)</span>
            </div>

            <!-- Copyright & App Version -->
            <div class="pt-2 border-t border-gray-100 flex items-center justify-center gap-2 text-[11px] sm:text-xs flex-wrap text-gray-400">
                <p>© {{ date('Y') }} {{ $storeName ?? 'Spons Store' }} - {{ __('all_rights_reserved') }}</p>
                <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 font-mono text-[10px] font-black border border-emerald-200">v{{ config('app.version', '1.3.0') }}</span>
            </div>
        </div>
    </footer>

</body>
</html>

