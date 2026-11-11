@extends('layouts.admin')

@section('title', 'Edit ' . $product->name . ' — Admin CampusDrop')
@section('page-title', 'Edit Product')

@section('content')
<div class="space-y-6 max-w-4xl">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.products') }}" class="inline-flex items-center gap-1 text-xs font-bold text-violet-600 dark:text-violet-400 hover:underline">&larr; Back to Products Catalog</a>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white mt-1.5">Edit Product: {{ $product->name }}</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Update pricing, model silhouette, batch MOQ, or active visibility.</p>
        </div>
        <div class="shrink-0">
            <a href="{{ route('editor.index', ['product_id' => $product->id]) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 dark:bg-indigo-500/15 dark:hover:bg-indigo-500/25 dark:text-indigo-300 dark:border-indigo-500/30 text-xs font-bold transition">
                <span>Test in 2D Studio ↗</span>
            </a>
        </div>
    </div>

    @if($errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-300 text-xs space-y-1">
        <div class="font-bold">Please resolve the following validation errors:</div>
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
          class="bg-white dark:bg-[#111827] p-6 sm:p-8 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Product Title *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Category *</label>
                <select name="category_id" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Base Retail Price (BDT) *</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">৳</span>
                    <input type="number" step="0.01" name="base_price" value="{{ old('base_price', $product->base_price) }}" required
                           class="w-full pl-8 pr-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Customizer Silhouette *</label>
                <select name="default_model_type" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    <option value="jersey" {{ old('default_model_type', $product->default_model_type) == 'jersey' ? 'selected' : '' }}>🎽 Esports / Sports Jersey (Apex Raglan)</option>
                    <option value="hoodie" {{ old('default_model_type', $product->default_model_type) == 'hoodie' ? 'selected' : '' }}>🧥 Heavyweight Streetwear Hoodie</option>
                    <option value="tshirt" {{ old('default_model_type', $product->default_model_type) == 'tshirt' ? 'selected' : '' }}>👕 Boxy-Fit Heavy Cotton T-Shirt</option>
                    <option value="cap" {{ old('default_model_type', $product->default_model_type) == 'cap' ? 'selected' : '' }}>🧢 6-Panel Structured Snapback Cap</option>
                    <option value="tote" {{ old('default_model_type', $product->default_model_type) == 'tote' ? 'selected' : '' }}>👜 Minimalist Canvas Tote Bag</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Minimum Bulk Batch MOQ *</label>
                <input type="number" name="min_bulk_quantity" value="{{ old('min_bulk_quantity', $product->min_bulk_quantity) }}" min="1" required
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">URL Slug *</label>
                <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm font-mono focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
            </div>
        </div>

        <div>
            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Description & Specifications</label>
            <textarea name="description" rows="3"
                      class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 p-4 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Replace Image File</label>
                <input type="file" name="featured_image_file" accept="image/png,image/jpeg,image/webp"
                       class="w-full text-xs text-slate-600 dark:text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-violet-600 file:text-white hover:file:bg-violet-500 cursor-pointer">
                @if($product->featured_image)
                    <div class="mt-2.5 flex items-center gap-2.5">
                        <img src="{{ $product->featured_image }}" alt="" class="w-10 h-10 rounded-lg object-cover border border-slate-200 dark:border-slate-700">
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Current image preview</span>
                    </div>
                @endif
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Or Direct Image URL</label>
                <input type="url" name="featured_image" value="{{ old('featured_image', $product->featured_image) }}"
                       class="w-full px-3.5 py-2 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500">
            </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-1">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_customizable" value="1" {{ old('is_customizable', $product->is_customizable) ? 'checked' : '' }}
                       class="w-4 h-4 rounded text-violet-600 border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900">
                <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">Enable 2D & 3D Interactive Studio</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                       class="w-4 h-4 rounded text-violet-600 border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900">
                <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">Live on Storefront</span>
            </label>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">
            <a href="{{ route('admin.products') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-xs transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer">
                Save Changes
            </button>
        </div>
    </form>

</div>
@endsection
