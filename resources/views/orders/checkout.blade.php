@extends('layouts.app')

@section('title', 'Complete Your Order — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-8 sm:py-12 transition-colors duration-200" x-data="checkoutApp({
    unitPrice: {{ $unitPrice }},
    quantity: {{ $quantity }},
    shippingCampus: {{ $shippingCampus }},
    shippingInside: {{ $shippingInside }},
    shippingOutside: {{ $shippingOutside }},
    freeShippingEnabled: {{ $freeShippingEnabled ? 'true' : 'false' }},
    freeShippingThreshold: {{ $freeShippingThreshold }},
    validateCouponUrl: '{{ route('orders.validate-coupon') }}',
    csrfToken: '{{ csrf_token() }}'
})">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-200 dark:border-slate-800/80 pb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-violet-500 animate-pulse"></span>
                    Order Finalization
                </span>
                <h1 class="text-2xl sm:text-3xl font-black font-display text-slate-900 dark:text-white mt-1">
                    Checkout & Production Dispatch
                </h1>
            </div>
            <div class="text-xs text-slate-400 flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 font-semibold flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                    Direct Production Queue
                </span>
            </div>
        </div>

        <form action="{{ route('orders.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            @csrf

            <!-- Hidden Inputs for Product / Customization -->
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="size" value="{{ $selectedSize }}">
            <input type="hidden" name="color" value="{{ $selectedColor }}">
            <input type="hidden" name="quantity" value="{{ $quantity }}">
            <input type="hidden" name="delivery_zone" :value="deliveryZone">
            <input type="hidden" name="payment_method" value="cod">

            @if($customization)
                <input type="hidden" name="customization_id" value="{{ $customization->id }}">
            @endif
            @if($design)
                <input type="hidden" name="design_id" value="{{ $design->id }}">
            @endif

            <!-- Left Form: Shipping Details & Payment Option -->
            <div class="lg:col-span-7 space-y-6">

                <!-- 1. Delivery Area Selector -->
                <div class="glass-panel p-6 sm:p-7 rounded-3xl border border-slate-800 space-y-4 shadow-xl">
                    <div class="flex items-center justify-between border-b border-slate-800/80 pb-3">
                        <div>
                            <h3 class="font-bold text-white text-base flex items-center gap-2">
                                <span class="text-lg">📍</span> Select Delivery Area
                            </h3>
                            <p class="text-xs text-slate-400 mt-0.5">Delivery fee is managed directly by admin based on your destination</p>
                        </div>
                        <template x-if="isFreeShipping">
                            <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 font-bold text-[11px] animate-pulse">
                                Free Delivery Unlocked
                            </span>
                        </template>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <!-- Option 1: Campus Delivery -->
                        <label @click="setDeliveryZone('campus')"
                               :class="deliveryZone === 'campus' ? 'border-violet-500 bg-violet-950/20 ring-1 ring-violet-500/50' : 'border-slate-800 bg-slate-900/60 hover:border-slate-700'"
                               class="p-4 rounded-2xl border cursor-pointer flex flex-col justify-between transition-all duration-200">
                            <div class="flex items-start justify-between gap-2">
                                <div class="w-8 h-8 rounded-xl bg-violet-600/15 border border-violet-500/30 flex items-center justify-center text-violet-300 text-sm shrink-0">
                                    🎓
                                </div>
                                <span class="text-xs font-black font-mono" :class="isFreeShipping ? 'text-emerald-400 font-bold' : 'text-violet-300'">
                                    <span x-show="isFreeShipping">FREE</span>
                                    <span x-show="!isFreeShipping">৳<span x-text="shippingCampus.toFixed(2)"></span></span>
                                </span>
                            </div>
                            <div class="mt-3">
                                <span class="block font-bold text-white text-xs">Campus Delivery</span>
                                <span class="block text-[11px] text-slate-400 mt-0.5">Inside Dhaka Campus / Hall</span>
                            </div>
                        </label>

                        <!-- Option 2: Inside Dhaka -->
                        <label @click="setDeliveryZone('inside_dhaka')"
                               :class="deliveryZone === 'inside_dhaka' ? 'border-violet-500 bg-violet-950/20 ring-1 ring-violet-500/50' : 'border-slate-800 bg-slate-900/60 hover:border-slate-700'"
                               class="p-4 rounded-2xl border cursor-pointer flex flex-col justify-between transition-all duration-200">
                            <div class="flex items-start justify-between gap-2">
                                <div class="w-8 h-8 rounded-xl bg-indigo-600/15 border border-indigo-500/30 flex items-center justify-center text-indigo-300 text-sm shrink-0">
                                    🏠
                                </div>
                                <span class="text-xs font-black font-mono" :class="isFreeShipping ? 'text-emerald-400 font-bold' : 'text-indigo-300'">
                                    <span x-show="isFreeShipping">FREE</span>
                                    <span x-show="!isFreeShipping">৳<span x-text="shippingInside.toFixed(2)"></span></span>
                                </span>
                            </div>
                            <div class="mt-3">
                                <span class="block font-bold text-white text-xs">Inside Dhaka</span>
                                <span class="block text-[11px] text-slate-400 mt-0.5">Home / Hostel Delivery</span>
                            </div>
                        </label>

                        <!-- Option 3: Outside Dhaka -->
                        <label @click="setDeliveryZone('outside_dhaka')"
                               :class="deliveryZone === 'outside_dhaka' ? 'border-violet-500 bg-violet-950/20 ring-1 ring-violet-500/50' : 'border-slate-800 bg-slate-900/60 hover:border-slate-700'"
                               class="p-4 rounded-2xl border cursor-pointer flex flex-col justify-between transition-all duration-200">
                            <div class="flex items-start justify-between gap-2">
                                <div class="w-8 h-8 rounded-xl bg-cyan-600/15 border border-cyan-500/30 flex items-center justify-center text-cyan-300 text-sm shrink-0">
                                    🚚
                                </div>
                                <span class="text-xs font-black font-mono" :class="isFreeShipping ? 'text-emerald-400 font-bold' : 'text-cyan-300'">
                                    <span x-show="isFreeShipping">FREE</span>
                                    <span x-show="!isFreeShipping">৳<span x-text="shippingOutside.toFixed(2)"></span></span>
                                </span>
                            </div>
                            <div class="mt-3">
                                <span class="block font-bold text-white text-xs">Outside Dhaka</span>
                                <span class="block text-[11px] text-slate-400 mt-0.5">All 64 Districts Courier</span>
                            </div>
                        </label>
                    </div>

                    <!-- Free shipping helper banner if active -->
                    <template x-if="isFreeShipping">
                        <div class="p-3 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs flex items-center gap-2">
                            <span>🎉</span>
                            <span><strong>Free Delivery Applied:</strong> You qualify for 100% free delivery on this order!</span>
                        </div>
                    </template>
                </div>

                <!-- 2. Delivery Address -->
                <div class="glass-panel p-6 sm:p-7 rounded-3xl border border-slate-800 space-y-4 shadow-xl">
                    <h3 class="font-bold text-white text-base flex items-center gap-2">
                        <span class="text-lg">📦</span> Recipient & Dispatch Address
                    </h3>

                    <!-- Recipient Name (Cleaned of Role Name) -->
                    <div>
                        @php
                            $cleanName = trim(preg_replace('/\s*\([^)]*\)/', '', $user->name));
                            $userRole = str_replace('_', ' ', $user->role ?? 'Customer');
                        @endphp
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Recipient Full Name</label>
                        <input type="text" name="full_name" required value="{{ old('full_name', $cleanName) }}" placeholder="e.g. Farhan Kabir" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none transition">
                        
                        <!-- Account Role displayed in read-only paragraph tag (not in input field, not clickable) -->
                        <p class="text-[11px] text-slate-400 mt-1.5 flex items-center gap-1.5 select-none pointer-events-none">
                            <span class="inline-block w-2 h-2 rounded-full bg-violet-400"></span>
                            <span>Account Role:</span>
                            <span class="px-2 py-0.5 rounded-md bg-violet-500/15 border border-violet-500/30 text-violet-300 font-bold uppercase tracking-wider text-[10px]">
                                {{ $userRole }}
                            </span>
                            <span class="text-slate-500 text-[10px] ml-1">(Verified Account)</span>
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Phone Number</label>
                            <input type="text" name="phone" required value="{{ old('phone', $user->phone ?? '+8801700000000') }}" placeholder="+88017XXXXXXXX" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">University Campus</label>
                            <input type="text" name="university" value="{{ old('university', $user->university?->name ?? 'Northern University Bangladesh (NUB)') }}" placeholder="e.g. NUB, DU, BUET, NSU" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Hall / Hostel / Street Address</label>
                            <input type="text" name="hall_or_hostel" required placeholder="e.g. Shahidullah Hall Room 312 or House 45, Road 7" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">City / District</label>
                            <input type="text" name="city" required x-model="city" placeholder="e.g. Dhaka" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Special Delivery Instructions (Optional)</label>
                        <textarea name="notes" rows="2" placeholder="e.g. Call before delivery, deliver after 4 PM, leave at reception..." class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:border-violet-500 focus:outline-none transition"></textarea>
                    </div>
                </div>

                <!-- 3. Payment Method Options (Cash on Delivery Default, Others Coming Soon) -->
                <div class="glass-panel p-6 sm:p-7 rounded-3xl border border-slate-800 space-y-4 shadow-xl">
                    <div class="flex items-center justify-between border-b border-slate-800/80 pb-3">
                        <div>
                            <h3 class="font-bold text-white text-base flex items-center gap-2">
                                <span class="text-lg">💳</span> Select Payment Method
                            </h3>
                            <p class="text-xs text-slate-400 mt-0.5">Cash on Delivery is active. Online gateways are launching soon.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        
                        <!-- 1. Cash on Delivery (ACTIVE & AUTO-SELECTED) -->
                        <div class="p-4 rounded-2xl bg-emerald-950/20 border-2 border-emerald-500/80 ring-1 ring-emerald-500/40 relative shadow-lg shadow-emerald-500/5 transition">
                            <div class="flex items-center justify-between">
                                <span class="font-black text-emerald-400 text-sm flex items-center gap-1.5">
                                    <span>💵</span> Cash on Delivery
                                </span>
                                <span class="w-5 h-5 rounded-full bg-emerald-500 flex items-center justify-center text-slate-950 text-xs font-black">
                                    ✓
                                </span>
                            </div>
                            <span class="text-slate-300 text-[11px] block mt-2 font-medium">
                                Pay securely upon campus delivery or courier receipt
                            </span>
                            <div class="mt-2.5 flex items-center gap-1.5 text-[10px] text-emerald-400 font-bold uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                                Active & Recommended
                            </div>
                        </div>

                        <!-- 2. bKash (COMING SOON) -->
                        <div @click="showComingSoon('bKash')" 
                             class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800 opacity-60 hover:opacity-90 hover:border-pink-500/40 cursor-pointer flex flex-col justify-between transition group">
                            <div class="flex items-center justify-between">
                                <span class="font-black text-pink-400 text-sm">bKash</span>
                                <span class="px-2 py-0.5 rounded-full bg-pink-500/10 border border-pink-500/30 text-pink-300 font-bold text-[10px] uppercase tracking-wider">
                                    Coming Soon
                                </span>
                            </div>
                            <span class="text-slate-400 text-[10px] mt-2">Instant Merchant Verification</span>
                            <span class="text-pink-400/80 text-[10px] font-semibold mt-1 group-hover:underline">Click for details &rarr;</span>
                        </div>

                        <!-- 3. Nagad (COMING SOON) -->
                        <div @click="showComingSoon('Nagad')" 
                             class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800 opacity-60 hover:opacity-90 hover:border-orange-500/40 cursor-pointer flex flex-col justify-between transition group">
                            <div class="flex items-center justify-between">
                                <span class="font-black text-orange-400 text-sm">Nagad</span>
                                <span class="px-2 py-0.5 rounded-full bg-orange-500/10 border border-orange-500/30 text-orange-300 font-bold text-[10px] uppercase tracking-wider">
                                    Coming Soon
                                </span>
                            </div>
                            <span class="text-slate-400 text-[10px] mt-2">Secure Mobile Banking</span>
                            <span class="text-orange-400/80 text-[10px] font-semibold mt-1 group-hover:underline">Click for details &rarr;</span>
                        </div>

                        <!-- 4. SSLCommerz (COMING SOON) -->
                        <div @click="showComingSoon('SSLCommerz (Cards & Net Banking)')" 
                             class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800 opacity-60 hover:opacity-90 hover:border-blue-500/40 cursor-pointer flex flex-col justify-between transition group">
                            <div class="flex items-center justify-between">
                                <span class="font-black text-blue-400 text-sm">SSLCommerz</span>
                                <span class="px-2 py-0.5 rounded-full bg-blue-500/10 border border-blue-500/30 text-blue-300 font-bold text-[10px] uppercase tracking-wider">
                                    Coming Soon
                                </span>
                            </div>
                            <span class="text-slate-400 text-[10px] mt-2">Visa / Mastercard / AMEX / Net Banking</span>
                            <span class="text-blue-400/80 text-[10px] font-semibold mt-1 group-hover:underline">Click for details &rarr;</span>
                        </div>

                    </div>

                    <!-- Payment Notice -->
                    <div class="p-3 rounded-xl bg-slate-900/50 border border-slate-800 text-[11px] text-slate-400 flex items-center gap-2">
                        <span class="text-emerald-400 text-sm">🛡️</span>
                        <span>Zero upfront risk. Check your custom apparel upon delivery before paying.</span>
                    </div>
                </div>

            </div>

            <!-- Right Column: Order Summary & Coupon -->
            <div class="lg:col-span-5 space-y-6">
                <div class="glass-panel p-6 sm:p-7 rounded-3xl border border-slate-800 space-y-6 sticky top-28 shadow-2xl">
                    <h3 class="font-bold text-white text-base flex items-center justify-between">
                        <span>Order Summary</span>
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-violet-600/20 text-violet-300 border border-violet-500/30 font-semibold font-mono">
                            {{ $quantity }} {{ $quantity > 1 ? 'Items' : 'Item' }}
                        </span>
                    </h3>

                    <!-- Product item summary with live custom front artwork preview -->
                    @php
                        $previewUrl = $customization?->preview_front_url 
                            ?? ($customization?->preview_front ? (request()->getBaseUrl() . '/' . ltrim($customization->preview_front, '/')) : null)
                            ?? $product->featured_image_url 
                            ?? $product->featured_image;
                    @endphp
                    <div class="flex items-center gap-4 pb-4 border-b border-slate-800/80">
                        <!-- Live Front Photo Thumbnail -->
                        <div class="w-20 h-20 rounded-2xl overflow-hidden bg-slate-900 shrink-0 border-2 border-violet-500/40 shadow-lg shadow-violet-500/10 relative group">
                            <img src="{{ $previewUrl }}" 
                                 alt="Custom Front Design" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                 onerror="this.onerror=null; this.src='{{ $product->featured_image_url ?? $product->featured_image ?? 'https://placehold.co/400x400/0f172a/6366f1?text=Merch+Preview' }}';">
                            <div class="absolute bottom-0 inset-x-0 bg-slate-950/80 backdrop-blur-xs py-0.5 text-center text-[9px] text-violet-300 font-bold uppercase tracking-wider">
                                Front Art
                            </div>
                        </div>

                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-white text-sm truncate">{{ $customization?->title ?? $product->name }}</h4>
                            <div class="text-[11px] text-slate-400 mt-1 flex flex-wrap items-center gap-x-2 gap-y-1">
                                <span>Size: <strong class="text-white">{{ $selectedSize }}</strong></span>
                                <span>&bull;</span>
                                <span class="flex items-center gap-1">
                                    Color: 
                                    <span class="inline-block w-2.5 h-2.5 rounded-full border border-slate-600" style="background-color: {{ \App\Services\ColorConverter::resolveHex($selectedColor) }}"></span>
                                    <strong class="text-white font-mono">{{ \App\Services\ColorConverter::formatCmyk($selectedColor) }}</strong>
                                    <span class="text-[10px] text-slate-400 font-mono">({{ \App\Services\ColorConverter::resolveHex($selectedColor) }})</span>
                                </span>
                            </div>
                            @if(!empty($selectedFabric))
                                <div class="text-[10px] text-cyan-300 font-medium mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-cyan-950/40 border border-cyan-800/40">
                                    <span>🧵</span> {{ $selectedFabric }}
                                </div>
                            @endif
                            <div class="text-xs text-cyan-400 font-bold mt-1.5 font-mono">
                                {{ $quantity }} &times; BDT {{ number_format($unitPrice, 2) }}
                            </div>
                        </div>
                    </div>

                    <!-- Promotional Coupon (Input Empty by default, Codes Hidden from Public) -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-300">
                            Promotional Coupon Code
                        </label>
                        <div class="flex gap-2">
                            <input type="text" 
                                   name="coupon_code" 
                                   x-model="couponCode" 
                                   @keydown.enter.prevent="applyCoupon()"
                                   :disabled="couponApplied"
                                   placeholder="Enter coupon code (if you have one)" 
                                   class="flex-1 px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs uppercase font-mono tracking-wider focus:border-violet-500 focus:outline-none disabled:opacity-50 transition">
                            
                            <template x-if="!couponApplied">
                                <button type="button" 
                                        @click="applyCoupon()" 
                                        :disabled="loadingCoupon || !couponCode.trim()"
                                        class="px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 disabled:opacity-40 text-white font-bold text-xs shadow-md shadow-violet-600/30 transition flex items-center gap-1.5">
                                    <span x-show="loadingCoupon" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                                    <span>Apply</span>
                                </button>
                            </template>

                            <template x-if="couponApplied">
                                <button type="button" 
                                        @click="removeCoupon()" 
                                        class="px-3.5 py-2.5 rounded-xl bg-rose-950/60 hover:bg-rose-900 text-rose-300 font-bold text-xs border border-rose-800/40 transition">
                                    Remove
                                </button>
                            </template>
                        </div>

                        <!-- Inline feedback for coupon without revealing available codes -->
                        <div x-show="couponMessage" 
                             x-text="couponMessage" 
                             :class="couponApplied ? 'text-emerald-400 bg-emerald-500/10 border-emerald-500/30' : 'text-rose-400 bg-rose-500/10 border-rose-500/30'"
                             class="text-xs p-2.5 rounded-xl border font-medium mt-1">
                        </div>
                    </div>

                    <!-- Price Calculations Breakdown -->
                    <div class="space-y-2.5 text-xs pt-3 border-t border-slate-800/80">
                        <div class="flex items-center justify-between text-slate-400">
                            <span>Subtotal ({{ $quantity }} items):</span>
                            <span class="font-bold text-white font-mono">BDT <span x-text="subtotal.toFixed(2)"></span></span>
                        </div>

                        <!-- Coupon discount row if applied -->
                        <div x-show="discount > 0" class="flex items-center justify-between text-emerald-400 font-semibold">
                            <span class="flex items-center gap-1">
                                <span>🏷️</span> Coupon Discount:
                            </span>
                            <span class="font-mono font-bold">-BDT <span x-text="discount.toFixed(2)"></span></span>
                        </div>

                        <!-- Delivery Charge row -->
                        <div class="flex items-center justify-between text-slate-400">
                            <span class="flex items-center gap-1">
                                <span>🚚</span> Delivery Charge:
                                <span class="text-[10px] text-slate-500" x-text="'(' + zoneLabel + ')'"></span>
                            </span>
                            <span class="font-mono font-bold" :class="effectiveDeliveryFee === 0 ? 'text-emerald-400' : 'text-white'">
                                <span x-show="effectiveDeliveryFee === 0">FREE</span>
                                <span x-show="effectiveDeliveryFee > 0">BDT <span x-text="effectiveDeliveryFee.toFixed(2)"></span></span>
                            </span>
                        </div>

                        <!-- Total Row -->
                        <div class="flex items-center justify-between pt-3 border-t border-slate-800/80">
                            <div>
                                <span class="text-xs font-bold text-white block">Estimated Total:</span>
                                <span class="text-[10px] text-slate-400">VAT Included &bull; Pay on Delivery</span>
                            </div>
                            <span class="text-2xl font-black text-cyan-300 font-mono tracking-tight">
                                BDT <span x-text="total.toFixed(2)"></span>
                            </span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-4 rounded-2xl bg-gradient-to-r from-violet-600 via-indigo-600 to-cyan-500 hover:from-violet-500 hover:to-cyan-400 font-black text-white text-sm shadow-xl shadow-violet-600/30 transition transform hover:-translate-y-0.5 active:translate-y-0">
                        Confirm Order & Proceed &rarr;
                    </button>

                    <p class="text-center text-[10px] text-slate-500">
                        By placing this order, you agree to CampusDrop production & delivery terms.
                    </p>
                </div>
            </div>

        </form>

    </div>
