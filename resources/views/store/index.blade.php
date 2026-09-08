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
<div class="max-w-6xl mx-auto px-3 sm:px-6 py-3 sm:py-6 space-y-6 sm:space-y-8 w-full max-w-full overflow-hidden"
     x-data="{
         selectedFilter: '{{ request('type', 'all') }}',
         searchQuery: '{{ request('q', '') }}',
         matches(type, title) {
             const matchesType = (this.selectedFilter === 'all') || (this.selectedFilter === type);
             const matchesSearch = !this.searchQuery || title.toLowerCase().includes(this.searchQuery.toLowerCase());
             return matchesType && matchesSearch;
         }
     }">

    <!-- Hero Banner (Stitch Screen 1 & 2) -->
    <section class="w-full">
        <div class="relative w-full bg-slate-950 rounded-2xl sm:rounded-3xl overflow-hidden shadow-xl border border-emerald-900/30 flex flex-col justify-end p-5 sm:p-10 min-h-[220px] sm:min-h-[280px]">
            <!-- Subtle glowing background gradient -->
            <div class="absolute inset-0 bg-gradient-to-tr from-slate-950 via-slate-900 to-emerald-950 opacity-95"></div>
            <div class="absolute -right-16 -bottom-16 w-80 h-80 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Content -->
            <div class="relative z-10 flex flex-col gap-2.5 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 bg-emerald-500/20 text-emerald-300 font-bold text-[11px] sm:text-xs px-3 py-1 rounded-full w-fit border border-emerald-400/30 uppercase tracking-wider backdrop-blur-md">
                    <span class="material-symbols-outlined text-[14px]">bolt</span>
                    {{ __('official_tn_offers') }}
                </span>

                <h1 class="text-lg sm:text-2xl lg:text-3xl xl:text-4xl font-black text-white tracking-tight leading-snug">
                    {{ __('hero_title') }}
                </h1>

                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-medium">
                    {{ $storeTagline ?? 'Livraison rapide partout en Tunisie & Abonnements 100% Garantis.' }}
                </p>

                <!-- Search Input in Hero -->
                <div class="pt-2 max-w-md w-full">
                    <div class="relative w-full">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-[18px]">search</span>
                        <input type="text" x-model="searchQuery"
                               placeholder="{{ __('search_placeholder') }}"
                               class="w-full pl-10 pr-4 py-2.5 bg-white/10 hover:bg-white/15 focus:bg-white text-white focus:text-slate-900 placeholder:text-slate-400 border border-white/20 focus:border-emerald-500 rounded-xl text-xs sm:text-sm outline-none transition backdrop-blur-md shadow-xs">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Chips (Horizontal Scroll matching Stitch) -->
    <section class="w-full" id="catalog">
        <div class="flex overflow-x-auto gap-2.5 py-1 hide-scrollbar snap-x scrollbar-none">
            <button type="button" @click="selectedFilter = 'all'"
                    :class="selectedFilter === 'all' && !'{{ request('category') }}' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-700 hover:border-emerald-500 hover:text-emerald-600'"
                    class="snap-start shrink-0 flex items-center gap-1.5 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full text-xs font-bold transition shadow-xs">
                <span>🔥</span> <span>{{ __('all') }}</span>
            </button>

            <button type="button" @click="selectedFilter = 'digital_subscription'"
                    :class="selectedFilter === 'digital_subscription' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-700 hover:border-emerald-500 hover:text-emerald-600'"
                    class="snap-start shrink-0 flex items-center gap-1.5 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full text-xs font-bold transition shadow-xs">
                <span>⚡</span> <span>{{ __('digital_subscriptions') }}</span>
            </button>

            <button type="button" @click="selectedFilter = 'physical'"
                    :class="selectedFilter === 'physical' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-700 hover:border-emerald-500 hover:text-emerald-600'"
                    class="snap-start shrink-0 flex items-center gap-1.5 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full text-xs font-bold transition shadow-xs">
                <span>📦</span> <span>{{ __('physical_products') }}</span>
            </button>

            @foreach($categories as $cat)
                <a href="{{ route('category.show', $cat->slug) }}"
                   class="snap-start shrink-0 flex items-center gap-1.5 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full text-xs font-bold transition shadow-xs {{ optional($selectedCategory)->id === $cat->id ? 'bg-emerald-600 text-white' : 'bg-white border border-gray-200 text-gray-700 hover:border-emerald-500 hover:text-emerald-600' }}">
                    <span>{{ $cat->icon ?: '🏷️' }}</span> <span>{{ $cat->name }}</span>
                    @if($cat->products_count > 0)
                        <span class="text-[10px] opacity-75 font-mono">({{ $cat->products_count }})</span>
                    @endif
                </a>
            @endforeach

            <a href="{{ route('categories.index') }}"
               class="snap-start shrink-0 flex items-center gap-1.5 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full text-xs font-bold bg-slate-900 text-white hover:bg-emerald-600 transition shadow-xs">
                <span class="material-symbols-outlined text-[15px]">grid_view</span>
                <span>{{ __('view_all_categories') }}</span>
            </a>
        </div>
    </section>

    <!-- Responsive Product Grid: Exactly 2 Columns on Mobile, 3 on Tablet, 4 on Desktop -->
    <section class="w-full">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-4 lg:gap-5">
            @forelse($products as $product)
                <article x-show="matches('{{ $product->type }}', '{{ addslashes($product->title) }}')"
                         class="bg-white border border-gray-200/90 rounded-2xl overflow-hidden flex flex-col justify-between relative group transition-all duration-300 hover:shadow-md hover:border-emerald-500/40 h-full">
                    
                    <!-- Aspect Square Image Container with Stitch Badges -->
                    <div class="relative w-full aspect-square bg-slate-50 p-2 sm:p-3 flex items-center justify-center overflow-hidden">
                        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->title }}"
                             loading="lazy"
                             class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition duration-300">

                        <!-- Stitch Style Badges -->
                        <div class="absolute top-2 inset-x-2 flex items-center justify-between gap-1 pointer-events-none">
                            @if($product->isDigital())
                                <span class="bg-white/95 backdrop-blur-sm text-emerald-700 text-[9px] sm:text-[10px] font-bold px-2 py-0.5 sm:py-1 rounded-md flex items-center gap-1 shadow-xs border border-gray-200/60">
                                    <span class="material-symbols-outlined text-[13px] text-emerald-600">bolt</span>
                                    <span>{{ __('digital_badge') }}</span>
                                </span>
                            @else
                                <span class="bg-white/95 backdrop-blur-sm text-blue-700 text-[9px] sm:text-[10px] font-bold px-2 py-0.5 sm:py-1 rounded-md flex items-center gap-1 shadow-xs border border-gray-200/60">
                                    <span class="material-symbols-outlined text-[13px] text-blue-600">local_shipping</span>
                                    <span>{{ __('physical_badge') }}</span>
                                </span>
                            @endif

                            @if($product->badge)
                                <span class="bg-red-600 text-white text-[8px] sm:text-[9px] font-black px-1.5 sm:px-2 py-0.5 rounded-full uppercase tracking-wider shadow-xs truncate max-w-[50%]">
                                    {{ $product->badge }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-2.5 sm:p-4 flex flex-col flex-1 justify-between gap-2">
                        <div>
                            <!-- Product Title (Equalized height) -->
                            <h3 class="font-bold text-gray-900 text-xs sm:text-sm line-clamp-2 h-9 sm:h-10 leading-snug group-hover:text-emerald-600 transition">
                                <a href="{{ route('product.show', $product->slug) }}">
                                    {{ $product->title }}
                                </a>
                            </h3>

                            <!-- Star Rating Social Proof & Category Badge -->
                            <div class="flex items-center justify-between gap-1 mt-1">
                                <div class="flex items-center gap-1 text-[10px] sm:text-[11px] text-amber-500 font-bold">
                                    <span class="material-symbols-outlined text-[14px] text-amber-400">star</span>
                                    <span class="text-gray-900 font-bold">4.9</span>
                                    <span class="text-gray-400 font-medium">(120+)</span>
                                </div>

                                @if($product->category)
                                    <a href="{{ route('category.show', $product->category->slug) }}"
                                       class="text-[9px] text-gray-500 hover:text-emerald-600 bg-gray-100 hover:bg-emerald-50 px-1.5 py-0.5 rounded font-semibold transition truncate max-w-[85px]">
                                        {{ $product->category->icon ?: '🏷️' }} {{ $product->category->name }}
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Price & CTA Button (Exact Stitch Match) -->
                        <div class="pt-2 border-t border-gray-100">
                            <div class="flex items-baseline gap-1.5 h-6 mb-2">
                                <span class="text-sm sm:text-lg font-black text-emerald-600 whitespace-nowrap">
                                    {{ number_format($product->price, 2) }} <span class="text-[10px] sm:text-xs">DT</span>
                                </span>
                                @if($product->compare_price)
                                    <span class="text-[10px] sm:text-xs text-gray-400 line-through">
                                        {{ number_format($product->compare_price, 2) }} DT
                                    </span>
                                @endif
                            </div>

                            <a href="{{ route('product.show', $product->slug) }}"
                               class="w-full bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl py-2 px-2 font-bold text-xs flex justify-center items-center gap-1 transition active:scale-95 shadow-xs group-hover:shadow-md whitespace-nowrap">
                                <span>{{ __('buy_button') }}</span>
                                <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500 text-xs sm:text-sm bg-white rounded-2xl border border-gray-200 p-8">
                    {{ __('no_products') }}
                </div>
            @endforelse
        </div>
    </section>

    <!-- Trust Signals Section (Exact Match to Stitch Section 5) -->
    <section class="w-full pt-2">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4 bg-white border border-gray-200/80 rounded-2xl p-4 sm:p-6 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="shrink-0 w-11 h-11 bg-emerald-600/10 rounded-full flex items-center justify-center text-emerald-600">
                    <span class="material-symbols-outlined text-[22px]">payments</span>
                </div>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold text-gray-900">{{ __('safe_payment') }}</h4>
                    <p class="text-[11px] text-gray-500">{{ __('badge_payment_sub') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 border-t md:border-t-0 md:border-l border-gray-100 pt-3 md:pt-0 md:pl-4">
                <div class="shrink-0 w-11 h-11 bg-emerald-600/10 rounded-full flex items-center justify-center text-emerald-600">
                    <span class="material-symbols-outlined text-[22px]">local_shipping</span>
                </div>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold text-gray-900">{{ __('delivery_24h') }}</h4>
                    <p class="text-[11px] text-gray-500">{{ __('badge_delivery_sub') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 border-t md:border-t-0 md:border-l border-gray-100 pt-3 md:pt-0 md:pl-4">
                <div class="shrink-0 w-11 h-11 bg-emerald-600/10 rounded-full flex items-center justify-center text-emerald-600">
                    <span class="material-symbols-outlined text-[22px]">support_agent</span>
                </div>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold text-gray-900">Support WhatsApp 24/7</h4>
                    <p class="text-[11px] text-gray-500">{{ __('badge_guarantee_sub') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Accordion Section -->
    @if(isset($faqs) && count($faqs) > 0)
        <section class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-8 space-y-4 shadow-xs">
            <div class="text-center max-w-xl mx-auto space-y-1">
                <h3 class="text-base sm:text-xl font-black text-gray-900">{{ __('faqs_title') }}</h3>
                <p class="text-xs text-gray-500">Tout ce que vous devez savoir sur le paiement D17, la livraison et nos abonnements.</p>
            </div>

            <div class="divide-y divide-gray-100 max-w-3xl mx-auto">
                @foreach($faqs as $faq)
                    <div class="py-3 sm:py-4" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="flex items-center justify-between w-full text-left font-bold text-xs sm:text-sm text-gray-800 hover:text-emerald-600 transition gap-2">
                            <span>{{ $faq->question }}</span>
                            <span class="material-symbols-outlined text-gray-400 text-[18px]" x-text="open ? 'expand_less' : 'expand_more'">expand_more</span>
                        </button>
                        <div x-show="open" x-cloak class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed pl-3 border-l-2 border-emerald-500">
                            {{ $faq->answer }}
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection

