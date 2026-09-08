@extends('layouts.store')

@section('title', $seoTitle ?? (__('all_categories') . ' - ' . ($storeName ?? 'Spons Store')))
@section('meta_description', $seoDesc ?? __('browse_categories_desc'))
@section('meta_keywords', $seoKeywords ?? 'categories tunisie, abonnements, streaming, gaming')

@section('schema_org')
<script type="application/ld+json">
{
  "{{ '@context' }}": "https://schema.org",
  "{{ '@type' }}": "CollectionPage",
  "name": "{{ addslashes($seoTitle ?? __('all_categories')) }}",
  "description": "{{ addslashes($seoDesc ?? __('browse_categories_desc')) }}",
  "url": "{{ route('categories.index') }}",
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
    ]
  }
}
</script>
@endsection

@section('content')
<div class="max-w-6xl mx-auto px-3 sm:px-6 py-3 sm:py-6 space-y-6 sm:space-y-8 w-full max-w-full overflow-hidden">

    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center gap-2 text-xs font-semibold text-gray-500 overflow-x-auto py-1">
        <a href="{{ route('store.index') }}" class="hover:text-emerald-600 transition flex items-center gap-1 shrink-0">
            <span class="material-symbols-outlined text-[16px]">home</span>
            <span>{{ __('home') }}</span>
        </a>
        <span class="text-gray-300">/</span>
        <span class="text-gray-900 font-bold shrink-0">{{ __('categories') }}</span>
    </nav>

    <!-- Hero Header Banner -->
    <section class="w-full">
        <div class="relative w-full bg-slate-950 rounded-2xl sm:rounded-3xl overflow-hidden shadow-xl border border-emerald-900/30 flex flex-col justify-end p-5 sm:p-10 min-h-[160px] sm:min-h-[220px]">
            <div class="absolute inset-0 bg-gradient-to-tr from-slate-950 via-slate-900 to-emerald-950 opacity-95"></div>
            <div class="absolute -right-16 -bottom-16 w-72 h-72 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col gap-2 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 bg-emerald-500/20 text-emerald-300 font-bold text-[11px] sm:text-xs px-3 py-1 rounded-full w-fit border border-emerald-400/30 uppercase tracking-wider backdrop-blur-md">
                    <span class="material-symbols-outlined text-[14px]">category</span>
                    {{ __('all_categories') }}
                </span>

                <h1 class="text-xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight leading-tight">
                    {{ __('categories') }} & {{ __('all_offers') }}
                </h1>

                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-medium">
                    {{ __('browse_categories_desc') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Categories Grid (2 cols mobile, 3 tablet, 4 desktop) -->
    <section class="w-full">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-5">
            @forelse($categories as $cat)
                <div class="bg-white border border-gray-200/90 rounded-2xl overflow-hidden flex flex-col justify-between relative group transition-all duration-300 hover:shadow-lg hover:border-emerald-500/40 h-full">
                    
                    <!-- Cover / Thumbnail Image Container -->
                    <a href="{{ route('category.show', $cat->slug) }}" class="relative w-full aspect-[16/10] bg-slate-100 flex items-center justify-center overflow-hidden block">
                        <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}"
                             loading="lazy"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/20 pointer-events-none"></div>

                        <!-- Top Badges: Category Icon & Offer Count -->
                        <div class="absolute top-2.5 inset-x-2.5 flex items-center justify-between gap-1.5 pointer-events-none">
                            <span class="w-8 h-8 rounded-xl bg-white/95 backdrop-blur-md text-emerald-600 shadow-sm border border-gray-200/80 flex items-center justify-center">
                                <span class="material-symbols-outlined text-[18px]">category</span>
                            </span>

                            <span class="bg-emerald-600/95 backdrop-blur-sm text-white text-[10px] sm:text-[11px] font-bold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1">
                                <span class="material-symbols-outlined text-[12px]">inventory_2</span>
                                <span>{{ __('offers_count', ['count' => $cat->products_count]) }}</span>
                            </span>
                        </div>
                    </a>

                    <!-- Details & Content in Card Body -->
                    <div class="p-3.5 sm:p-5 flex flex-col flex-1 justify-between gap-3">
                        <div class="space-y-2">
                            <!-- Category Title -->
                            <h2 class="font-extrabold text-gray-900 text-sm sm:text-base leading-tight group-hover:text-emerald-600 transition truncate">
                                <a href="{{ route('category.show', $cat->slug) }}">
                                    {{ $cat->name }}
                                </a>
                            </h2>

                            <!-- Description Snippet -->
                            @if(!empty($cat->description))
                                <p class="text-[11px] sm:text-xs text-gray-500 line-clamp-2 leading-relaxed">
                                    {{ $cat->description }}
                                </p>
                            @endif

                            <!-- Subcategories Chips -->
                            @if($cat->children->isNotEmpty())
                                <div class="pt-1.5">
                                    <span class="text-[9px] sm:text-[10px] uppercase font-bold tracking-wider text-gray-400 block mb-1">
                                        {{ __('subcategories') }} :
                                    </span>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($cat->children->take(3) as $child)
                                            <a href="{{ route('category.show', $cat->slug) }}?sub={{ $child->slug }}"
                                               class="inline-flex items-center gap-1 text-[10px] sm:text-[11px] font-semibold bg-gray-50 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 px-2 py-0.5 rounded-md transition border border-gray-200/60 truncate max-w-full">
                                                <span class="material-symbols-outlined text-[11px] text-emerald-500">subdirectory_arrow_right</span>
                                                <span class="truncate">{{ $child->name }}</span>
                                            </a>
                                        @endforeach
                                        @if($cat->children->count() > 3)
                                            <span class="text-[9px] text-gray-400 self-center font-bold px-1">
                                                +{{ $cat->children->count() - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Action Button -->
                        <div class="pt-3 border-t border-gray-100 mt-auto">
                            <a href="{{ route('category.show', $cat->slug) }}"
                               class="w-full bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl py-2.5 px-3 font-bold text-xs sm:text-sm flex justify-center items-center gap-2 transition active:scale-98 shadow-xs group-hover:shadow-md">
                                <span>{{ __('discover_offers') }}</span>
                                <span class="material-symbols-outlined text-[16px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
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
    </section>

</div>
@endsection
