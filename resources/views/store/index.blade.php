@extends('layouts.store')

@section('title', ($storeName ?? 'TN Store') . ' - Boutique Officielle Tunisie')
@section('meta_description', $storeTagline ?? 'Le N°1 des abonnements et produits high-tech en Tunisie')

@section('content')
<div class="max-w-6xl mx-auto px-3 sm:px-6 py-4 sm:py-10 space-y-6 sm:space-y-10 w-full max-w-full overflow-hidden">

    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-gray-900 via-gray-800 to-gray-950 rounded-2xl sm:rounded-3xl p-5 sm:p-12 text-white shadow-xl overflow-hidden border border-gray-800">
        <div class="relative z-10 max-w-2xl space-y-3 sm:space-y-4">
            <span class="inline-flex items-center gap-1.5 bg-brand/20 text-brand text-[10px] sm:text-xs font-bold px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full border border-brand/30 uppercase tracking-wider backdrop-blur-sm">
                <span>🔥</span> {{ __('official_tn_offers') }}
            </span>
            <h1 class="text-xl sm:text-3xl lg:text-5xl font-black tracking-tight leading-snug sm:leading-tight">
                {{ __('hero_title') }}
            </h1>
            <p class="text-xs sm:text-base text-gray-300 leading-relaxed font-medium">
                {{ $storeTagline ?? 'Commandez facilement par D17 ou à la livraison avec activation express et garantie totale.' }}
            </p>

            <div class="flex flex-col xs:flex-row items-stretch xs:items-center gap-2.5 sm:gap-3 pt-1 sm:pt-2">
                <a href="#catalog"
                   class="px-5 sm:px-6 py-2.5 sm:py-3 bg-brand hover:bg-brand-dark text-white font-extrabold text-xs sm:text-sm rounded-xl shadow-lg transition text-center">
                    {{ __('discover_offers') }}
                </a>
                <a href="{{ route('order.track') }}"
                   class="px-4 sm:px-5 py-2.5 sm:py-3 bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm rounded-xl border border-white/20 transition backdrop-blur-sm text-center">
                    {{ __('track_order_btn') }}
                </a>
            </div>
        </div>

        <!-- Decorative background glow -->
        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-brand/20 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    <!-- Trust Badges Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5 sm:gap-4">
        <div class="bg-white p-3 sm:p-5 rounded-xl sm:rounded-2xl border border-gray-200 shadow-xs flex items-center gap-2.5 sm:gap-3">
            <span class="text-xl sm:text-3xl shrink-0">⚡</span>
            <div class="min-w-0">
                <h4 class="text-[11px] sm:text-sm font-extrabold text-gray-900 truncate">{{ __('badge_activation') }}</h4>
                <p class="text-[9px] sm:text-[11px] text-gray-500 truncate">{{ __('badge_activation_sub') }}</p>
            </div>
        </div>

        <div class="bg-white p-3 sm:p-5 rounded-xl sm:rounded-2xl border border-gray-200 shadow-xs flex items-center gap-2.5 sm:gap-3">
            <span class="text-xl sm:text-3xl shrink-0">💳</span>
            <div class="min-w-0">
                <h4 class="text-[11px] sm:text-sm font-extrabold text-gray-900 truncate">{{ __('badge_payment') }}</h4>
                <p class="text-[9px] sm:text-[11px] text-gray-500 truncate">{{ __('badge_payment_sub') }}</p>
            </div>
        </div>

        <div class="bg-white p-3 sm:p-5 rounded-xl sm:rounded-2xl border border-gray-200 shadow-xs flex items-center gap-2.5 sm:gap-3">
            <span class="text-xl sm:text-3xl shrink-0">🚚</span>
            <div class="min-w-0">
                <h4 class="text-[11px] sm:text-sm font-extrabold text-gray-900 truncate">{{ __('badge_delivery') }}</h4>
                <p class="text-[9px] sm:text-[11px] text-gray-500 truncate">{{ __('badge_delivery_sub') }}</p>
            </div>
        </div>

        <div class="bg-white p-3 sm:p-5 rounded-xl sm:rounded-2xl border border-gray-200 shadow-xs flex items-center gap-2.5 sm:gap-3">
            <span class="text-xl sm:text-3xl shrink-0">🛡️</span>
            <div class="min-w-0">
                <h4 class="text-[11px] sm:text-sm font-extrabold text-gray-900 truncate">{{ __('badge_guarantee') }}</h4>
                <p class="text-[9px] sm:text-[11px] text-gray-500 truncate">{{ __('badge_guarantee_sub') }}</p>
            </div>
        </div>
    </div>

    <!-- Catalog Section with Category Filter -->
    <div id="catalog" class="space-y-4 sm:space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 border-b border-gray-200 pb-3 sm:pb-4">
            <div>
                <h2 class="text-lg sm:text-2xl font-black text-gray-900">{{ __('catalog_title') }}</h2>
                <p class="text-[11px] sm:text-xs text-gray-500">{{ __('catalog_sub') }}</p>
            </div>

            <!-- Filters (Touch-friendly & horizontal scrollable on mobile) -->
            <div class="flex items-center gap-1.5 sm:gap-2 text-xs font-bold overflow-x-auto pb-1 sm:pb-0 scrollbar-none w-full sm:w-auto">
                <a href="{{ route('store.index') }}"
                   class="px-3 sm:px-4 py-2 rounded-xl transition shrink-0 whitespace-nowrap text-xs {{ !request('type') ? 'bg-brand text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    {{ __('all') }} ({{ $products->count() }})
                </a>
                <a href="{{ route('store.index', ['type' => 'digital_subscription']) }}"
                   class="px-3 sm:px-4 py-2 rounded-xl transition shrink-0 whitespace-nowrap text-xs {{ request('type') === 'digital_subscription' ? 'bg-brand text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    ⚡ {{ __('digital_subscriptions') }}
                </a>
                <a href="{{ route('store.index', ['type' => 'physical']) }}"
                   class="px-3 sm:px-4 py-2 rounded-xl transition shrink-0 whitespace-nowrap text-xs {{ request('type') === 'physical' ? 'bg-brand text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    📦 {{ __('physical_products') }}
                </a>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            @forelse($products as $product)
                <div class="bg-white rounded-2xl border border-gray-200 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col overflow-hidden group">
                    <!-- Thumbnail Container -->
                    <div class="relative aspect-[4/3] bg-gray-100 p-3 sm:p-4 flex items-center justify-center overflow-hidden">
                        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->title }}"
                             class="w-full h-full object-contain rounded-xl group-hover:scale-105 transition duration-300">

                        <div class="absolute top-2.5 inset-x-2.5 flex items-center justify-between gap-1 pointer-events-none">
                            @if($product->badge)
                                <span class="bg-red-600 text-white text-[9px] sm:text-[10px] font-extrabold px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full uppercase tracking-wider shadow-sm truncate max-w-[50%]">
                                    {{ $product->badge }}
                                </span>
                            @else
                                <span></span>
                            @endif

                            @if($product->isDigital())
                                <span class="bg-brand text-white text-[9px] sm:text-[10px] font-bold px-1.5 sm:px-2 py-0.5 rounded-md shadow-xs shrink-0">
                                    {{ __('digital_badge') }}
                                </span>
                            @else
                                <span class="bg-blue-600 text-white text-[9px] sm:text-[10px] font-bold px-1.5 sm:px-2 py-0.5 rounded-md shadow-xs shrink-0">
                                    {{ __('physical_badge') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3 sm:space-y-4">
                        <div class="space-y-1.5 sm:space-y-2">
                            <h3 class="font-extrabold text-gray-900 text-sm sm:text-base leading-snug group-hover:text-brand transition">
                                <a href="{{ route('product.show', $product->slug) }}">
                                    {{ $product->title }}
                                </a>
                            </h3>

                            @if($product->short_description)
                                <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed">
                                    {{ $product->short_description }}
                                </p>
                            @endif
                        </div>

                        <!-- Price & CTA -->
                        <div class="pt-2.5 sm:pt-3 border-t border-gray-100 space-y-2.5 sm:space-y-3">
                            <div class="flex items-baseline justify-between">
                                <div>
                                    <span class="text-xl sm:text-2xl font-black text-brand">
                                        {{ number_format($product->price, 2) }} <span class="text-xs sm:text-sm font-bold">DT</span>
                                    </span>
                                    @if($product->compare_price)
                                        <span class="text-[11px] sm:text-xs text-gray-400 line-through ml-1.5">
                                            {{ number_format($product->compare_price, 2) }} DT
                                        </span>
                                    @endif
                                </div>

                                <span class="text-[10px] sm:text-[11px] font-semibold text-brand bg-brand/10 px-2 py-0.5 rounded">
                                    {{ __('in_stock') }}
                                </span>
                            </div>

                            <a href="{{ route('product.show', $product->slug) }}"
                               class="w-full py-2.5 sm:py-3 bg-brand hover:bg-brand-dark text-white font-extrabold text-xs sm:text-sm rounded-xl text-center block transition shadow-sm group-hover:shadow-md">
                                {{ __('order_now_cta') }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500 text-sm">
                    {{ __('no_products') }}
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