</div>

@push('scripts')
<script>
function checkoutApp(config) {
    return {
        unitPrice: config.unitPrice || 0,
        quantity: config.quantity || 1,
        shippingCampus: config.shippingCampus || 50,
        shippingInside: config.shippingInside || 75,
        shippingOutside: config.shippingOutside || 150,
        freeShippingEnabled: config.freeShippingEnabled || false,
        freeShippingThreshold: config.freeShippingThreshold || 3000,
        validateCouponUrl: config.validateCouponUrl,
        csrfToken: config.csrfToken,

        city: 'Dhaka',
        deliveryZone: 'campus',
        couponCode: '', // Empty by default as requested
        couponApplied: false,
        couponMessage: '',
        discount: 0,
        loadingCoupon: false,

        get subtotal() {
            return this.unitPrice * this.quantity;
        },

        get isFreeShipping() {
            return this.freeShippingEnabled || (this.subtotal >= this.freeShippingThreshold);
        },

        get effectiveDeliveryFee() {
            if (this.isFreeShipping) return 0;
            if (this.deliveryZone === 'campus') return this.shippingCampus;
            if (this.deliveryZone === 'outside_dhaka') return this.shippingOutside;
            return this.shippingInside;
        },

        get zoneLabel() {
            if (this.deliveryZone === 'campus') return 'Campus Delivery';
            if (this.deliveryZone === 'outside_dhaka') return 'Outside Dhaka';
            return 'Inside Dhaka';
        },

        get total() {
            const raw = this.subtotal - this.discount + this.effectiveDeliveryFee;
            return Math.max(0, raw);
        },

        setDeliveryZone(zone) {
            this.deliveryZone = zone;
        },

        showComingSoon(provider) {
            if (window.showToast) {
                window.showToast('info', `${provider} online gateway integration is coming soon! Please proceed with Cash on Delivery.`);
            } else {
                alert(`${provider} payment gateway is coming soon! Currently Cash on Delivery is active for campus orders.`);
            }
        },

        async applyCoupon() {
            const code = this.couponCode.trim();
            if (!code) {
                this.couponMessage = 'Please enter a coupon code.';
                return;
            }

            this.loadingCoupon = true;
            this.couponMessage = '';

            try {
                const response = await fetch(this.validateCouponUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        code: code,
                        subtotal: this.subtotal
                    })
                });

                const data = await response.json();

                if (response.ok && data.valid) {
                    this.couponApplied = true;
                    this.discount = data.discount || 0;
                    this.couponMessage = data.message || 'Coupon applied successfully!';
                    if (window.showToast) {
                        window.showToast('success', this.couponMessage);
                    }
                } else {
                    this.couponApplied = false;
                    this.discount = 0;
                    this.couponMessage = data.message || 'Invalid or expired coupon code.';
                    if (window.showToast) {
                        window.showToast('error', this.couponMessage);
                    }
                }
            } catch (err) {
                this.couponMessage = 'Could not validate coupon. Please check connection.';
            } finally {
                this.loadingCoupon = false;
            }
        },

        removeCoupon() {
            this.couponCode = '';
            this.couponApplied = false;
            this.discount = 0;
            this.couponMessage = '';
        }
    };
}
</script>
@endpush
@endsection
