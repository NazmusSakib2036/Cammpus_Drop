<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->order_number }} — CampusDrop</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: black !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 font-sans p-6 sm:p-12">
    
    <div class="max-w-4xl mx-auto bg-white p-8 sm:p-12 rounded-3xl shadow-xl border border-slate-200">
        <!-- Print Trigger Bar -->
        <div class="no-print flex justify-end gap-3 mb-8">
            <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-violet-600 text-white font-bold text-xs shadow-md">
                🖨️ Print / Save as PDF
            </button>
        </div>

        <!-- Header -->
        <div class="flex items-start justify-between pb-8 border-b border-slate-200">
            <div class="flex items-center gap-3.5">
                <div class="w-14 h-14 rounded-full bg-black overflow-hidden ring-2 ring-amber-500/80 shadow-md shrink-0">
                    <img src="{{ asset('images/logo-icon.jpg') }}" alt="CampusDrop" class="w-full h-full object-cover scale-[1.06]">
                </div>
                <div>
                    <h1 class="text-3xl font-black font-['Space_Grotesk'] text-slate-900 tracking-tight">
                        Campus<span class="text-amber-500">Drop</span>
                    </h1>
                    <p class="text-xs text-slate-500 mt-0.5 font-semibold uppercase tracking-wider">Customize Cloth Store</p>
                    <p class="text-xs text-slate-500">Dhaka, Bangladesh &bull; contact@campusdrop.com</p>
                </div>
            </div>
            <div class="text-right">
                <span class="text-xs uppercase font-bold text-slate-400">Tax Invoice</span>
                <div class="text-xl font-bold font-mono text-slate-900">{{ $order->order_number }}</div>
                <div class="text-xs text-slate-500 mt-1">Date: {{ $order->created_at->format('M d, Y') }}</div>
            </div>
        </div>

        <!-- Customer & Order Details -->
        <div class="grid grid-cols-2 gap-8 py-8 border-b border-slate-200 text-xs">
            <div>
                <h4 class="font-bold text-slate-400 uppercase tracking-wider mb-2">Billed & Delivered To:</h4>
                <div class="font-bold text-slate-900 text-sm">{{ $order->shipping_address['full_name'] ?? $order->user->name }}</div>
                <div class="text-slate-600">{{ $order->shipping_address['university'] ?? '' }}</div>
                <div class="text-slate-600">{{ $order->shipping_address['hall_or_hostel'] ?? '' }}</div>
                <div class="text-slate-600">{{ $order->shipping_address['city'] ?? 'Dhaka' }}</div>
                <div class="text-slate-600 mt-1">Phone: {{ $order->shipping_address['phone'] ?? '' }}</div>
            </div>
            <div class="text-right">
                <h4 class="font-bold text-slate-400 uppercase tracking-wider mb-2">Payment Info:</h4>
                <div class="text-slate-600">Method: <strong class="text-slate-900 uppercase">{{ $order->payment_method ?? 'COD' }}</strong></div>
                <div class="text-slate-600">Status: <strong class="text-emerald-600 uppercase">{{ $order->payment_status }}</strong></div>
                @if($order->trx_id)
                <div class="text-slate-600 font-mono text-[11px] mt-1">Trx: {{ $order->trx_id }}</div>
                @endif
            </div>
        </div>

        <!-- Line Items Table -->
        <div class="py-6">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 uppercase font-semibold text-[10px]">
                        <th class="pb-3">Item Description</th>
                        <th class="pb-3">Specs</th>
                        <th class="pb-3 text-center">Qty</th>
                        <th class="pb-3 text-right">Unit Price</th>
                        <th class="pb-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($order->items as $it)
                    <tr>
                        <td class="py-3 font-bold text-slate-900">
                            {{ $it->display_title }}
                            @if($it->display_title !== $it->product->name)
                                <div class="text-[10px] text-slate-500 font-normal">{{ $it->product->name }}</div>
                            @endif
                        </td>
                        <td class="py-3 text-slate-600">
                            {{ $it->size }} / {{ $it->color }}
                            @if($it->fabric_name)
                                <div class="text-[10px] text-indigo-600 font-medium">🧵 {{ $it->fabric_name }}</div>
                            @endif
                        </td>
                        <td class="py-3 text-center font-bold">{{ $it->quantity }}</td>
                        <td class="py-3 text-right">BDT {{ number_format($it->unit_price, 2) }}</td>
                        <td class="py-3 text-right font-bold text-slate-900">BDT {{ number_format($it->total_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals & QR -->
        <div class="flex items-end justify-between pt-6 border-t border-slate-200">
            <div class="flex items-center gap-4">
                <img src="{{ $order->qr_code_url }}" alt="QR Code" class="w-20 h-20 border border-slate-200 rounded-xl p-1">
                <div class="text-[11px] text-slate-500 max-w-xs">
                    Scan with any smartphone camera to verify garment authentication & order history.
                </div>
            </div>

            <div class="w-64 space-y-2 text-xs">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal:</span>
                    <span>BDT {{ number_format($order->subtotal, 2) }}</span>
                </div>
                @if($order->discount > 0)
                <div class="flex justify-between text-emerald-600">
                    <span>Discount:</span>
                    <span>- BDT {{ number_format($order->discount, 2) }}</span>
                </div>
                @endif
                <div class="flex justify-between text-slate-600">
                    <span>Delivery:</span>
                    <span>BDT {{ number_format($order->shipping_fee, 2) }}</span>
                </div>
                <div class="flex justify-between font-black text-slate-900 text-base pt-2 border-t border-slate-200">
                    <span>Grand Total:</span>
                    <span>BDT {{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Footer terms -->
        <div class="mt-12 pt-6 border-t border-slate-200 text-center text-[10px] text-slate-400">
            Thank you for being part of the CampusDrop community. All merchandise is crafted in accordance with verified apparel standards.
        </div>
    </div>

</body>
</html>

