@extends('layouts.store')

@section('title', ($storeName ?? 'Spons Store') . ' - ' . ($storeTagline ?? 'Boutique Officielle Tunisie'))
@section('meta_description', $storeTagline ?? 'Le N°1 des abonnements et produits high-tech en Tunisie')

@section('schema_org')
<script type="application/ld+json">
{
  "{{ '@context' }}": "https://schema.org",
  "{{ '@type' }}": "WebSite",
  "name": "{{ addslashes($storeName ?? 'Spons Store') }}",
  "url": "{{ url('/') }}",
  "potentialAction": {
    "{{ '@type' }}": "SearchAction",
    "target": "{{ url('/') }}?type={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
@endsection

@section('content')
<div class="max-w-6xl mx-auto px-3 sm:px-6 py-3 sm:py-8 space-y-6 sm:space-y-10 w-full max-w-full overflow-hidden">

    <!-- Hero Section (Stitch Split Dark/Emerald Gradient) -->
    <div class="relative bg-gradient-to-br from-gray-950 via-slate-900 to-emerald-950 rounded-2xl sm:rounded-3xl p-5 sm:p-10 lg:p-12 text-white shadow-xl overflow-hidden border border-emerald-900/30">
        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            
            <!-- Left Column: Copy & Actions -->
            <div class="lg:col-span-7 space-y-3 sm:space-y-4">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 bg-emerald-500/20 text-emerald-300 text-[10px] sm:text-xs font-black px-3 py-1 rounded-full border border-emerald-400/30 uppercase tracking-wider backdrop-blur-md">
                        <span>🔥</span> {{ __('official_tn_offers') }}
                    </span>
                    <span class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-bold text-emerald-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                        100% Officiel
                    </span>
                </div>

                <h1 class="text-xl sm:text-3xl lg:text-4xl xl:text-5xl font-black tracking-tight leading-snug sm:leading-tight">
                    {{ __('hero_title') }}
                </h1>

                <p class="text-xs sm:text-sm md:text-base text-gray-300 leading-relaxed font-medium max-w-xl">
                    {{ $storeTagline ?? 'Commandez facilement par D17 ou à la livraison avec activation express et garantie totale.' }}
                </p>

                <!-- Dual Action CTAs -->
                <div class="flex flex-col xs:flex-row items-stretch xs:items-center gap-2.5 sm:gap-3 pt-2">
                    <a href="#catalog"
                       class="px-5 sm:px-7 py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs sm:text-sm rounded-xl shadow-lg transition text-center flex items-center justify-center gap-2">
                        <span>{{ __('discover_offers') }}</span>
                    </a>
                    <a href="{{ route('order.track') }}"
                       class="px-4 sm:px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm rounded-xl border border-white/20 transition backdrop-blur-md text-center flex items-center justify-center gap-2">
                        <span>{{ __('track_order_btn') }}</span>
                    </a>
                </div>
            </div>

            <!-- Right Column: Visual Floating Mini Showcase (Visible on Desktop & Tablet) -->
            <div class="hidden lg:col-span-5 lg:flex items-center justify-end gap-3 pointer-events-none">
                <div class="space-y-3 w-64 transform rotate-1 hover:rotate-0 transition duration-300">
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-3.5 shadow-2xl flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-red-600/30 border border-red-500/30 flex items-center justify-center text-xl shrink-0">
                            🍿
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] uppercase font-bold text-emerald-300 block">Digital Instantané</span>
                            <span class="text-xs font-black text-white block truncate">Netflix 4K Ultra HD</span>
                            <span class="text-xs font-black text-emerald-400">Dès 15 DT</span>
                        </div>
                    </div>

                    <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-3.5 shadow-2xl flex items-center gap-3 ml-6">
                        <div class="w-11 h-11 rounded-xl bg-blue-600/30 border border-blue-500/30 flex items-center justify-center text-xl shrink-0">
                            ⌚
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] uppercase font-bold text-blue-300 block">Paiement Livraison</span>
                            <span class="text-xs font-black text-white block truncate">Smartwatch & High-Tech</span>
                            <span class="text-xs font-black text-emerald-400">24/48h Partout en TN</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Decorative background glow -->
        <div class="absolute -right-16 -bottom-16 w-80 h-80 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-16 -top-16 w-60 h-60 bg-teal-500/10 rounded-full blur-2xl pointer-events-none"></div>
    </div>

    <!-- Trust Badges 4-Column Bar -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5 sm:gap-4">
        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-gray-200/80 shadow-xs flex items-center gap-2.5 sm:gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg sm:text-xl shrink-0">
                ⚡
            </div>
            <div class="min-w-0">
                <h4 class="text-[11px] sm:text-xs font-black text-gray-900 truncate">{{ __('badge_activation') }}</h4>
                <p class="text-[9px] sm:text-[10px] text-gray-500 truncate">{{ __('badge_activation_sub') }}</p>
            </div>
        </div>

        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-gray-200/80 shadow-xs flex items-center gap-2.5 sm:gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg sm:text-xl shrink-0">
                📬
            </div>
            <div class="min-w-0">
                <h4 class="text-[11px] sm:text-xs font-black text-gray-900 truncate">{{ __('badge_payment') }}</h4>
                <p class="text-[9px] sm:text-[10px] text-gray-500 truncate">{{ __('badge_payment_sub') }}</p>
            </div>
        </div>

        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-gray-200/80 shadow-xs flex items-center gap-2.5 sm:gap-3">
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg sm:text-xl shrink-0">
                🚚
            </div>
            <div class="min-w-0">
                <h4 class="text-[11px] sm:text-xs font-black text-gray-900 truncate">{{ __('badge_delivery') }}</h4>
                <p class="text-[9px] sm:text-[10px] text-gray-500 truncate">{{ __('badge_delivery_sub') }}</p>
            </div>
        </div>

        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-gray-200/80 shadow-xs flex items-center gap-2.5 sm:gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg sm:text-xl shrink-0">
                🛡️
            </div>
            <div class="min-w-0">
                <h4 class="text-[11px] sm:text-xs font-black text-gray-900 truncate">{{ __('badge_guarantee') }}</h4>
                <p class="text-[9px] sm:text-[10px] text-gray-500 truncate">{{ __('badge_guarantee_sub') }}</p>
            </div>
        </div>
    </div>

    <!-- Catalog Section with Category Filters -->
    <div id="catalog" class="space-y-4 sm:space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-200 pb-3">
            <div>
                <h2 class="text-lg sm:text-2xl font-black text-gray-900 tracking-tight">{{ __('catalog_title') }}</h2>
                <p class="text-[11px] sm:text-xs text-gray-500">{{ __('catalog_sub') }}</p>
            </div>

            <!-- Category Filter Pills (Touch-friendly & horizontal scrollable on mobile) -->
            <div class="flex items-center gap-1.5 sm:gap-2 text-xs font-bold overflow-x-auto pb-1 sm:pb-0 scrollbar-none w-full sm:w-auto">
                <a href="{{ route('store.index') }}#catalog"
                   class="px-3.5 py-2 rounded-xl transition shrink-0 whitespace-nowrap text-xs font-bold {{ !request('type') ? 'bg-emerald-600 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    {{ __('all') }} ({{ $products->count() }})
                </a>
                <a href="{{ route('store.index', ['type' => 'digital_subscription']) }}#catalog"
                   class="px-3.5 py-2 rounded-xl transition shrink-0 whitespace-nowrap text-xs font-bold {{ request('type') === 'digital_subscription' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    ⚡ {{ __('digital_subscriptions') }}
                </a>
                <a href="{{ route('store.index', ['type' => 'physical']) }}#catalog"
                   class="px-3.5 py-2 rounded-xl transition shrink-0 whitespace-nowrap text-xs font-bold {{ request('type') === 'physical' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    📦 {{ __('physical_products') }}
                </a>
            </div>
        </div>

        <!-- Responsive Products Grid: 2 columns on Mobile (<768px), 3 on Tablet, 4 on Desktop -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-4 lg:gap-5">
            @forelse($products as $product)
                <div class="bg-white rounded-2xl border border-gray-200/90 shadow-xs hover:shadow-md hover:border-emerald-500/40 transition-all duration-200 flex flex-col overflow-hidden group">
                    
                    <!-- Thumbnail Container with Badges -->
                    <div class="relative aspect-square bg-gray-50/80 p-2 sm:p-3 flex items-center justify-center overflow-hidden">
                        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->title }}"
                             loading="lazy"
                             class="w-full h-full object-contain rounded-xl group-hover:scale-105 transition duration-300">

                        <!-- Top Badges Overlay -->
                        <div class="absolute top-2 inset-x-2 flex items-center justify-between gap-1 pointer-events-none">
                            @if($product->badge)
                                <span class="bg-red-600 text-white text-[8px] sm:text-[9px] font-black px-1.5 sm:px-2 py-0.5 rounded-full uppercase tracking-wider shadow-xs truncate max-w-[55%]">
                                    {{ $product->badge }}
                                </span>
                            @else
                                <span></span>
                            @endif

                            @if($product->isDigital())
                                <span class="bg-emerald-600 text-white text-[8px] sm:text-[9px] font-bold px-1.5 py-0.5 rounded-md shadow-xs shrink-0">
                                    {{ __('digital_badge') }}
                                </span>
                            @else
                                <span class="bg-blue-600 text-white text-[8px] sm:text-[9px] font-bold px-1.5 py-0.5 rounded-md shadow-xs shrink-0">
                                    {{ __('physical_badge') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-2.5 sm:p-4 flex-1 flex flex-col justify-between space-y-2 sm:space-y-3">
                        <div class="space-y-1">
                            <!-- Star Rating Social Proof -->
                            <div class="flex items-center gap-1 text-[10px] text-amber-500 font-bold">
                                <span>★ 4.9</span>
                                <span class="text-gray-400 font-medium hidden xs:inline">(90+)</span>
                            </div>

                            <!-- Product Title -->
                            <h3 class="font-black text-gray-900 text-xs sm:text-sm leading-snug line-clamp-2 min-h-[2rem] sm:min-h-[2.5rem] group-hover:text-emerald-600 transition">
                                <a href="{{ route('product.show', $product->slug) }}">
                                    {{ $product->title }}
                                </a>
                            </h3>
                        </div>

                        <!-- Price & CTA Button -->
                        <div class="pt-2 border-t border-gray-100 space-y-2">
                            <div class="flex items-baseline justify-between gap-1">
                                <div class="min-w-0">
                                    <span class="text-sm sm:text-base md:text-lg font-black text-emerald-600 truncate block">
                                        {{ number_format($product->price, 2) }} <span class="text-[10px] sm:text-xs font-bold">DT</span>
                                    </span>
                                    @if($product->compare_price)
                                        <span class="text-[9px] sm:text-[11px] text-gray-400 line-through block">
                                            {{ number_format($product->compare_price, 2) }} DT
                                        </span>
                                    @endif
                                </div>

                                <span class="text-[9px] sm:text-[10px] font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded shrink-0">
                                    Dispo
                                </span>
                            </div>

                            <a href="{{ route('product.show', $product->slug) }}"
                               class="w-full py-2 sm:py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-[11px] sm:text-xs rounded-xl text-center block transition shadow-xs group-hover:shadow-md">
                                {{ __('order_now_cta') }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500 text-xs sm:text-sm bg-white rounded-2xl border border-gray-200 p-8">
                    {{ __('no_products') }}
                </div>
            @endforelse
        </div>
    </div>

    <!-- FAQ Accordion Section (If available in CMS) -->
    @if(isset($faqs) && count($faqs) > 0)
        <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-8 space-y-4 shadow-xs">
            <div class="text-center max-w-xl mx-auto space-y-1">
                <span class="text-lg">❓</span>
                <h3 class="text-base sm:text-xl font-black text-gray-900">{{ __('faqs_title') }}</h3>
                <p class="text-xs text-gray-500">Tout ce que vous devez savoir sur le paiement D17, la livraison et nos garanties.</p>
            </div>

            <div class="divide-y divide-gray-100 max-w-3xl mx-auto">
                @foreach($faqs as $faq)
                    <div class="py-3 sm:py-4" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="flex items-center justify-between w-full text-left font-bold text-xs sm:text-sm text-gray-800 hover:text-emerald-600 transition gap-2">
                            <span>{{ $faq->question }}</span>
                            <span class="text-gray-400 text-xs" x-text="open ? '▲' : '▼'"></span>
                        </button>
                        <div x-show="open" x-cloak class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed pl-2 border-l-2 border-emerald-500">
                            {{ $faq->answer }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection

