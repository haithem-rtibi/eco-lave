@extends('layouts.store')

@section('title', $seoTitle)
@section('meta_description', $seoDesc)
@section('meta_keywords', $seoKeywords)
@section('og_title', $seoTitle)
@section('og_description', $seoDesc)
@section('og_image', $category->image ? $category->image_url : 'https://images.unsplash.com/photo-1574375927938-d5a98e8ffe85?w=1200&auto=format&fit=crop&q=80')

@section('schema_org')
<script type="application/ld+json">
{
  "{{ '@context' }}": "https://schema.org",
  "{{ '@type' }}": "CollectionPage",
  "name": "{{ addslashes($category->name) }}",
  "description": "{{ addslashes($seoDesc) }}",
  "url": "{{ route('category.show', $category->slug) }}",
  "breadcrumb": {
    "{{ '@type' }}": "BreadcrumbList",
    "itemListElement": [
      {
        "{{ '@type' }}": "ListItem",
        "position": 1,
        "name": "{{ __('home') }}",
        "item": "{{ url('/') }}"
      },
      {
        "{{ '@type' }}": "ListItem",
        "position": 2,
        "name": "{{ __('categories') }}",
        "item": "{{ route('categories.index') }}"
      }
      @if($category->parent)
      ,{
        "{{ '@type' }}": "ListItem",
        "position": 3,
        "name": "{{ addslashes($category->parent->name) }}",
        "item": "{{ route('category.show', $category->parent->slug) }}"
      },
      {
        "{{ '@type' }}": "ListItem",
        "position": 4,
        "name": "{{ addslashes($category->name) }}",
        "item": "{{ route('category.show', $category->slug) }}"
      }
      @else
      ,{
        "{{ '@type' }}": "ListItem",
        "position": 3,
        "name": "{{ addslashes($category->name) }}",
        "item": "{{ route('category.show', $category->slug) }}"
      }
      @endif
    ]
  }
}
</script>
@endsection

@section('content')
<div class="max-w-6xl mx-auto px-3 sm:px-6 py-3 sm:py-6 space-y-6 sm:space-y-8 w-full max-w-full overflow-hidden">

    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center gap-2 text-xs font-semibold text-gray-500 overflow-x-auto py-1 scrollbar-none">
        <a href="{{ route('store.index') }}" class="hover:text-emerald-600 transition flex items-center gap-1 shrink-0">
            <span class="material-symbols-outlined text-[16px]">home</span>
            <span>{{ __('home') }}</span>
        </a>
        <span class="text-gray-300">/</span>
        <a href="{{ route('categories.index') }}" class="hover:text-emerald-600 transition shrink-0">
            {{ __('categories') }}
        </a>
        @if($category->parent)
            <span class="text-gray-300">/</span>
            <a href="{{ route('category.show', $category->parent->slug) }}" class="hover:text-emerald-600 transition shrink-0">
                {{ $category->parent->name }}
            </a>
        @endif
        <span class="text-gray-300">/</span>
        <span class="text-gray-900 font-bold shrink-0 truncate max-w-[150px] sm:max-w-none">{{ $category->name }}</span>
    </nav>

    <!-- Category Hero Header Banner -->
    <section class="w-full">
        <div class="relative w-full bg-slate-950 rounded-2xl sm:rounded-3xl overflow-hidden shadow-xl border border-emerald-900/30 flex flex-col justify-end p-5 sm:p-10 min-h-[180px] sm:min-h-[240px]">
            @if($category->image)
                <div class="absolute inset-0">
                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover opacity-20">
                </div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-tr from-slate-950 via-slate-900/90 to-emerald-950/80"></div>
            <div class="absolute -right-16 -bottom-16 w-80 h-80 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col gap-3 max-w-2xl">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 bg-emerald-500/20 text-emerald-300 font-bold text-[11px] sm:text-xs px-3 py-1 rounded-full w-fit border border-emerald-400/30 uppercase tracking-wider backdrop-blur-md">
                        <span class="material-symbols-outlined text-[14px]">category</span>
                        <span>{{ $category->parent ? $category->parent->name : __('official_tn_offers') }}</span>
                    </span>

                    <span class="inline-flex items-center gap-1 text-[11px] text-slate-300 font-bold bg-white/10 px-2.5 py-0.5 rounded-full border border-white/10 backdrop-blur-md">
                        <span class="material-symbols-outlined text-[12px] text-emerald-400">inventory_2</span>
                        <span>{{ __('offers_count', ['count' => $products->count()]) }}</span>
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight leading-tight">
                    {{ $category->name }}
                </h1>

                @if(!empty($category->description))
                    <!-- Structured Glassmorphic Description Card -->
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-3 sm:p-4 text-slate-200 shadow-sm">
                        <div class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[18px] text-emerald-400 shrink-0 mt-0.5">info</span>
                            <p class="text-xs sm:text-sm leading-relaxed font-medium">
                                {{ $category->description }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Subcategories Filter Pills (if parent category or has subcategories) -->
    @if($subcategories->isNotEmpty())
        <section class="w-full">
            <div class="flex overflow-x-auto gap-2 py-1 scrollbar-none snap-x">
                <a href="{{ route('category.show', $parentCategory->slug) }}"
                   class="snap-start shrink-0 flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold transition shadow-xs {{ empty($activeSubcategory) ? 'bg-emerald-600 text-white' : 'bg-white border border-gray-200 text-gray-700 hover:border-emerald-500 hover:text-emerald-600' }}">
                    <span class="material-symbols-outlined text-[16px]">apps</span>
                    <span>{{ __('all') }}</span>
                </a>

                @foreach($subcategories as $sub)
                    <a href="{{ route('category.show', $parentCategory->slug) }}?sub={{ $sub->slug }}"
                       class="snap-start shrink-0 flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold transition shadow-xs {{ optional($activeSubcategory)->id === $sub->id ? 'bg-emerald-600 text-white' : 'bg-white border border-gray-200 text-gray-700 hover:border-emerald-500 hover:text-emerald-600' }}">
                        <span class="material-symbols-outlined text-[15px] {{ optional($activeSubcategory)->id === $sub->id ? 'text-white' : 'text-emerald-600' }}">label</span>
                        <span>{{ $sub->name }}</span>
                        @if($sub->products_count > 0)
                            <span class="text-[10px] opacity-75 font-mono">({{ $sub->products_count }})</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Responsive Product Grid: Exactly 2 Columns on Mobile, 3 on Tablet, 4 on Desktop -->
    <section class="w-full">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-4 lg:gap-5">
            @forelse($products as $product)
                <article class="bg-white border border-gray-200/90 rounded-2xl overflow-hidden flex flex-col justify-between relative group transition-all duration-300 hover:shadow-md hover:border-emerald-500/40 h-full">
                    
                    <!-- Aspect Square Image Container with Badges -->
                    <div class="relative w-full aspect-square bg-slate-50 p-2 sm:p-3 flex items-center justify-center overflow-hidden">
                        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->title }}"
                             loading="lazy"
                             class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition duration-300">

                        <!-- Badges -->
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
                                    {{ trim(preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', $product->badge)) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-2.5 sm:p-4 flex flex-col flex-1 justify-between gap-2">
                        <div>
                            <!-- Product Title -->
                            <h3 class="font-bold text-gray-900 text-xs sm:text-sm line-clamp-2 h-9 sm:h-10 leading-snug group-hover:text-emerald-600 transition">
                                <a href="{{ route('product.show', $product->slug) }}">
                                    {{ $product->title }}
                                </a>
                            </h3>

                            <!-- Social Proof & Subcategory Pill -->
                            <div class="flex items-center justify-between gap-1 mt-1">
                                <div class="flex items-center gap-1 text-[10px] sm:text-[11px] text-amber-500 font-bold">
                                    <span class="material-symbols-outlined text-[14px] text-amber-400">star</span>
                                    <span class="text-gray-900 font-bold">4.9</span>
                                    <span class="text-gray-400 font-medium">(100+)</span>
                                </div>

                                @if($product->subcategory)
                                    <span class="text-[9px] text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded font-semibold truncate max-w-[90px]">
                                        {{ $product->subcategory->name }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Price & CTA Button -->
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
                <div class="col-span-full text-center py-12 text-gray-500 text-xs sm:text-sm bg-white rounded-2xl border border-gray-200 p-8 space-y-3">
                    <span class="material-symbols-outlined text-[40px] text-gray-300">inventory_2</span>
                    <p class="font-bold text-gray-700">{{ __('no_products_category') }}</p>
                    <a href="{{ route('store.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 hover:underline">
                        <span>{{ __('all_offers') }}</span>
                        <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                    </a>
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection
