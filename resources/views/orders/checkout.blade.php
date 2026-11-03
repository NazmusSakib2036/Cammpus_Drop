@extends('layouts.app')

@section('title', 'Complete Your Order — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-12" x-data="checkoutApp()">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-violet-400">Order Finalization</span>
            <h1 class="text-3xl font-black font-display text-white mt-1">
                Checkout & Production Dispatch
            </h1>
        </div>

        <form action="{{ route('orders.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            @csrf

            <!-- Hidden Inputs for Product / Customization -->
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="size" value="{{ $selectedSize }}">
            <input type="hidden" name="color" value="{{ $selectedColor }}">
            <input type="hidden" name="quantity" value="{{ $quantity }}">
            @if($customization)
                <input type="hidden" name="customization_id" value="{{ $customization->id }}">
            @endif
            @if($design)
                <input type="hidden" name="design_id" value="{{ $design->id }}">
            @endif

            <!-- Left Form: Shipping Details & Payment Option -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Delivery Address -->
                <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-4">
                    <h3 class="font-bold text-white text-base">Campus Delivery Address</h3>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Recipient Full Name</label>
                        <input type="text" name="full_name" required value="{{ old('full_name', $user->name) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Phone Number</label>
                            <input type="text" name="phone" required value="{{ old('phone', $user->phone ?? '+8801700000000') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">University Campus</label>
                            <input type="text" name="university" value="{{ $user->university?->name ?? 'Dhaka University / BUET' }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Hall / Hostel / Street Address</label>
                            <input type="text" name="hall_or_hostel" required placeholder="e.g. Shahidullah Hall Room 312 or Block C" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">City</label>
                            <input type="text" name="city" required value="Dhaka" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Special Delivery Instructions (Optional)</label>
                        <textarea name="notes" rows="2" placeholder="e.g. Call before delivery, deliver after 4 PM..." class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:border-violet-500 focus:outline-none"></textarea>
                    </div>
                </div>

                <!-- Payment Provider Options -->
                <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-4">
                    <h3 class="font-bold text-white text-base">Select Payment Method</h3>
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <label class="p-4 rounded-2xl bg-slate-900 border border-slate-700 cursor-pointer flex flex-col justify-between hover:border-violet-500 transition">
                            <div class="flex items-center justify-between">
                                <span class="font-black text-pink-400 text-sm">bKash</span>
                                <input type="radio" name="payment_method" value="bkash" checked class="text-violet-600">
                            </div>
                            <span class="text-slate-400 text-[10px] mt-2">Instant Merchant Verification</span>
                        </label>

                        <label class="p-4 rounded-2xl bg-slate-900 border border-slate-700 cursor-pointer flex flex-col justify-between hover:border-violet-500 transition">
                            <div class="flex items-center justify-between">
                                <span class="font-black text-orange-400 text-sm">Nagad</span>
                                <input type="radio" name="payment_method" value="nagad" class="text-violet-600">
                            </div>
                            <span class="text-slate-400 text-[10px] mt-2">Secure Mobile Banking</span>
                        </label>

                        <label class="p-4 rounded-2xl bg-slate-900 border border-slate-700 cursor-pointer flex flex-col justify-between hover:border-violet-500 transition">
                            <div class="flex items-center justify-between">
                                <span class="font-black text-blue-400 text-sm">SSLCommerz</span>
                                <input type="radio" name="payment_method" value="sslcommerz" class="text-violet-600">
                            </div>
                            <span class="text-slate-400 text-[10px] mt-2">Visa / Mastercard / Net Banking</span>
                        </label>

                        <label class="p-4 rounded-2xl bg-slate-900 border border-slate-700 cursor-pointer flex flex-col justify-between hover:border-violet-500 transition">
                            <div class="flex items-center justify-between">
                                <span class="font-black text-emerald-400 text-sm">Cash on Delivery</span>
                                <input type="radio" name="payment_method" value="cod" class="text-violet-600">
                            </div>
                            <span class="text-slate-400 text-[10px] mt-2">Pay upon Campus Delivery</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary & Coupon -->
            <div class="lg:col-span-5 space-y-6">
                <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6 sticky top-28 shadow-2xl">
                    <h3 class="font-bold text-white text-base">Order Summary</h3>

                    <!-- Product item summary -->
                    <div class="flex items-center gap-4 pb-4 border-b border-slate-800">
                        <div class="w-16 h-16 rounded-2xl overflow-hidden bg-slate-900 shrink-0 border border-slate-700">
                            <img src="{{ $customization?->preview_front ?? $product->featured_image }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-white text-xs line-clamp-1">{{ $customization?->title ?? $product->name }}</h4>
                            <div class="text-[11px] text-slate-400 mt-0.5">
                                Size: <strong class="text-white">{{ $selectedSize }}</strong> &bull; Color: <strong class="text-white">{{ $selectedColor }}</strong>
                                @if(!empty($selectedFabric))
                                    &bull; Fabric: <strong class="text-cyan-300">{{ $selectedFabric }}</strong>
                                @endif
                            </div>
                            <div class="text-[11px] text-cyan-400 font-bold mt-0.5">
                                {{ $quantity }} &times; BDT {{ number_format($product->base_price) }}
                            </div>
                        </div>
                    </div>

                    <!-- Coupon Code Input -->
                    <div class="space-y-1">
                        <label class="block text-[11px] font-semibold text-slate-400">Promotional Coupon</label>
                        <div class="flex gap-2">
                            <input type="text" name="coupon_code" x-model="couponCode" placeholder="e.g. CAMPUS10" class="flex-1 px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs uppercase focus:border-violet-500 focus:outline-none">
                        </div>
                        <span class="text-[10px] text-slate-500">Available: CAMPUS10 (10% off), FREESHIP (Save ৳60)</span>
                    </div>

                    <!-- Price Calculations -->
                    <div class="space-y-2 text-xs pt-2 border-t border-slate-800">
                        <div class="flex items-center justify-between text-slate-400">
                            <span>Subtotal:</span>
                            <span class="font-bold text-white">BDT {{ number_format($product->base_price * $quantity, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-400">
                            <span>Campus Delivery:</span>
                            <span class="font-bold text-white">BDT {{ $quantity > 20 ? '120.00' : '60.00' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-400">
                            <span>Estimated Total:</span>
                            <span class="text-xl font-black text-cyan-300">BDT {{ number_format(($product->base_price * $quantity) + ($quantity > 20 ? 120 : 60), 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-violet-600 via-purple-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 font-bold text-white text-sm shadow-xl shadow-violet-600/30 transition duration-200">
                        Confirm Order & Proceed &rarr;
                    </button>
                </div>
            </div>

        </form>

    </div>
</div>

@push('scripts')
<script>
function checkoutApp() {
    return {
        couponCode: 'CAMPUS10',
    };
}
</script>
@endpush
@endsection

