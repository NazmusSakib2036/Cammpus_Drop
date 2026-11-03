@extends('layouts.app')

@section('title', 'Manage Categories — Admin CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-violet-400 font-semibold hover:underline">&larr; Back to Command Center</a>
                <h1 class="text-2xl font-black font-display text-white mt-1">Merchandise Categories Management</h1>
                <p class="text-xs text-slate-400">Organize apparel, headwear, bags, and university collections.</p>
            </div>
        </div>

        @include('admin.nav', ['active' => 'categories'])

        @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold">
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs font-semibold">
            {{ session('error') }}
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left: Add New Category Form -->
            <div class="lg:col-span-4">
                <form action="{{ route('admin.categories.store') }}" method="POST" class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-4">
                    @csrf
                    <h3 class="font-bold text-white text-sm flex items-center gap-2">
                        <span>+ Add New Category</span>
                    </h3>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Category Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Esports Jerseys & Sportswear" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-violet-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Slug (Optional)</label>
                        <input type="text" name="slug" placeholder="e.g. jerseys-sportswear" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-violet-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Display Order</label>
                        <input type="number" name="display_order" value="1" min="0" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-violet-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Icon / Emoji</label>
                        <input type="text" name="icon" placeholder="🎽, 👕, 🧢, 👜" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-violet-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Description</label>
                        <textarea name="description" rows="2" placeholder="Brief category description..." class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-violet-500"></textarea>
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer pt-1">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-violet-600 bg-slate-900 border-slate-700">
                        <span class="text-xs font-semibold text-slate-300">Active & Visible in Navbar</span>
                    </label>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold transition shadow-lg shadow-violet-600/30">
                        Create Category
                    </button>
                </form>
            </div>

            <!-- Right: List Categories -->
            <div class="lg:col-span-8 glass-panel rounded-3xl border border-slate-800 overflow-hidden">
                <div class="p-4 border-b border-slate-800 bg-slate-900/60 flex items-center justify-between">
                    <h3 class="font-bold text-white text-sm">Active Categories ({{ $categories->count() }})</h3>
                    <span class="text-xs text-slate-400">Order by priority</span>
                </div>
                <div class="divide-y divide-slate-800/80">
                    @foreach($categories as $cat)
                    <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-900/40 transition">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl p-2 rounded-xl bg-slate-900 border border-slate-800">{{ $cat->icon ?? '🏷️' }}</span>
                            <div>
                                <div class="font-bold text-white text-sm flex items-center gap-2">
                                    <span>{{ $cat->name }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-violet-500/20 text-violet-300">
                                        {{ $cat->products_count }} Products
                                    </span>
                                </div>
                                <div class="text-[11px] text-slate-400 font-mono">{{ $cat->slug }} &bull; Order: {{ $cat->display_order }}</div>
                                @if($cat->description)
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $cat->description }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Delete category {{ $cat->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-950/50 hover:bg-rose-900 text-rose-300 text-xs font-bold transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

