@extends('layouts.store')

@section('title', __('track_title') . ' - ' . ($storeName ?? 'Spons Store'))

@section('content')
<div class="max-w-3xl mx-auto px-3 sm:px-6 py-4 sm:py-8 space-y-6 sm:space-y-8 w-full max-w-full overflow-hidden">

    <!-- Header & Search Card (Stitch Style) -->
    <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-200 shadow-xs text-center space-y-3 sm:space-y-4">
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto shadow-xs">
            <span class="material-symbols-outlined text-[28px]">package_2</span>
        </div>
        <h1 class="text-lg sm:text-2xl font-black text-gray-900">
            {{ __('track_title') }}
        </h1>
        <p class="text-xs sm:text-sm text-gray-500 max-w-md mx-auto leading-relaxed">
            {{ __('track_subtitle') }}
        </p>

        <form action="{{ route('order.track') }}" method="GET" class="max-w-md mx-auto flex flex-col xs:flex-row gap-2 pt-1 sm:pt-2">
            <input type="text" name="code" value="{{ $trackingCode ?? '' }}" required
                   placeholder="Ex: ORD-8491A"
                   class="flex-1 px-4 py-2.5 text-xs sm:text-sm uppercase tracking-wider font-bold border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-center xs:text-left">
            <button type="submit"
                    class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-xl transition shadow-xs flex items-center justify-center gap-1.5 shrink-0">
                <span class="material-symbols-outlined text-[18px]">search</span>
                <span>{{ __('verify') }}</span>
            </button>
        </form>
    </div>

    @if($trackingCode && !$order)
        <div class="p-5 sm:p-6 bg-amber-50 border border-amber-200 rounded-2xl text-center space-y-2">
            <span class="material-symbols-outlined text-amber-600 text-[32px]">search_off</span>
            <h3 class="text-xs sm:text-sm font-bold text-amber-900">{{ __('order_not_found') }} "{{ $trackingCode }}"</h3>
            <p class="text-[11px] sm:text-xs text-amber-700">{{ __('check_spelling') }}</p>
        </div>
    @endif

    @if($order)
        <!-- Order Found Card (Exact Match to Stitch Screen 4) -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden space-y-4 sm:space-y-6">

            <!-- Top Order Header -->
            <div class="bg-slate-50 p-4 sm:p-6 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3 sm:gap-4">
                <div>
                    <span class="text-[10px] sm:text-xs font-bold text-gray-400 block uppercase">{{ __('order_reference') }}</span>
                    <span class="text-lg sm:text-2xl font-black text-gray-900 font-mono tracking-wide">{{ $order->tracking_code }}</span>
                    <span class="text-[10px] sm:text-xs text-gray-500 block mt-0.5">{{ __('ordered_at') }} {{ $order->created_at->format('d/m/Y à H:i') }}</span>
                </div>

                <div>
                    <span class="text-[10px] sm:text-xs font-bold text-gray-400 block uppercase mb-1">{{ __('order_status') }}</span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-bold rounded-full
                        @if($order->status === 'delivered') bg-emerald-100 text-emerald-800
                        @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                        @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                        @else bg-amber-100 text-amber-800 @endif">
                        <span class="material-symbols-outlined text-[14px]">
                            @if($order->status === 'delivered') check_circle
                            @elseif($order->status === 'processing') hourglass_empty
                            @elseif($order->status === 'cancelled') cancel
                            @else payments @endif
                        </span>
                        <span>{{ $order->status_label }}</span>
                    </span>
                </div>
            </div>

            <div class="p-4 sm:p-8 space-y-6 sm:space-y-8">

                @if(!$isVerified)
                    <!-- Dual-Factor Verification Shield Card (Stitch Security Style) -->
                    <div class="bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 text-white rounded-2xl p-4 sm:p-6 border border-emerald-500/30 shadow-xl space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]">verified_user</span>
                            </div>
                            <div>
                                <h3 class="text-xs sm:text-sm font-bold text-white">{{ __('privacy_verification_title') }}</h3>
                                <p class="text-[11px] sm:text-xs text-slate-300 mt-0.5 leading-relaxed">{{ __('privacy_verification_desc') }}</p>
                            </div>
                        </div>

                        @if(!empty($verificationError) || session('verification_error'))
                            <div class="p-3 rounded-xl bg-red-500/20 border border-red-500/40 text-xs text-red-200 flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-red-400 shrink-0">error</span>
                                <span>{{ $verificationError ?: session('verification_error') }}</span>
                            </div>
                        @endif

                        <form action="{{ route('order.track.verify_phone') }}" method="POST" class="flex flex-col xs:flex-row gap-2 pt-1">
                            @csrf
                            <input type="hidden" name="tracking_code" value="{{ $order->tracking_code }}">
                            <input type="tel" name="phone" required placeholder="{{ __('phone_verification_placeholder') }}"
                                   value="{{ old('phone', request('phone', '')) }}"
                                   class="flex-1 px-4 py-2.5 rounded-xl bg-slate-800 text-white text-xs sm:text-sm font-mono border border-slate-700 focus:outline-hidden focus:ring-2 focus:ring-emerald-500 placeholder-slate-500">
                            <button type="submit"
                                    class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs sm:text-sm rounded-xl transition shadow-md flex items-center justify-center gap-1.5 shrink-0 active:scale-95">
                                <span class="material-symbols-outlined text-[16px]">lock_open</span>
                                <span>{{ __('unlock_order') }}</span>
                            </button>
                        </form>
                    </div>
                @endif

                <!-- 4-Step Stepper (Matching Stitch Screen 4) -->
                <div>
                    <h3 class="text-[11px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">{{ __('order_progress') }}</h3>
                    
                    <div class="grid grid-cols-4 gap-2 text-center text-xs">
                        <!-- Step 1: Reçue -->
                        <div class="space-y-1.5">
                            <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center font-bold text-xs bg-emerald-600 text-white shadow-xs">
                                <span class="material-symbols-outlined text-[16px]">check</span>
                            </div>
                            <span class="font-bold text-gray-800 block text-[10px] sm:text-xs leading-tight">{{ __('order_received') }}</span>
                        </div>

                        <!-- Step 2: Paiement / Confirmation -->
                        <div class="space-y-1.5">
                            <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center font-bold text-xs
                                {{ $order->isPhysical() || in_array($order->status, ['processing', 'delivered']) || $order->payment_receipt_path ? 'bg-emerald-600 text-white shadow-xs' : 'bg-amber-500 text-white animate-pulse' }}">
                                <span class="material-symbols-outlined text-[16px]">
                                    {{ $order->isPhysical() || in_array($order->status, ['processing', 'delivered']) || $order->payment_receipt_path ? 'check' : 'payments' }}
                                </span>
                            </div>
                            <span class="font-bold text-gray-800 block text-[10px] sm:text-xs leading-tight">
                                {{ $order->isPhysical() ? __('order_confirmed') : __('d17_verification') }}
                            </span>
                        </div>

                        <!-- Step 3: Traitement / Achat -->
                        <div class="space-y-1.5">
                            <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center font-bold text-xs
                                {{ in_array($order->status, ['processing', 'delivered']) ? 'bg-emerald-600 text-white shadow-xs' : 'bg-gray-200 text-gray-500' }}">
                                <span class="material-symbols-outlined text-[16px]">
                                    {{ $order->status === 'delivered' ? 'check' : 'pending' }}
                                </span>
                            </div>
                            <span class="font-medium text-gray-600 block text-[10px] sm:text-xs leading-tight">
                                {{ $order->isDigital() ? __('prep_account') : __('prep_package') }}
                            </span>
                        </div>

                        <!-- Step 4: Livré -->
                        <div class="space-y-1.5">
                            <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center font-bold text-xs
                                {{ $order->status === 'delivered' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-gray-200 text-gray-500' }}">
                                <span class="material-symbols-outlined text-[16px]">
                                    {{ $order->status === 'delivered' ? 'check' : ($order->isDigital() ? 'vpn_key' : 'local_shipping') }}
                                </span>
                            </div>
                            <span class="font-medium text-gray-600 block text-[10px] sm:text-xs leading-tight">
                                {{ $order->isDigital() ? __('delivered_account') : __('delivered_package') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Digital Delivered Account Box (Stitch Screen 4 Dark Box) -->
                @if($order->isDigital() && $order->status === 'delivered')
                    @if($isVerified && !empty($digitalCredentials))
                        <div class="bg-slate-950 text-white rounded-2xl p-5 sm:p-6 shadow-xl space-y-3.5 border border-slate-800 relative overflow-hidden"
                             x-data="{
                                 copiedCreds: false,
                                 copyCreds() {
                                     const el = this.$refs.credsContent;
                                     if (!el) return;
                                     const text = el.innerText.trim();
                                     if (navigator.clipboard && window.isSecureContext) {
                                         navigator.clipboard.writeText(text).then(() => {
                                             this.copiedCreds = true;
                                             setTimeout(() => this.copiedCreds = false, 2500);
                                         }).catch(() => {
                                             this.fallbackCopy(text);
                                         });
                                     } else {
                                         this.fallbackCopy(text);
                                     }
                                 },
                                 fallbackCopy(text) {
                                     const ta = document.createElement('textarea');
                                     ta.value = text;
                                     ta.style.position = 'fixed';
                                     ta.style.left = '-9999px';
                                     ta.style.top = '-9999px';
                                     document.body.appendChild(ta);
                                     ta.focus();
                                     ta.select();
                                     try {
                                         document.execCommand('copy');
                                         this.copiedCreds = true;
                                         setTimeout(() => this.copiedCreds = false, 2500);
                                     } catch (err) {
                                         console.error('Failed to copy', err);
                                     }
                                     document.body.removeChild(ta);
                                 }
                             }">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2 font-black text-sm sm:text-base text-emerald-400">
                                    <span class="material-symbols-outlined text-[22px]">vpn_key</span>
                                    <span>{{ __('your_account_is_ready') }}</span>
                                </div>
                                <button type="button"
                                        @click="copyCreds()"
                                        class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 shadow-sm active:scale-95 shrink-0">
                                    <span class="material-symbols-outlined text-[15px]" x-text="copiedCreds ? 'check' : 'content_copy'">content_copy</span>
                                    <span x-show="!copiedCreds">{{ __('copy') }}</span>
                                    <span x-show="copiedCreds" x-cloak>{{ __('copied') }}</span>
                                </button>
                            </div>
                            <p class="text-[11px] sm:text-xs text-slate-300 leading-relaxed">
                                {{ __('digital_creds_instruction') }}
                            </p>
                            <div class="rounded-xl p-4 font-mono text-xs sm:text-sm font-semibold whitespace-pre-line select-all break-all shadow-inner leading-relaxed border"
                                 style="color: #4ade80 !important; background-color: #030712 !important; border-color: #1f2937 !important;"
                                 dir="ltr"
                                 x-ref="credsContent">{{ $digitalCredentials }}</div>
                        </div>
                    @else
                        <!-- Locked Credentials Card when Unverified -->
                        <div class="bg-slate-950 text-white rounded-2xl p-4 sm:p-5 border border-slate-800 space-y-2">
                            <div class="flex items-center gap-2 text-amber-400 font-bold text-xs sm:text-sm">
                                <span class="material-symbols-outlined text-[18px]">vpn_key</span>
                                <span>{{ __('credentials_ready_locked') }}</span>
                            </div>
                            <p class="text-[11px] sm:text-xs text-slate-400 leading-relaxed">
                                {{ __('unlock_credentials_hint') }}
                            </p>
                        </div>
                    @endif
                @endif

                <!-- Payment Status Section -->
                @if($order->isPhysical() || $order->payment_method === 'cod')
                    <!-- Physical COD Info Box -->
                    <div class="bg-emerald-50/80 rounded-2xl p-4 sm:p-5 border border-emerald-200 space-y-3">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-emerald-700 text-[28px]">local_shipping</span>
                            <div>
                                <h3 class="text-xs sm:text-sm font-bold text-emerald-950">{{ __('cod_title') }}</h3>
                                <span class="text-[11px] sm:text-xs text-emerald-800 font-semibold">{{ __('order_confirmed') }}</span>
                            </div>
                        </div>
                        <p class="text-xs text-emerald-900 leading-relaxed">
                            {{ __('cod_instruction') }}
                        </p>
                        <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-emerald-200 flex items-center justify-between">
                            <span class="text-xs text-gray-600 font-medium">{{ __('cod_amount_to_prepare') }}</span>
                            <span class="text-base sm:text-xl font-black text-emerald-600">{{ number_format($order->total_amount, 2) }} DT</span>
                        </div>
                    </div>
                @else
                    <!-- Digital / D17 Screenshot Upload Section (Matching Stitch Screen 4) -->
                    <div class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-200 space-y-4 shadow-xs"
                         x-data="{
                             copiedD17: false,
                             copyText(text) {
                                 if (!text) return;
                                 if (navigator.clipboard && window.isSecureContext) {
                                     navigator.clipboard.writeText(text).then(() => {
                                         this.copiedD17 = true;
                                         setTimeout(() => this.copiedD17 = false, 2500);
                                     }).catch(() => {
                                         this.fallbackCopy(text);
                                     });
                                 } else {
                                     this.fallbackCopy(text);
                                 }
                             },
                             fallbackCopy(text) {
                                 const ta = document.createElement('textarea');
                                 ta.value = text;
                                 ta.style.position = 'fixed';
                                 ta.style.left = '-9999px';
                                 ta.style.top = '-9999px';
                                 document.body.appendChild(ta);
                                 ta.focus();
                                 ta.select();
                                 try {
                                     document.execCommand('copy');
                                     this.copiedD17 = true;
                                     setTimeout(() => this.copiedD17 = false, 2500);
                                 } catch (err) {
                                     console.error('Copy failed', err);
                                 }
                                 document.body.removeChild(ta);
                             }
                         }">
                        <h3 class="text-xs sm:text-sm font-bold text-gray-900 flex items-center gap-2">
                            <span class="material-symbols-outlined text-emerald-600 text-[20px]">account_balance_wallet</span>
                            <span>{{ __('payment_proof') }}</span>
                        </h3>

                        @if($order->payment_status === 'failed')
                            <div class="p-3.5 sm:p-4 bg-red-50 border border-red-200 rounded-xl text-xs space-y-1.5">
                                <div class="flex items-center gap-2 text-red-700 font-bold">
                                    <span class="material-symbols-outlined text-[18px]">error</span>
                                    <span>{{ __('receipt_rejected_reupload') }}</span>
                                </div>
                            </div>
                        @endif

                        @if($isVerified && $receiptUrl)
                            <div class="relative overflow-hidden flex flex-col sm:flex-row items-center gap-3 sm:gap-4 bg-gradient-to-br from-slate-950 via-slate-900 to-emerald-950/40 text-white p-4 sm:p-5 rounded-2xl border border-emerald-500/40 shadow-lg group">
                                <!-- Ambient glow effect -->
                                <div class="absolute -right-8 -top-8 w-32 h-32 bg-emerald-500/20 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition duration-700"></div>

                                <div class="relative shrink-0">
                                    <img src="{{ $receiptUrl }}" alt="Reçu de paiement"
                                         class="w-20 h-20 sm:w-24 sm:h-24 object-cover rounded-xl border-2 border-emerald-500/60 shadow-md cursor-pointer hover:scale-105 transition duration-300 ring-4 ring-emerald-500/20"
                                         onclick="window.open(this.src, '_blank')">
                                    <div class="absolute -bottom-1 -right-1 bg-emerald-600 text-white w-6 h-6 rounded-full flex items-center justify-center shadow-md ring-2 ring-slate-900">
                                        <span class="material-symbols-outlined text-[14px]">check</span>
                                    </div>
                                </div>
                                <div class="text-xs space-y-1.5 text-center sm:text-left relative z-10">
                                    <span class="font-black text-emerald-400 flex items-center justify-center sm:justify-start gap-1.5 text-sm">
                                        <span class="material-symbols-outlined text-[18px]">verified</span>
                                        <span>{{ __('receipt_received') }}</span>
                                    </span>
                                    <p class="text-slate-300 text-[11px] sm:text-xs leading-relaxed max-w-md">{{ __('receipt_under_review') }}</p>
                                    <button type="button" onclick="window.open('{{ $receiptUrl }}', '_blank')"
                                            class="inline-flex items-center gap-1 text-[11px] text-emerald-300 hover:text-white font-bold transition pt-1">
                                        <span class="material-symbols-outlined text-[14px]">zoom_in</span>
                                        <span>{{ __('click_image_zoom') }}</span>
                                    </button>
                                </div>
                            </div>
                        @elseif(!$isVerified && $hasReceipt)
                            <div class="p-4 bg-slate-900 text-white rounded-2xl border border-slate-800 text-xs flex items-center gap-3">
                                <span class="material-symbols-outlined text-emerald-400 text-[22px]">shield</span>
                                <div>
                                    <span class="font-bold block text-emerald-300">{{ __('receipt_received') }}</span>
                                    <span class="text-slate-400 text-[11px]">{{ __('receipt_view_locked') }}</span>
                                </div>
                            </div>
                        @else
                            <div class="p-3.5 sm:p-5 bg-slate-50 rounded-2xl border border-gray-200 space-y-3.5"
                                 x-data="receiptUploader()">
                                <div class="flex items-start gap-2 text-xs text-gray-700">
                                    <span class="material-symbols-outlined text-amber-500 text-[18px] shrink-0 mt-0.5">info</span>
                                    <div>
                                        <span class="font-bold block text-gray-900">{{ __('no_receipt_yet') }}</span>
                                        <span class="text-[11px] sm:text-xs text-gray-500">{{ __('upload_receipt_instruction') }}</span>
                                    </div>
                                </div>

                                @if($paymentMethod && !empty($paymentMethod->account_number))
                                    <div class="bg-white p-3 rounded-xl border border-gray-200 flex items-center justify-between gap-2">
                                        <div>
                                            <span class="text-[10px] text-gray-400 block uppercase font-bold">{{ __('account_number_label') }}</span>
                                            <span class="font-mono font-bold text-emerald-600 text-sm sm:text-base tracking-wider">{{ $paymentMethod->account_number }}</span>
                                            @if($paymentMethod->account_name)
                                                <span class="text-[11px] text-gray-500">({{ $paymentMethod->account_name }})</span>
                                            @endif
                                        </div>
                                        <button type="button"
                                                @click="copyText('{{ addslashes($paymentMethod->account_number) }}')"
                                                class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0 active:scale-95 shadow-xs">
                                            <span class="material-symbols-outlined text-[15px]" x-text="copiedD17 ? 'check' : 'content_copy'">content_copy</span>
                                            <span x-show="!copiedD17">{{ __('copy') }}</span>
                                            <span x-show="copiedD17" x-cloak>{{ __('copied') }}</span>
                                        </button>
                                    </div>
                                @endif

                                <form action="{{ route('order.receipt.upload', $order->tracking_code) }}"
                                      method="POST"
                                      enctype="multipart/form-data"
                                      x-ref="receiptForm"
                                      @submit.prevent="submitReceipt()"
                                      class="space-y-3 pt-1">
                                    @csrf

                                    <!-- Native File Input always mounted in DOM -->
                                    <input type="file"
                                           id="receipt_file_input"
                                           name="payment_receipt"
                                           x-ref="fileInput"
                                           accept="image/*"
                                           class="sr-only"
                                           @change="handleFile($event)">

                                    <!-- Interactive Upload Box with Live Preview & Keyframe Animation -->
                                    <div class="relative">
                                        <!-- Dropzone View when no image selected -->
                                        <div x-show="!imagePreview"
                                             @click="$refs.fileInput.click()"
                                             role="button"
                                             tabindex="0"
                                             @keydown.enter="$refs.fileInput.click()"
                                             class="border-2 border-dashed border-gray-300 hover:border-emerald-500 hover:bg-emerald-50/40 rounded-2xl p-5 text-center cursor-pointer transition-all duration-300 block group active:scale-[0.99] select-none"
                                             :class="{ 'border-emerald-500 bg-emerald-50/50 ring-2 ring-emerald-500/20 scale-[1.01]': isDragging }"
                                             @dragover.prevent="isDragging = true"
                                             @dragleave.prevent="isDragging = false"
                                             @drop.prevent="isDragging = false; if ($event.dataTransfer.files.length) { $refs.fileInput.files = $event.dataTransfer.files; handleFile({ target: $refs.fileInput }); }">
                                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center mb-2 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition duration-300 shadow-xs">
                                                <span class="material-symbols-outlined text-[26px]">cloud_upload</span>
                                            </div>
                                            <p class="font-extrabold text-xs sm:text-sm text-gray-800">{{ __('upload_receipt_card_title') }}</p>
                                            <p class="text-[11px] text-gray-500 mt-0.5">{{ __('upload_receipt_hint') }}</p>
                                        </div>

                                        <!-- Animated Live Preview Box when image selected -->
                                        <div x-show="imagePreview"
                                             x-cloak
                                             x-transition:enter="transition ease-out duration-300"
                                             x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                             class="relative overflow-hidden rounded-2xl p-3.5 sm:p-4 bg-gradient-to-br from-slate-950 via-slate-900 to-emerald-950 text-white border-2 border-emerald-500 shadow-xl ring-4 ring-emerald-500/20 transition-all duration-300">
                                            <!-- Ambient pulsating glow effect -->
                                            <div class="absolute -right-10 -bottom-10 w-36 h-36 bg-emerald-500/25 rounded-full blur-2xl pointer-events-none animate-pulse"></div>

                                            <div class="flex items-center gap-3 sm:gap-4 relative z-10">
                                                <!-- Animated Preview Image -->
                                                <div class="relative shrink-0 w-20 h-20 sm:w-24 sm:h-24 rounded-xl overflow-hidden border-2 border-emerald-400 shadow-md group">
                                                    <img :src="imagePreview" alt="Aperçu reçu" class="w-full h-full object-cover transition duration-300 group-hover:scale-105">
                                                    <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                                        <span class="material-symbols-outlined text-white text-[20px]">visibility</span>
                                                    </div>
                                                </div>

                                                <!-- File Information & Actions -->
                                                <div class="flex-1 min-w-0 space-y-1.5">
                                                    <div class="inline-flex items-center gap-1.5 bg-emerald-500/20 text-emerald-300 px-2.5 py-0.5 rounded-full text-[10px] font-bold border border-emerald-400/30">
                                                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                                                        <span>{{ __('receipt_selected_ready') }}</span>
                                                    </div>

                                                    <p class="text-xs sm:text-sm font-bold text-white truncate" x-text="fileName"></p>
                                                    <p class="text-[10px] text-slate-400 font-mono" x-text="fileSize"></p>

                                                    <div class="pt-1 flex items-center gap-3">
                                                        <button type="button"
                                                                @click="clearFile(); $nextTick(() => $refs.fileInput.click());"
                                                                class="inline-flex items-center gap-1 text-[11px] text-emerald-300 hover:text-emerald-200 font-bold transition">
                                                            <span class="material-symbols-outlined text-[14px]">refresh</span>
                                                            <span>{{ __('change_image') }}</span>
                                                        </button>
                                                        <button type="button"
                                                                @click="clearFile()"
                                                                class="inline-flex items-center gap-1 text-[11px] text-red-400 hover:text-red-300 font-bold transition">
                                                            <span class="material-symbols-outlined text-[14px]">close</span>
                                                            <span>{{ __('cancel') }}</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Upload Error Alert -->
                                    <div x-show="uploadError"
                                         x-cloak
                                         class="p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                                        <span x-text="uploadError"></span>
                                    </div>

                                    <x-turnstile action="receipt-upload" />

                                    <button type="submit"
                                            :disabled="isUploading || !imagePreview"
                                            class="w-full sm:w-auto px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 disabled:bg-emerald-800 disabled:opacity-60 text-white font-bold text-xs rounded-xl shadow-xs transition-all duration-200 flex items-center justify-center gap-2 active:scale-95">
                                        <span x-show="!isUploading" class="material-symbols-outlined text-[18px]">upload</span>
                                        <svg x-show="isUploading" x-cloak class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span x-text="isUploading ? '{{ __('uploading') }}' : '{{ __('upload_receipt_btn') }}'"></span>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Order Details Summary -->
                <div class="border-t border-gray-200 pt-4 sm:pt-6 space-y-3">
                    <h3 class="text-xs sm:text-sm font-bold text-gray-900">{{ __('order_details') }}</h3>
                    
                    <div class="space-y-1.5">
                        @foreach($order->items as $item)
                            <div class="flex items-center justify-between text-xs sm:text-sm py-2 border-b border-gray-100">
                                <div class="min-w-0 mr-2">
                                    <span class="font-bold text-gray-900 block truncate">{{ $item->product_title }}</span>
                                    <span class="text-gray-400 block text-[11px]">{{ __('quantity') }} {{ $item->quantity }}</span>
                                </div>
                                <span class="font-bold text-emerald-600 whitespace-nowrap">{{ number_format($item->total, 2) }} DT</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="bg-slate-50 p-3 sm:p-4 rounded-xl space-y-1.5 text-xs">
                        <div class="flex justify-between text-gray-600">
                            <span>{{ __('customer') }}</span>
                            <span class="font-bold text-gray-900">{{ $order->customer_name }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>{{ __('phone') }}</span>
                            <span class="font-bold text-gray-900 font-mono">
                                {{ $isVerified ? $order->customer_phone : \Illuminate\Support\Str::mask($order->customer_phone, '•', 0, -3) }}
                            </span>
                        </div>
                        @if($order->wilaya)
                            <div class="flex justify-between text-gray-600">
                                <span>{{ __('delivery') }}</span>
                                <span class="font-bold text-gray-900">
                                    {{ $isVerified ? ($order->delegation ? $order->delegation . ', ' . $order->wilaya : $order->wilaya) : ($order->wilaya . ' (••••••••)') }}
                                </span>
                            </div>
                        @endif
                        <div class="flex justify-between text-gray-600">
                            <span>{{ __('payment_method') }} :</span>
                            <span class="font-bold text-gray-900 uppercase">{{ $order->payment_method }}</span>
                        </div>
                        @if($isVerified && !empty($order->custom_fields) && is_array($order->custom_fields))
                            @foreach($order->custom_fields as $cf)
                                <div class="flex justify-between text-gray-600">
                                    <span>{{ $cf['label'] ?? $cf['key'] }}</span>
                                    <span class="font-bold text-gray-900">{{ $cf['value'] ?? '' }}</span>
                                </div>
                            @endforeach
                        @endif
                        <div class="flex justify-between text-xs sm:text-sm font-extrabold text-gray-900 pt-2 border-t border-gray-200">
                            <span>{{ __('total_amount') }}</span>
                            <span class="text-emerald-600">{{ number_format($order->total_amount, 2) }} DT</span>
                        </div>
                    </div>
                </div>

                <!-- 1-Click WhatsApp Support Button for Customer (Stitch Style) -->
                <div class="bg-emerald-50/50 border border-emerald-200 rounded-2xl p-4 sm:p-6 text-center space-y-2.5">
                    <h4 class="text-xs sm:text-sm font-bold text-gray-900">{{ __('help_question') }}</h4>
                    <p class="text-[11px] sm:text-xs text-gray-600 max-w-md mx-auto leading-relaxed">
                        {{ __('wa_support_desc') }}
                    </p>

                    @php
                        $waMessage = "Bonjour, je vous contacte concernant ma commande *{$order->tracking_code}* ({$order->customer_name}).";
                    @endphp
                    <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode($waMessage) }}" target="_blank"
                       class="inline-flex items-center gap-2 px-5 sm:px-6 py-2.5 sm:py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-xl shadow-xs transition active:scale-95">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                        <span>{{ __('contact_support_wa') }}</span>
                    </a>
                </div>

            </div>
        </div>

        @if(empty($hasReceipt) || ($order && $order->payment_status === 'failed'))
        <!-- Dedicated JavaScript for Receipt Upload Component -->
        <script>
            function receiptUploader() {
                return {
                    imagePreview: null,
                    fileName: '',
                    fileSize: '',
                    isDragging: false,
                    isUploading: false,
                    uploadError: null,
                    inMemoryBlob: null,
                    handleFile(event) {
                        const file = event.target.files ? event.target.files[0] : null;
                        if (!file) return;
                        this.fileName = file.name;
                        this.fileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
                        this.uploadError = null;

                        // 1. Data URL for immediate responsive preview
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.imagePreview = e.target.result;
                        };
                        reader.readAsDataURL(file);

                        // 2. In-memory Blob: detaches file from disk to permanently prevent ERR_UPLOAD_FILE_CHANGED
                        const bufferReader = new FileReader();
                        bufferReader.onload = (e) => {
                            try {
                                this.inMemoryBlob = new Blob([e.target.result], { type: file.type || 'image/jpeg' });
                            } catch (err) {
                                this.inMemoryBlob = null;
                            }
                        };
                        bufferReader.readAsArrayBuffer(file);
                    },
                    clearFile() {
                        this.imagePreview = null;
                        this.fileName = '';
                        this.fileSize = '';
                        this.inMemoryBlob = null;
                        this.uploadError = null;
                        if (this.$refs.fileInput) {
                            this.$refs.fileInput.value = '';
                        }
                    },
                    async submitReceipt() {
                        if (!this.imagePreview) {
                            this.uploadError = 'Veuillez d\'abord sélectionner une image.';
                            return;
                        }

                        this.isUploading = true;
                        this.uploadError = null;

                        const formData = new FormData();
                        const csrfToken = document.querySelector('input[name="_token"]')?.value;
                        if (csrfToken) {
                            formData.append('_token', csrfToken);
                        }

                        // Use in-memory Blob to completely bypass Chromium disk checks
                        if (this.inMemoryBlob) {
                            formData.append('payment_receipt', this.inMemoryBlob, this.fileName || 'receipt.jpg');
                        } else if (this.$refs.fileInput && this.$refs.fileInput.files && this.$refs.fileInput.files[0]) {
                            formData.append('payment_receipt', this.$refs.fileInput.files[0]);
                        } else {
                            this.uploadError = 'Fichier introuvable. Veuillez sélectionner à nouveau votre reçu.';
                            this.isUploading = false;
                            return;
                        }

                        const turnstileEl = document.querySelector('[name="cf-turnstile-response"]');
                        if (turnstileEl && turnstileEl.value) {
                            formData.append('cf-turnstile-response', turnstileEl.value);
                        }

                        try {
                            const res = await fetch('{{ route('order.receipt.upload', $order->tracking_code) }}', {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                }
                            });

                            if (res.ok) {
                                window.location.reload();
                            } else {
                                const data = await res.json().catch(function() { return {}; });
                                this.uploadError = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'Erreur lors de l\'envoi du reçu.');
                                this.isUploading = false;
                            }
                        } catch (err) {
                            console.error('Fetch error:', err);
                            // Fallback to standard form submit if fetch network fails
                            if (this.$refs.receiptForm) {
                                this.$refs.receiptForm.submit();
                            } else {
                                this.uploadError = 'Erreur réseau. Veuillez réessayer ou vérifier votre connexion.';
                                this.isUploading = false;
                            }
                        }
                    }
                };
            }
        </script>
        @endif
    @endif

</div>
@endsection
