@extends('layouts.admin')

@section('title', 'Categories Management — Admin CampusDrop')
@section('page-title', 'Product Categories')

@php
    if (!function_exists('renderCategoryIcon')) {
        function renderCategoryIcon($icon) {
            if (empty($icon)) {
                return '<svg class="w-4 h-4 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>';
            }
            $icon = trim($icon);

            // If it's an emoji (short multibyte string, not ASCII letters/slug)
            if (mb_strlen($icon, 'UTF-8') <= 3 && !preg_match('/^[a-zA-Z0-9_\-]+$/', $icon)) {
                return '<span class="text-xl leading-none select-none">' . e($icon) . '</span>';
            }

            // Normalize text identifiers
            $slug = strtolower(str_replace(['bi-', 'fa-', 'icon-'], '', $icon));

            if (in_array($slug, ['shield-check', 'shield', 'verified'])) {
                return '<svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>';
            }
            if (in_array($slug, ['sparkles', 'sparkle', 'magic', 'ai'])) {
                return '<svg class="w-5 h-5 text-amber-500 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>';
            }
            if (in_array($slug, ['shirt', 'tshirt', 'tee', 't-shirt'])) {
                return '<span class="text-xl">👕</span>';
            }
            if (in_array($slug, ['hoodie', 'jacket', 'fleece'])) {
                return '<span class="text-xl">🧥</span>';
            }
            if (in_array($slug, ['jersey', 'sports', 'raglan'])) {
                return '<span class="text-xl">🎽</span>';
            }
            if (in_array($slug, ['cap', 'hat', 'snapback'])) {
                return '<span class="text-xl">🧢</span>';
            }
            if (in_array($slug, ['bag', 'tote', 'backpack'])) {
                return '<span class="text-xl">👜</span>';
            }
            if (in_array($slug, ['trophy', 'cup', 'winner'])) {
                return '<svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>';
            }
            if (in_array($slug, ['palette', 'art', 'custom'])) {
                return '<svg class="w-5 h-5 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4 4 4 0 014-4c1.1 0 2.1.4 2.8 1.2l6.4-6.4a2 2 0 112.8 2.8l-6.4 6.4c.8.7 1.2 1.7 1.2 2.8a4 4 0 01-4 4z" /></svg>';
            }

            // Fallback default tag
            return '<svg class="w-4 h-4 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>';
        }
    }
@endphp

