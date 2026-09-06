@extends('layouts.store')

@section('title', $product->title . ' - ' . ($storeName ?? 'TN Store'))
@section('meta_description', Str::limit(strip_tags($product->short_description ?? $product->description), 160))
@section('og_title', $product->title)
@section('og_description', Str::limit(strip_tags($product->short_description ?? $product->description), 160))
@section('og_image', $product->thumbnail_url)
@section('og_type', 'product')

@section('schema_org')
<!-- Schema.org JSON-LD for Google Rich Results -->
<script type="application/ld+json">
{
  "{{ '@context' }}": "https://schema.org/",
  "{{ '@type' }}": "Product",
  "name": "{{ addslashes($product->title) }}",
  "image": ["{{ $product->thumbnail_url }}"],
  "description": "{{ addslashes(strip_tags($product->short_description ?? $product->title)) }}",
  "sku": "{{ $product->sku ?? 'TN-' . $product->id }}",
  "offers": {
    "{{ '@type' }}": "Offer",
    "url": "{{ url()->current() }}",
    "priceCurrency": "TND",
    "price": "{{ number_format($product->price, 2, '.', '') }}",
    "priceValidUntil": "{{ date('Y-12-31') }}",
    "availability": "https://schema.org/InStock",
    "itemCondition": "https://schema.org/NewCondition"
  },
  "aggregateRating": {
    "{{ '@type' }}": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "380"
  }
}
</script>

@if(isset($faqs) && count($faqs) > 0)
<script type="application/ld+json">
{
  "{{ '@context' }}": "https://schema.org",
  "{{ '@type' }}": "FAQPage",
  "mainEntity": [
    @foreach($faqs as $index => $faq)
    {
      "{{ '@type' }}": "Question",
      "name": "{{ addslashes($faq->question) }}",
      "acceptedAnswer": {
        "{{ '@type' }}": "Answer",
        "text": "{{ addslashes($faq->answer) }}"
      }
    }{{ $index < count($faqs) - 1 ? ',' : '' }}
    @endforeach
  ]
}
</script>
@endif
@endsection

@section('content')
<div class="max-w-5xl mx-auto px-3 sm:px-6 py-4 sm:py-8 space-y-6 pb-24 lg:pb-8 w-full max-w-full overflow-hidden"
     x-data="{
         selectedWilaya: '',
         delegationsMap: {{ json_encode($wilayas) }},
         selectedPayment: '{{ $paymentMethods->first()->code ?? 'd17' }}',
         receiptPreview: null,
         copied: false,
         copyToClipboard(text) {
             navigator.clipboard.writeText(text);
             this.copied = true;
             setTimeout(() => this.copied = false, 2000);
         },
         handleReceiptUpload(e) {
             const file = e.target.files[0];
             if (file) {
                 this.receiptPreview = URL.createObjectURL(file);
             }
         },
         get currentDelegations() {
             return this.selectedWilaya && this.delegationsMap[this.selectedWilaya] ? this.delegationsMap[this.selectedWilaya] : [];
         }
     }">

    <!-- Breadcrumb -->
    <div class="flex items-center gap-1.5 text-[11px] sm:text-xs text-gray-500 overflow-hidden truncate">
        <a href="{{ route('store.index') }}" class="hover:text-brand transition shrink-0">{{ __('home') }}</a>
        <span>/</span>
        <span class="text-gray-400 truncate">{{ $product->title }}</span>
    </div>

    <!-- Main Product Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start w-full min-w-0">

        <!-- Left Column: Product Visuals & Guarantees (5 cols) -->
        <div class="lg:col-span-5 space-y-4 sm:space-y-5 w-full min-w-0">
            <div class="relative bg-white rounded-2xl overflow-hidden shadow-xs border border-gray-200 w-full aspect-square flex items-center justify-center p-3 sm:p-4">
                <img src="{{ $product->thumbnail_url }}" alt="{{ $product->title }}"
                     class="max-w-full max-h-full object-contain rounded-xl hover:scale-105 transition duration-300">

                <!-- Badges in Top Corners (Protected against mobile overflow) -->
                <div class="absolute top-3 inset-x-3 flex items-center justify-between gap-1 pointer-events-none">
                    @if($product->badge)
                        <span class="bg-red-600 text-white text-[10px] sm:text-xs font-extrabold px-2 sm:px-2.5 py-1 rounded-full uppercase tracking-wider shadow-md truncate max-w-[50%]">
                            {{ $product->badge }}
                        </span>
                    @else
                        <span></span>
                    @endif

                    @if($product->isDigital())
                        <span class="bg-brand text-white text-[10px] sm:text-xs font-bold px-2 py-1 rounded-md shadow-md flex items-center gap-1 shrink-0">
                            <span>⚡</span> <span>{{ __('digital_badge') }}</span>
                        </span>
                    @else
                        <span class="bg-blue-600 text-white text-[10px] sm:text-xs font-bold px-2 py-1 rounded-md shadow-md flex items-center gap-1 shrink-0">
                            <span>🚚</span> <span>{{ __('physical_badge') }}</span>
                        </span>
                    @endif
                </div>
            </div>

            <!-- Trust & Features Box -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-200 shadow-xs space-y-3">
                <h4 class="text-xs sm:text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2">
                    <span class="text-brand">🛡️</span> {{ __('guaranteed_100') }}
                </h4>

                @if(!empty($product->features) && is_array($product->features))
                    <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                        @foreach($product->features as $feature)
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-500 font-bold shrink-0 mt-0.5">✔</span>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                        <li class="flex items-center gap-2">
                            <span class="text-emerald-500 font-bold">✔</span>
                            <span>Produit 100% garanti avec support technique réactif</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-emerald-500 font-bold">✔</span>
                            <span>Paiement facile et sécurisé par D17 ou en espèces</span>
                        </li>
                    </ul>
                @endif

                @if($product->isDigital() && !empty($product->digital_notes))
                    <div class="mt-2.5 p-2.5 sm:p-3 bg-amber-50 border border-amber-200 rounded-xl text-[11px] sm:text-xs text-amber-900 flex items-start gap-2">
                        <span class="text-sm shrink-0">ℹ️</span>
                        <span>{{ $product->digital_notes }}</span>
                    </div>
                @endif
            </div>

            <!-- Social Proof -->
            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-3.5 sm:p-4 flex items-center justify-between text-xs text-emerald-900">
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <span class="text-yellow-400 text-sm sm:text-base">★★★★★</span>
                    <span class="font-bold">4.9 / 5</span>
                    <span class="text-emerald-700 text-[11px]">(+380 avis)</span>
                </div>
                <span class="font-bold text-emerald-800 text-[11px] sm:text-xs">🇹🇳 100% Satisfait</span>
            </div>
        </div>

        <!-- Right Column: Order Conversion Machine (7 cols) -->
        <div class="lg:col-span-7 space-y-5 sm:space-y-6 w-full min-w-0">

            <!-- Title & Pricing Block -->
            <div class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-200 shadow-xs space-y-2.5 sm:space-y-3">
                <h1 class="text-lg sm:text-2xl font-extrabold text-gray-900 leading-tight">
                    {{ $product->title }}
                </h1>

                @if($product->short_description)
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        {{ $product->short_description }}
                    </p>
                @endif

                <div class="flex items-baseline gap-2.5 sm:gap-3 pt-1">
                    <span class="text-2xl sm:text-4xl font-black text-brand">
                        {{ number_format($product->price, 2) }} <span class="text-base sm:text-xl">DT</span>
                    </span>

                    @if($product->compare_price && $product->compare_price > $product->price)
                        <span class="text-sm sm:text-xl font-semibold text-gray-400 line-through">
                            {{ number_format($product->compare_price, 2) }} DT
                        </span>
                        <span class="text-[10px] sm:text-xs font-extrabold bg-red-100 text-red-700 px-2 py-0.5 rounded-md">
                            -{{ round((($product->compare_price - $product->price) / $product->compare_price) * 100) }}%
                        </span>
                    @endif
                </div>

                @if($product->isPhysical())
                    <p class="text-[11px] sm:text-xs text-gray-500 flex items-center gap-1.5">
                        <span>🚚</span>
                        <span>Frais de livraison : <strong>{{ number_format($shippingFee, 2) }} DT</strong></span>
                    </p>
                @else
                    <p class="text-[11px] sm:text-xs text-emerald-700 font-semibold flex items-center gap-1.5">
                        <span>⚡</span>
                        <span>{{ __('express_activation') }}</span>
                    </p>
                @endif
            </div>

            <!-- Direct 1-Click Order Form -->
            <div id="order-form" class="bg-white rounded-2xl p-4 sm:p-7 border-2 border-brand shadow-lg relative">
                <div class="absolute -top-3.5 {{ in_array(app()->getLocale(), ['ar']) ? 'right-4 sm:right-6' : 'left-4 sm:left-6' }} bg-brand text-white text-[11px] sm:text-xs font-black px-3 sm:px-3.5 py-1 rounded-full uppercase tracking-wider shadow">
                    {{ __('order_now') }}
                </div>

                <form action="{{ route('product.checkout', $product->slug) }}" method="POST" enctype="multipart/form-data" class="space-y-4 sm:space-y-5 pt-1.5 sm:pt-2">
                    @csrf

                    @if ($errors->any())
                        <div class="p-3 sm:p-4 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700 space-y-1">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Step 1: Client Contact -->
                    <div class="space-y-3 sm:space-y-4">
                        <h3 class="text-xs sm:text-sm font-bold text-gray-900 flex items-center gap-2">
                            <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-emerald-100 text-brand flex items-center justify-center text-[10px] sm:text-xs font-extrabold shrink-0">1</span>
                            <span>{{ __('your_details') }}</span>
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">{{ __('full_name') }}</label>
                                <input type="text" name="customer_name" required value="{{ old('customer_name') }}"
                                       placeholder="Ex: Ahmed Ben Salah"
                                       class="w-full px-3 sm:px-3.5 py-2 sm:py-2.5 text-xs sm:text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand focus:border-brand transition box-border">
                            </div>

                            <div>
                                <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">{{ __('phone_number') }}</label>
                                <input type="tel" name="customer_phone" required value="{{ old('customer_phone') }}"
                                       placeholder="Ex: 22 123 456"
                                       class="w-full px-3 sm:px-3.5 py-2 sm:py-2.5 text-xs sm:text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand focus:border-brand transition box-border">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">
                                {{ __('email_address') }} {{ $product->isDigital() ? '*' : '' }}
                            </label>
                            <input type="email" name="customer_email" value="{{ old('customer_email') }}"
                                   {{ $product->isDigital() ? 'required' : '' }}
                                   placeholder="Ex: votre.email@gmail.com"
                                   class="w-full px-3 sm:px-3.5 py-2 sm:py-2.5 text-xs sm:text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand focus:border-brand transition box-border">
                        </div>
                    </div>

                    <!-- Step 2: Shipping (Physical Product) -->
                    @if($product->isPhysical())
                        <div class="space-y-3 sm:space-y-4 pt-2 border-t border-gray-100">
                            <h3 class="text-xs sm:text-sm font-bold text-gray-900 flex items-center gap-2">
                                <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-emerald-100 text-brand flex items-center justify-center text-[10px] sm:text-xs font-extrabold shrink-0">2</span>
                                <span>{{ __('delivery_address') }}</span>
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                <div>
                                    <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">{{ __('wilaya') }}</label>
                                    <select name="wilaya" required x-model="selectedWilaya"
                                            class="w-full px-3 sm:px-3.5 py-2 sm:py-2.5 text-xs sm:text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand focus:border-brand transition bg-white box-border">
                                        <option value="">-- Choisir la Wilaya --</option>
                                        @foreach(array_keys($wilayas) as $wilaya)
                                            <option value="{{ $wilaya }}">{{ $wilaya }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">{{ __('city_delegation') }}</label>
                                    <template x-if="currentDelegations.length > 0">
                                        <select name="delegation" required
                                                class="w-full px-3 sm:px-3.5 py-2 sm:py-2.5 text-xs sm:text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand focus:border-brand transition bg-white box-border">
                                            <option value="">-- Choisir la ville --</option>
                                            <template x-for="deleg in currentDelegations" :key="deleg">
                                                <option :value="deleg" x-text="deleg"></option>
                                            </template>
                                        </select>
                                    </template>
                                    <template x-if="currentDelegations.length === 0">
                                        <input type="text" name="delegation" placeholder="Précisez votre ville"
                                               class="w-full px-3 sm:px-3.5 py-2 sm:py-2.5 text-xs sm:text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand focus:border-brand transition box-border">
                                    </template>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">{{ __('address_full') }}</label>
                                <textarea name="address" rows="2" required placeholder="Ex: Rue de la République, à côté de la pharmacie..."
                                          class="w-full px-3 sm:px-3.5 py-2 text-xs sm:text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand focus:border-brand transition box-border">{{ old('address') }}</textarea>
                            </div>
                        </div>
                    @endif

                    <!-- Step 3: Payment Method -->
                    <div class="space-y-3 sm:space-y-4 pt-2 border-t border-gray-100">
                        <h3 class="text-xs sm:text-sm font-bold text-gray-900 flex items-center gap-2">
                            <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-emerald-100 text-brand flex items-center justify-center text-[10px] sm:text-xs font-extrabold shrink-0">
                                {{ $product->isPhysical() ? '3' : '2' }}
                            </span>
                            <span>{{ __('payment_method') }}</span>
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 sm:gap-3">
                            @foreach($paymentMethods as $method)
                                @if($product->isDigital() && $method->code === 'cod')
                                    @continue
                                @endif

                                <label class="relative flex items-start p-3 rounded-xl border-2 cursor-pointer transition box-border"
                                       :class="selectedPayment === '{{ $method->code }}' ? 'border-brand bg-emerald-50/50 shadow-xs' : 'border-gray-200 hover:border-gray-300 bg-white'">
                                    <input type="radio" name="payment_method" value="{{ $method->code }}"
                                           x-model="selectedPayment" class="mt-1 text-brand focus:ring-brand shrink-0">
                                    <div class="{{ in_array(app()->getLocale(), ['ar']) ? 'mr-2.5 sm:mr-3' : 'ml-2.5 sm:ml-3' }} flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-1">
                                            <span class="text-xs font-bold text-gray-900 truncate">{{ $method->name }}</span>
                                            @if($method->badge)
                                                <span class="text-[9px] sm:text-[10px] font-bold bg-amber-100 text-amber-800 px-1.5 py-0.5 rounded shrink-0">
                                                    {{ $method->badge }}
                                                </span>
                                            @endif
                                        </div>
                                        @if($method->subtitle)
                                            <p class="text-[10px] sm:text-[11px] text-gray-500 mt-0.5 line-clamp-2 leading-tight">{{ $method->subtitle }}</p>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        <!-- Dynamic Instructions Box -->
                        @foreach($paymentMethods as $method)
                            <div x-show="selectedPayment === '{{ $method->code }}'" x-cloak
                                 class="p-3.5 sm:p-4 rounded-xl border border-brand/40 bg-brand/5 space-y-3">
                                
                                @if(!empty($method->account_number))
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-white p-3 rounded-lg border border-gray-200 shadow-xs">
                                        <div class="min-w-0">
                                            <span class="text-[10px] sm:text-[11px] font-medium text-gray-500 block">Numéro pour le virement :</span>
                                            <span class="text-xs sm:text-base font-extrabold text-brand tracking-wider font-mono break-all">
                                                {{ $method->account_number }}
                                            </span>
                                            @if(!empty($method->account_name))
                                                <span class="text-[10px] sm:text-[11px] text-gray-500 block font-normal">({{ $method->account_name }})</span>
                                            @endif
                                        </div>
                                        <button type="button" @click="copyToClipboard('{{ $method->account_number }}')"
                                                class="w-full sm:w-auto px-3 py-1.5 text-xs font-bold bg-brand text-white rounded-lg hover:bg-brand-dark transition text-center shrink-0">
                                            <span x-show="!copied">{{ __('copy') }}</span>
                                            <span x-show="copied" x-cloak>{{ __('copied') }}</span>
                                        </button>
                                    </div>
                                @endif

                                @if(!empty($method->instructions))
                                    <p class="text-xs text-gray-700 leading-relaxed">
                                        {{ $method->instructions }}
                                    </p>
                                @endif

                                @if($method->requires_screenshot)
                                    <div class="pt-2 border-t border-gray-200">
                                        <label class="block text-xs font-bold text-gray-800 mb-1.5">
                                            📸 {{ __('attach_receipt') }}
                                        </label>
                                        <input type="file" name="payment_receipt" accept="image/*" @change="handleReceiptUpload"
                                               class="w-full text-xs text-gray-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand file:text-white hover:file:bg-brand-dark cursor-pointer bg-white p-2 rounded-lg border border-gray-200 box-border">

                                        <template x-if="receiptPreview">
                                            <div class="mt-2 flex items-center gap-2">
                                                <img :src="receiptPreview" class="w-14 h-14 sm:w-16 sm:h-16 object-cover rounded-lg border border-brand shadow-xs">
                                                <span class="text-xs font-bold text-brand">Reçu joint avec succès !</span>
                                            </div>
                                        </template>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Total Recap & CTA Button -->
                    <div class="pt-3 sm:pt-4 border-t border-gray-200 space-y-2.5 sm:space-y-3">
                        <div class="flex items-center justify-between text-xs sm:text-sm">
                            <span class="text-gray-600">{{ __('total_to_pay') }} :</span>
                            <span class="text-lg sm:text-xl font-black text-gray-900">
                                {{ number_format($product->price + ($product->isPhysical() ? $shippingFee : 0), 2) }} DT
                            </span>
                        </div>

                        <button type="submit"
                                class="w-full py-3.5 sm:py-4 px-4 sm:px-6 bg-brand hover:bg-brand-dark text-white font-extrabold text-sm sm:text-lg rounded-xl shadow-lg hover:shadow-xl transition transform active:scale-[0.99] flex items-center justify-center gap-2">
                            <span>{{ __('confirm_order') }}</span>
                            <span>➔</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Description -->
            @if($product->description)
                <div class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-200 shadow-xs space-y-2.5 sm:space-y-3">
                    <h2 class="text-sm sm:text-base font-bold text-gray-900 border-b pb-2">Description</h2>
                    <div class="text-xs sm:text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                        {{ $product->description }}
                    </div>
                </div>
            @endif

            <!-- FAQs Accordion Section -->
            @if(isset($faqs) && count($faqs) > 0)
                <div class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-200 shadow-xs space-y-3 sm:space-y-4"
                     x-data="{ activeFaq: null }">
                    <h2 class="text-sm sm:text-base font-bold text-gray-900 flex items-center gap-2 border-b pb-2.5 sm:pb-3">
                        <span>❓</span> <span>{{ __('faqs_title') }}</span>
                    </h2>

                    <div class="space-y-2 sm:space-y-2.5">
                        @foreach($faqs as $index => $faq)
                            <div class="border border-gray-200 rounded-xl overflow-hidden transition">
                                <button type="button"
                                        @click="activeFaq === {{ $index }} ? activeFaq = null : activeFaq = {{ $index }}"
                                        class="w-full p-3 sm:p-4 text-left flex items-center justify-between bg-gray-50/50 hover:bg-gray-100 transition gap-2">
                                    <span class="text-xs sm:text-sm font-bold text-gray-900">
                                        {{ $faq->question }}
                                    </span>
                                    <span class="text-gray-400 font-bold text-sm shrink-0"
                                          x-text="activeFaq === {{ $index }} ? '−' : '+'"></span>
                                </button>
                                <div x-show="activeFaq === {{ $index }}" x-cloak
                                     class="p-3 sm:p-4 text-xs sm:text-sm text-gray-600 bg-white border-t border-gray-100 leading-relaxed">
                                    {{ $faq->answer }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

<!-- Sticky Bottom Bar on Mobile -->
<div class="lg:hidden fixed bottom-0 inset-x-0 w-full bg-white/95 backdrop-blur-md border-t border-gray-200 px-4 py-2.5 z-40 shadow-2xl flex items-center justify-between gap-3 box-border">
    <div class="min-w-0">
        <span class="text-[9px] text-gray-400 block uppercase font-extrabold tracking-wider">Prix Spécial</span>
        <span class="text-lg font-black text-brand whitespace-nowrap">
            {{ number_format($product->price, 2) }} <span class="text-xs font-bold">DT</span>
        </span>
    </div>
    <a href="#order-form"
       class="py-2.5 px-5 bg-brand hover:bg-brand-dark text-white font-extrabold text-xs rounded-xl shadow-md transition flex items-center gap-1.5 shrink-0">
        <span>{{ __('buy_now') }}</span>
        <span>👉</span>
    </a>
</div>
@endsection
