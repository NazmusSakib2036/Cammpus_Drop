@extends('layouts.app')

@section('title', 'Post New Product Demo — Admin CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <div class="flex items-center justify-between pb-2">
            <div>
                <a href="{{ route('admin.products') }}" class="text-xs text-violet-400 font-semibold hover:underline">&larr; Back to Products Catalog</a>
                <h1 class="text-2xl font-black font-display text-white mt-1">Post New Merchandise Product / Demo</h1>
                <p class="text-xs text-slate-400">Add apparel, headwear, or accessories with customizer model presets.</p>
            </div>
        </div>

        @include('admin.nav', ['active' => 'products'])

        @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs space-y-1">
            <div class="font-bold">Please correct the following errors:</div>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Product Name -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Product Title *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Northern Varsity Cyber Jersey 2026" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:outline-none focus:border-violet-500 transition">
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Category *</label>
                    <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:outline-none focus:border-violet-500 transition">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Base Price (BDT) -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Base Retail Price (BDT) *</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">৳</span>
                        <input type="number" step="0.01" name="base_price" value="{{ old('base_price', '650') }}" required class="w-full pl-8 pr-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:outline-none focus:border-violet-500 transition">
                    </div>
                </div>

                <!-- Customizer Silhouette / Model Type -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Customizer Model Silhouette *</label>
                    <select name="default_model_type" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:outline-none focus:border-violet-500 transition">
                        <option value="jersey" {{ old('default_model_type') == 'jersey' ? 'selected' : '' }}>🎽 Esports / Sports Jersey (Apex Raglan)</option>
                        <option value="hoodie" {{ old('default_model_type') == 'hoodie' ? 'selected' : '' }}>🧥 Heavyweight Streetwear Hoodie</option>
                        <option value="tshirt" {{ old('default_model_type') == 'tshirt' ? 'selected' : '' }}>👕 Boxy-Fit Heavy Cotton T-Shirt</option>
                        <option value="cap" {{ old('default_model_type') == 'cap' ? 'selected' : '' }}>🧢 6-Panel Structured Snapback Cap</option>
                        <option value="tote" {{ old('default_model_type') == 'tote' ? 'selected' : '' }}>👜 Minimalist Canvas Tote Bag</option>
                    </select>
                </div>

                <!-- Minimum Bulk Order MOQ -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Minimum Bulk Batch MOQ *</label>
                    <input type="number" name="min_bulk_quantity" value="{{ old('min_bulk_quantity', '10') }}" min="1" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:outline-none focus:border-violet-500 transition">
                </div>

                <!-- Custom URL Slug -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">URL Slug (Optional)</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" placeholder="Auto-generated from title if blank" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:outline-none focus:border-violet-500 transition">
                </div>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Product Description & Specifications</label>
                <textarea name="description" rows="3" placeholder="Explain the cut, stitch quality, printing compatibility, and campus vibe..." class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:outline-none focus:border-violet-500 transition">{{ old('description') }}</textarea>
            </div>

            <!-- Demo Image Upload or URL -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-4 rounded-2xl bg-slate-900/60 border border-slate-800">
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Featured / Demo Image (Upload)</label>
                    <input type="file" name="featured_image_file" accept="image/png,image/jpeg,image/webp" class="w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-violet-600 file:text-white hover:file:bg-violet-500 cursor-pointer">
                    <p class="text-[10px] text-slate-500 mt-1">PNG, JPG, WEBP up to 10MB.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Or Direct Image URL</label>
                    <input type="url" name="featured_image" value="{{ old('featured_image') }}" placeholder="https://images.unsplash.com/..." class="w-full px-4 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs focus:outline-none focus:border-violet-500">
                </div>
            </div>

            <!-- Toggles -->
            <div class="flex flex-wrap gap-6 pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_customizable" value="1" {{ old('is_customizable', '1') == '1' ? 'checked' : '' }} class="w-4 h-4 rounded text-violet-600 focus:ring-violet-500 bg-slate-900 border-slate-700">
                    <span class="text-xs font-semibold text-slate-300">Enable 2D & 3D Interactive Customizer</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }} class="w-4 h-4 rounded text-violet-600 focus:ring-violet-500 bg-slate-900 border-slate-700">
                    <span class="text-xs font-semibold text-slate-300">Publish Directly to Live Marketplace</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
                <a href="{{ route('admin.products') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-xs transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs shadow-lg shadow-violet-600/30 transition">
                    Publish Merchandise Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

