@extends('layouts.store')

@section('title', __('track_title') . ' - ' . ($storeName ?? 'TN Store'))

@section('content')
<div class="max-w-3xl mx-auto px-3 sm:px-6 py-4 sm:py-10 space-y-6 sm:space-y-8 w-full max-w-full overflow-hidden">

    <!-- Header & Search Card -->
    <div class="bg-white rounded-2xl p-4 sm:p-8 border border-gray-200 shadow-sm text-center space-y-3 sm:space-y-4">
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-brand/10 text-brand flex items-center justify-center text-xl sm:text-2xl mx-auto shadow-xs">
            📦
        </div>
        <h1 class="text-lg sm:text-2xl font-black text-gray-900">
            {{ __('track_title') }}
        </h1>
        <p class="text-[11px] sm:text-sm text-gray-500 max-w-md mx-auto leading-relaxed">
            {{ __('track_subtitle') }}
        </p>

        <form action="{{ route('order.track') }}" method="GET" class="max-w-md mx-auto flex flex-col xs:flex-row gap-2 pt-1 sm:pt-2">
            <input type="text" name="code" value="{{ $trackingCode ?? '' }}" required
                   placeholder="Ex: ORD-8491A"
                   class="flex-1 px-3.5 py-2 sm:py-2.5 text-xs sm:text-sm uppercase tracking-wider font-bold border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand focus:border-brand transition text-center xs:text-left">
            <button type="submit"
                    class="px-5 py-2 sm:py-2.5 bg-brand hover:bg-brand-dark text-white font-bold text-xs sm:text-sm rounded-xl transition shadow-sm shrink-0">
                {{ __('verify') }}
            </button>
        </form>
    </div>

    @if($trackingCode && !$order)
        <div class="p-4 sm:p-6 bg-amber-50 border border-amber-200 rounded-2xl text-center space-y-1.5 sm:space-y-2">
            <span class="text-xl sm:text-2xl">🔍</span>
            <h3 class="text-xs sm:text-sm font-bold text-amber-900">{{ __('order_not_found') }} "{{ $trackingCode }}"</h3>
            <p class="text-[11px] sm:text-xs text-amber-700">{{ __('check_spelling') }}</p>
        </div>
    @endif

    @if($order)
        <!-- Order Found Card -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden space-y-4 sm:space-y-6">

            <!-- Top Order Header -->
            <div class="bg-gray-50 p-4 sm:p-6 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3 sm:gap-4">
                <div>
                    <span class="text-[10px] sm:text-xs font-bold text-gray-400 block uppercase">{{ __('order_reference') }}</span>
                    <span class="text-lg sm:text-xl font-black text-gray-900 font-mono">{{ $order->tracking_code }}</span>
                    <span class="text-[10px] sm:text-xs text-gray-500 block mt-0.5">{{ __('ordered_at') }} {{ $order->created_at->format('d/m/Y à H:i') }}</span>
                </div>

                <div>
                    <span class="text-[10px] sm:text-xs font-bold text-gray-400 block uppercase">{{ __('order_status') }}</span>
                    <span class="inline-block px-2.5 sm:px-3 py-0.5 sm:py-1 text-[11px] sm:text-xs font-extrabold rounded-full
                        @if($order->status === 'delivered') bg-emerald-100 text-emerald-800
                        @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                        @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                        @else bg-amber-100 text-amber-800 @endif">
                        {{ $order->status_label }}
                    </span>
                </div>
            </div>

            <div class="p-4 sm:p-8 space-y-6 sm:space-y-8">

                <!-- Visual Stepper Progress Bar -->
                <div>
                    <h3 class="text-[11px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 sm:mb-4">{{ __('order_progress') }}</h3>
                    
                    <div class="grid grid-cols-4 gap-1.5 sm:gap-2 text-center text-xs">
                        <!-- Step 1: Reçue -->
                        <div class="space-y-1">
                            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full mx-auto flex items-center justify-center font-bold text-xs
                                bg-brand text-white shadow-xs">
                                ✓
                            </div>
                            <span class="font-bold text-gray-800 block text-[10px] sm:text-xs leading-tight">{{ __('order_received') }}</span>
                        </div>

                        <!-- Step 2: Paiement / Confirmation -->
                        <div class="space-y-1">
                            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full mx-auto flex items-center justify-center font-bold text-xs
                                {{ $order->isPhysical() || in_array($order->status, ['processing', 'delivered']) || $order->payment_receipt_path ? 'bg-brand text-white shadow-xs' : 'bg-amber-500 text-white animate-pulse' }}">
                                {{ $order->isPhysical() || in_array($order->status, ['processing', 'delivered']) || $order->payment_receipt_path ? '✓' : '2' }}
                            </div>
                            <span class="font-bold text-gray-800 block text-[10px] sm:text-xs leading-tight">
                                {{ $order->isPhysical() ? __('order_confirmed') : __('d17_verification') }}
                            </span>
                        </div>

                        <!-- Step 3: Traitement / Achat -->
                        <div class="space-y-1">
                            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full mx-auto flex items-center justify-center font-bold text-xs
                                {{ in_array($order->status, ['processing', 'delivered']) ? 'bg-brand text-white shadow-xs' : 'bg-gray-200 text-gray-500' }}">
                                {{ $order->status === 'delivered' ? '✓' : '3' }}
                            </div>
                            <span class="font-medium text-gray-600 block text-[10px] sm:text-xs leading-tight">
                                {{ $order->isDigital() ? __('prep_account') : __('prep_package') }}
                            </span>
                        </div>

                        <!-- Step 4: Livré -->
                        <div class="space-y-1">
                            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full mx-auto flex items-center justify-center font-bold text-xs
                                {{ $order->status === 'delivered' ? 'bg-brand text-white shadow-xs' : 'bg-gray-200 text-gray-500' }}">
                                {{ $order->status === 'delivered' ? '✓' : '4' }}
                            </div>
                            <span class="font-medium text-gray-600 block text-[10px] sm:text-xs leading-tight">
                                {{ $order->isDigital() ? __('delivered_account') : __('delivered_package') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Digital Delivered Account Box (If Order is Delivered) -->
                @if($order->isDigital() && $order->status === 'delivered' && !empty($order->digital_credentials))
                    <div class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white rounded-2xl p-4 sm:p-6 shadow-md space-y-2.5 sm:space-y-3">
                        <div class="flex items-center gap-2 font-extrabold text-sm sm:text-base">
                            <span>🎉</span>
                            <span>{{ __('your_account_is_ready') }}</span>
                        </div>
                        <p class="text-[11px] sm:text-xs text-emerald-100">
                            {{ __('digital_creds_instruction') }}
                        </p>
                        <div class="bg-white/10 backdrop-blur-md rounded-xl p-3 sm:p-4 font-mono text-xs sm:text-sm text-white whitespace-pre-line border border-white/20 select-all break-all" dir="ltr">
                            {{ $order->digital_credentials }}
                        </div>
                    </div>
                @endif

                <!-- Payment Status Section -->
                @if($order->isPhysical() || $order->payment_method === 'cod')
                    <!-- Physical COD Info Box (No screenshot needed) -->
                    <div class="bg-emerald-50/80 rounded-2xl p-4 sm:p-5 border border-emerald-200 space-y-3">
                        <div class="flex items-center gap-2.5">
                            <span class="text-2xl">🚚</span>
                            <div>
                                <h3 class="text-xs sm:text-sm font-bold text-emerald-950">{{ __('cod_title') }}</h3>
                                <span class="text-[11px] sm:text-xs text-emerald-800 font-semibold">{{ __('order_confirmed') }} ✅</span>
                            </div>
                        </div>
                        <p class="text-xs text-emerald-900 leading-relaxed">
                            {{ __('cod_instruction') }}
                        </p>
                        <div class="bg-white p-3 sm:p-4 rounded-xl border border-emerald-200 flex items-center justify-between">
                            <span class="text-xs text-gray-600 font-medium">{{ __('cod_amount_to_prepare') }}</span>
                            <span class="text-base sm:text-lg font-black text-brand">{{ number_format($order->total_amount, 2) }} DT</span>
                        </div>
                    </div>
                @else
                    <!-- Digital / D17 Screenshot Upload Section -->
                    <div class="bg-gray-50 rounded-2xl p-4 sm:p-5 border border-gray-200 space-y-3 sm:space-y-4">
                        <h3 class="text-xs sm:text-sm font-bold text-gray-900 flex items-center gap-2">
                            <span>💳</span>
                            <span>{{ __('payment_proof') }}</span>
                        </h3>

                        @if($order->payment_receipt_path)
                            <div class="flex flex-col sm:flex-row items-center gap-3 sm:gap-4 bg-white p-3 sm:p-4 rounded-xl border border-brand/30">
                                <img src="{{ $order->payment_receipt_url }}" alt="Reçu de paiement"
                                     class="w-20 h-20 sm:w-24 sm:h-24 object-cover rounded-lg border border-gray-200 shadow-xs cursor-pointer hover:scale-105 transition"
                                     onclick="window.open(this.src, '_blank')">
                                <div class="text-xs space-y-1 text-center sm:text-left">
                                    <span class="font-bold text-brand block">{{ __('receipt_received') }}</span>
                                    <p class="text-gray-500 text-[11px] sm:text-xs">{{ __('receipt_under_review') }}</p>
                                    <span class="text-[10px] text-gray-400 block">{{ __('click_image_zoom') }}</span>
                                </div>
                            </div>
                        @else
                            <div class="p-3 sm:p-4 bg-amber-50 rounded-xl border border-amber-200 space-y-2.5 sm:space-y-3">
                                <div class="flex items-start gap-2 text-xs text-amber-900">
                                    <span class="text-sm sm:text-base shrink-0">⚠️</span>
                                    <div>
                                        <span class="font-bold block">{{ __('no_receipt_yet') }}</span>
                                        <span class="text-[11px] sm:text-xs">{{ __('upload_receipt_instruction') }}</span>
                                    </div>
                                </div>

                                @if($paymentMethod && !empty($paymentMethod->account_number))
                                    <div class="bg-white p-3 rounded-lg border border-amber-200 text-xs text-gray-700">
                                        <span class="font-semibold block text-gray-500 text-[10px] sm:text-[11px]">{{ __('account_number_label') }}</span>
                                        <strong class="text-xs sm:text-sm text-gray-900 tracking-wider font-mono break-all">{{ $paymentMethod->account_number }}</strong>
                                        @if($paymentMethod->account_name)
                                            <span class="text-gray-500 text-[11px]">({{ $paymentMethod->account_name }})</span>
                                        @endif
                                    </div>
                                @endif

                                <form action="{{ route('order.receipt.upload', $order->tracking_code) }}" method="POST" enctype="multipart/form-data" class="space-y-2.5 pt-1">
                                    @csrf
                                    <input type="file" name="payment_receipt" required accept="image/*"
                                           class="w-full text-xs text-gray-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand file:text-white hover:file:bg-brand-dark cursor-pointer bg-white p-2 rounded-lg border border-gray-300 box-border">
                                    <x-turnstile action="receipt-upload" />
                                    <button type="submit"
                                            class="w-full sm:w-auto px-4 py-2 bg-brand hover:bg-brand-dark text-white font-bold text-xs rounded-xl shadow-xs transition">
                                        {{ __('upload_receipt_btn') }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Order Details Summary -->
                <div class="border-t border-gray-200 pt-4 sm:pt-6 space-y-3 sm:space-y-4">
                    <h3 class="text-xs sm:text-sm font-bold text-gray-900">{{ __('order_details') }}</h3>
                    
                    <div class="space-y-1.5 sm:space-y-2">
                        @foreach($order->items as $item)
                            <div class="flex items-center justify-between text-xs sm:text-sm py-2 border-b border-gray-100">
                                <div class="min-w-0 mr-2">
                                    <span class="font-bold text-gray-900 block truncate">{{ $item->product_title }}</span>
                                    <span class="text-gray-400 block text-[11px]">{{ __('quantity') }} {{ $item->quantity }}</span>
                                </div>
                                <span class="font-bold text-brand whitespace-nowrap">{{ number_format($item->total, 2) }} DT</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="bg-gray-50 p-3 sm:p-4 rounded-xl space-y-1.5 text-xs">
                        <div class="flex justify-between text-gray-600">
                            <span>{{ __('customer') }}</span>
                            <span class="font-bold text-gray-900">{{ $order->customer_name }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>{{ __('phone') }}</span>
                            <span class="font-bold text-gray-900 font-mono">{{ $order->customer_phone }}</span>
                        </div>
                        @if($order->wilaya)
                            <div class="flex justify-between text-gray-600">
                                <span>{{ __('delivery') }}</span>
                                <span class="font-bold text-gray-900">{{ $order->delegation }}, {{ $order->wilaya }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-gray-600">
                            <span>{{ __('payment_method') }} :</span>
                            <span class="font-bold text-gray-900 uppercase">{{ $order->payment_method }}</span>
                        </div>
                        <div class="flex justify-between text-xs sm:text-sm font-extrabold text-gray-900 pt-2 border-t border-gray-200">
                            <span>{{ __('total_amount') }}</span>
                            <span class="text-brand">{{ number_format($order->total_amount, 2) }} DT</span>
                        </div>
                    </div>
                </div>

                <!-- 1-Click WhatsApp Support Button for Customer -->
                <div class="bg-brand/5 border border-brand/20 rounded-2xl p-4 sm:p-6 text-center space-y-2.5 sm:space-y-3">
                    <h4 class="text-xs sm:text-sm font-bold text-gray-900">{{ __('help_question') }}</h4>
                    <p class="text-[11px] sm:text-xs text-gray-600 max-w-md mx-auto leading-relaxed">
                        {{ __('wa_support_desc') }}
                    </p>

                    @php
                        $waMessage = "Bonjour 👋, je vous contacte concernant ma commande *{$order->tracking_code}* ({$order->customer_name}).";
                    @endphp
                    <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode($waMessage) }}" target="_blank"
                       class="inline-flex items-center gap-2 px-5 sm:px-6 py-2.5 sm:py-3 bg-brand hover:bg-brand-dark text-white font-extrabold text-xs sm:text-sm rounded-xl shadow-md transition">
                        <span>💬</span>
                        <span>{{ __('contact_support_wa') }}</span>
                    </a>
                </div>

            </div>
        </div>
    @endif

</div>
@endsection
