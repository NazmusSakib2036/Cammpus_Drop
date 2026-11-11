@extends('layouts.admin')

@section('title', 'Fabrics & Material Specs — Admin CampusDrop')
@section('page-title', 'Fabrics & Materials')

@section('content')
<div class="space-y-6" x-data="{
    showAddModal: false,
    editModal: false,
    editAction: '',
    editForm: { product_id: '', name: '', gsm: '', additional_cost: 0, description: '', eco_certified: true },
    openEdit(fab, actionUrl) {
        this.editAction = actionUrl;
        this.editForm = {
            product_id: fab.product_id,
            name: fab.name,
            gsm: fab.gsm ?? '',
            additional_cost: fab.additional_cost ?? 0,
            description: fab.description ?? '',
            eco_certified: Boolean(fab.eco_certified)
        };
        this.editModal = true;
    }
}">

    <!-- Page Header with Top-Right "+ Add Fabric" CTA -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">Fabrics & Material Specifications</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Manage GSM fabric weights, breathability grades, OEKO-TEX eco certification, and surcharges across products.</p>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <button type="button" @click="showAddModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Add Fabric</span>
            </button>
        </div>
    </div>

    <!-- Full-Width Fabrics Table Card -->
    <div class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">

        <!-- Filter & Search Bar -->
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-sm font-display font-bold text-slate-900 dark:text-white">Configured Fabrics</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 font-mono">
                    {{ $fabrics->total() }}
                </span>
            </div>

            <form action="{{ route('admin.fabrics') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <select name="product_id" onchange="this.form.submit()"
                        class="px-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold focus:outline-none focus:border-violet-500">
                    <option value="">All Products</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}" {{ request('product_id') == $prod->id ? 'selected' : '' }}>
                            {{ $prod->name }}
                        </option>
                    @endforeach
                </select>

                <div class="relative w-full sm:w-56">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search fabric name..."
                           class="w-full pl-8 pr-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs placeholder:text-slate-400 focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                @if(request('search') || request('product_id'))
                    <a href="{{ route('admin.fabrics') }}" class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs font-semibold transition">Clear</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3.5 px-5">Fabric Grade & Description</th>
                        <th class="py-3.5 px-4">Assigned Product</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Weight (GSM)</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Certification</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Price Addon</th>
                        <th class="py-3.5 px-5 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @forelse($fabrics as $fab)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35 transition-colors">
                        <td class="py-3.5 px-5">
                            <div class="font-bold text-slate-900 dark:text-white text-sm">{{ $fab->name }}</div>
                            @if($fab->description)
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 max-w-md">{{ $fab->description }}</p>
                            @endif
                        </td>

                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200 dark:bg-cyan-500/15 dark:text-cyan-300 dark:border-cyan-500/30">
                                {{ $fab->product->name ?? 'Universal' }}
                            </span>
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($fab->gsm)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md font-mono font-bold text-[11px] bg-violet-50 text-violet-700 border border-violet-200 dark:bg-violet-500/15 dark:text-violet-300 dark:border-violet-500/30">
                                    {{ $fab->gsm }} GSM
                                </span>
                            @else
                                <span class="text-slate-400 dark:text-slate-500">—</span>
                            @endif
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($fab->eco_certified)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30">
                                    <span>🌿</span>
                                    <span>OEKO-TEX ECO</span>
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700">
                                    Standard
                                </span>
                            @endif
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($fab->additional_cost > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md font-bold text-[11px] bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30">
                                    +৳{{ number_format($fab->additional_cost) }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md font-bold text-[11px] bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30">
                                    Included
                                </span>
                            @endif
                        </td>

                        <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-1.5">
                            <button type="button"
                                    @click='openEdit(@json($fab), "{{ route('admin.fabrics.update', $fab->id) }}")'
                                    class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 text-xs font-semibold transition cursor-pointer">
                                Edit
                            </button>

                            <form action="{{ route('admin.fabrics.destroy', $fab->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Remove fabric {{ addslashes($fab->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 dark:bg-rose-500/10 dark:hover:bg-rose-500/20 dark:text-rose-400 dark:border-rose-500/25 text-xs font-bold transition cursor-pointer">
                                    Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-16 px-4 text-center">
                            <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-2xl mb-3">🧵</div>
                            <div class="font-bold text-slate-800 dark:text-slate-200 text-sm">No fabric specifications found</div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Click "+ Add Fabric" above to attach a material option.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($fabrics->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
            {{ $fabrics->links() }}
        </div>
        @endif
    </div>

    <!-- Add Fabric Modal -->
    <div x-show="showAddModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-md w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl" @click.outside="showAddModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Add Fabric Specification</h3>
                <button type="button" @click="showAddModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">&times;</button>
            </div>

            <form action="{{ route('admin.fabrics.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Apply to Product *</label>
                    <select name="product_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }} ({{ strtoupper($prod->default_model_type) }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Fabric Grade Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Dri-Fit Diamond Mesh or 320 GSM French Terry"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">GSM Weight</label>
                        <input type="number" name="gsm" placeholder="180, 280, 340" min="50" max="1000"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Cost Addon (BDT)</label>
                        <input type="number" step="0.01" name="additional_cost" value="0.00" min="0" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Material Description</label>
                    <textarea name="description" rows="2" placeholder="Explain texture, breathability, sweat absorption, yarn type..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15"></textarea>
                </div>

                <label class="flex items-center gap-2 cursor-pointer pt-1">
                    <input type="checkbox" name="eco_certified" value="1" checked class="w-4 h-4 rounded text-violet-600 border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900">
                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">Eco-Friendly & OEKO-TEX Certified</span>
                </label>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="showAddModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-xs transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer">
                        Save Fabric
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Fabric Modal -->
    <div x-show="editModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-md w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl" @click.outside="editModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Edit Fabric Specification</h3>
                <button type="button" @click="editModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">&times;</button>
            </div>

            <form :action="editAction" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Assigned Product *</label>
                    <select name="product_id" x-model="editForm.product_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }} ({{ strtoupper($prod->default_model_type) }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Fabric Grade Name *</label>
                    <input type="text" name="name" x-model="editForm.name" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">GSM Weight</label>
                        <input type="number" name="gsm" x-model="editForm.gsm" min="50" max="1000"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Cost Addon (BDT)</label>
                        <input type="number" step="0.01" name="additional_cost" x-model="editForm.additional_cost" min="0" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Material Description</label>
                    <textarea name="description" rows="2" x-model="editForm.description"
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15"></textarea>
                </div>

                <label class="flex items-center gap-2 cursor-pointer pt-1">
                    <input type="checkbox" name="eco_certified" value="1" x-model="editForm.eco_certified" class="w-4 h-4 rounded text-violet-600 border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900">
                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">Eco-Friendly & OEKO-TEX Certified</span>
                </label>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-xs transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer">
                        Update Fabric
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