@section('content')
<div class="space-y-6" x-data="{
    showAddModal: false,
    editModal: false,
    editAction: '',
    addIcon: '👕',
    editForm: {
        name: '',
        slug: '',
        display_order: 1,
        icon: '',
        description: '',
        is_active: true
    },
    openEdit(cat, updateUrl) {
        this.editAction = updateUrl;
        this.editForm = {
            name: cat.name,
            slug: cat.slug,
            display_order: cat.display_order ?? 1,
            icon: cat.icon ?? '',
            description: cat.description ?? '',
            is_active: Boolean(cat.is_active)
        };
        this.editModal = true;
    }
}">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">Product Categories</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Organize merchandise types, taxonomy priorities, and visual icons for the storefront catalog.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" @click="showAddModal = true" class="px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer flex items-center gap-2">
                <span>+ Add Category</span>
            </button>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-sm font-display font-bold text-slate-900 dark:text-white">Storefront Taxonomy</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 font-mono">
                    {{ method_exists($categories, 'total') ? $categories->total() : $categories->count() }} Categories
                </span>
            </div>

            <form action="{{ route('admin.categories') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search category name..."
                       class="px-3.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs placeholder:text-slate-400 focus:outline-none focus:border-violet-500">
                @if(request('search'))
                    <a href="{{ route('admin.categories') }}" class="px-2.5 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-semibold">Clear</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3.5 px-5">Category</th>
                        <th class="py-3.5 px-4">Slug</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Priority Order</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Catalog Count</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Visibility</th>
                        <th class="py-3.5 px-5 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @forelse($categories as $cat)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35 transition-colors">
                        <td class="py-3.5 px-5">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700/80 flex items-center justify-center shrink-0">
                                    {!! renderCategoryIcon($cat->icon) !!}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900 dark:text-white text-sm">{{ $cat->name }}</div>
                                    @if($cat->description)
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate max-w-[300px] mt-0.5">{{ $cat->description }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td class="py-3.5 px-4 font-mono text-[11px] text-slate-600 dark:text-slate-400 whitespace-nowrap">
                            {{ $cat->slug }}
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-mono font-semibold text-[11px] border border-slate-200 dark:border-slate-700">
                                #{{ $cat->display_order ?? 0 }}
                            </span>
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-violet-50 text-violet-700 border border-violet-200 dark:bg-violet-500/15 dark:text-violet-300 dark:border-violet-500/30">
                                {{ $cat->products_count }} Products
                            </span>
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($cat->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    ACTIVE
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700">
                                    HIDDEN
                                </span>
                            @endif
                        </td>

                        <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-1.5">
                            <button type="button" @click='openEdit(@json($cat), "{{ route('admin.categories.update', $cat->id) }}")'
                                    class="px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 dark:bg-indigo-500/10 dark:hover:bg-indigo-500/20 dark:text-indigo-300 dark:border-indigo-500/30 font-bold text-xs transition cursor-pointer">
                                Edit
                            </button>

                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Permanently delete category \'{{ addslashes($cat->name) }}\'? Catalog products in this category may be unlinked.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 dark:bg-rose-500/10 dark:hover:bg-rose-500/20 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-500/30 transition cursor-pointer" title="Delete Category">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-16 px-4 text-center text-slate-500 dark:text-slate-400">
                            No product categories found. Create your first category above.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($categories, 'hasPages') && $categories->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
            {{ $categories->links() }}
        </div>
        @endif
    </div>

    <!-- 1. ADD CATEGORY MODAL -->
    <div x-show="showAddModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-md w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl" @click.outside="showAddModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Add New Category</h3>
                <button type="button" @click="showAddModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">&times;</button>
            </div>

            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Category Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Esports Jerseys & Sportswear"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Slug (Optional)</label>
                        <input type="text" name="slug" placeholder="jerseys-sportswear"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Display Order</label>
                        <input type="number" name="display_order" value="1" min="0"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    </div>
                </div>

                <!-- 1-Click Icon / Emoji Selector with Live Preview -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Visual Icon / Symbol</label>
                        <span class="text-[10px] text-slate-400">1-click preset or custom</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="text" name="icon" x-model="addIcon" placeholder="👕, 🧥, 🎽, 🧢, bi-shield-check"
                               class="flex-1 px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-lg shrink-0">
                            <span x-text="addIcon || '🏷️'"></span>
                        </div>
                    </div>
                    <!-- Quick Palettes -->
                    <div class="flex flex-wrap gap-1 pt-1">
                        <button type="button" @click="addIcon = '👕'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">👕 Tee</button>
                        <button type="button" @click="addIcon = '🧥'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🧥 Hoodie</button>
                        <button type="button" @click="addIcon = '🎽'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🎽 Jersey</button>
                        <button type="button" @click="addIcon = '🧢'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🧢 Cap</button>
                        <button type="button" @click="addIcon = '👜'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">👜 Tote</button>
                        <button type="button" @click="addIcon = '🎒'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🎒 Bag</button>
                        <button type="button" @click="addIcon = 'bi-shield-check'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🛡️ Shield</button>
                        <button type="button" @click="addIcon = 'sparkles'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">✨ Sparkles</button>
                        <button type="button" @click="addIcon = '🏆'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🏆 Clubs</button>
                        <button type="button" @click="addIcon = '🎨'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🎨 Studio</button>
                        <button type="button" @click="addIcon = '🧵'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🧵 Fabrics</button>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Description</label>
                    <textarea name="description" rows="2" placeholder="Brief category overview..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15"></textarea>
                </div>

                <label class="flex items-center gap-2 cursor-pointer pt-1">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-violet-600 border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900">
                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">Active & Visible on Storefront</span>
                </label>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="showAddModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-xs transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer">
                        Create Category
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. EDIT CATEGORY MODAL -->
    <div x-show="editModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-md w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl" @click.outside="editModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Edit Category</h3>
                <button type="button" @click="editModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">&times;</button>
            </div>

            <form :action="editAction" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Category Name *</label>
                    <input type="text" name="name" x-model="editForm.name" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Slug *</label>
                        <input type="text" name="slug" x-model="editForm.slug" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Display Order</label>
                        <input type="number" name="display_order" x-model="editForm.display_order" min="0"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    </div>
                </div>

                <!-- 1-Click Icon / Emoji Selector with Live Preview -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Visual Icon / Symbol</label>
                        <span class="text-[10px] text-slate-400">1-click preset or custom</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="text" name="icon" x-model="editForm.icon" placeholder="👕, 🧥, 🎽, 🧢, bi-shield-check"
                               class="flex-1 px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-lg shrink-0">
                            <span x-text="editForm.icon || '🏷️'"></span>
                        </div>
                    </div>
                    <!-- Quick Palettes -->
                    <div class="flex flex-wrap gap-1 pt-1">
                        <button type="button" @click="editForm.icon = '👕'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">👕 Tee</button>
                        <button type="button" @click="editForm.icon = '🧥'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🧥 Hoodie</button>
                        <button type="button" @click="editForm.icon = '🎽'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🎽 Jersey</button>
                        <button type="button" @click="editForm.icon = '🧢'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🧢 Cap</button>
                        <button type="button" @click="editForm.icon = '👜'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">👜 Tote</button>
                        <button type="button" @click="editForm.icon = '🎒'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🎒 Bag</button>
                        <button type="button" @click="editForm.icon = 'bi-shield-check'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🛡️ Shield</button>
                        <button type="button" @click="editForm.icon = 'sparkles'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">✨ Sparkles</button>
                        <button type="button" @click="editForm.icon = '🏆'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🏆 Clubs</button>
                        <button type="button" @click="editForm.icon = '🎨'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🎨 Studio</button>
                        <button type="button" @click="editForm.icon = '🧵'" class="px-2 py-0.5 rounded-lg text-xs bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition">🧵 Fabrics</button>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Description</label>
                    <textarea name="description" rows="2" x-model="editForm.description"
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15"></textarea>
                </div>

                <label class="flex items-center gap-2 cursor-pointer pt-1">
                    <input type="checkbox" name="is_active" value="1" x-model="editForm.is_active" class="w-4 h-4 rounded text-violet-600 border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900">
                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">Active & Visible on Storefront</span>
                </label>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-xs transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection