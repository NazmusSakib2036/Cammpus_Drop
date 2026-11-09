@extends('layouts.app')

@section('title', 'My 3D Saved Customizations — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="flex items-center justify-between pb-6 border-b border-slate-800">
            <div>
                <h1 class="text-2xl font-black font-display text-white">My Saved 3D Customizations</h1>
                <p class="text-xs text-slate-400 mt-1">Review, re-edit, or order your personalized merchandise.</p>
            </div>
            <a href="{{ route('customizer.studio') }}" class="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs transition">
                + Launch 3D Studio
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($customizations as $cust)
            <div class="glass-card rounded-2xl p-4 border border-slate-800 space-y-3 flex flex-col justify-between">
                <div>
                    <div class="aspect-square rounded-xl bg-slate-900 overflow-hidden mb-3">
                        <img src="{{ $cust->preview_front_url ?? ($cust->preview_front ? (request()->getBaseUrl() . '/' . ltrim($cust->preview_front, '/')) : ($cust->product->featured_image_url ?? $cust->product->featured_image)) }}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='{{ $cust->product->featured_image_url ?? $cust->product->featured_image }}';">
                    </div>
                    <span class="text-[10px] text-violet-400 uppercase font-bold">{{ $cust->product->name }}</span>
                    <h4 class="font-bold text-white text-sm truncate">{{ $cust->title }}</h4>
                    <div class="text-[11px] text-slate-500 mt-1">Saved {{ $cust->created_at->diffForHumans() }}</div>
                </div>

                <div class="grid grid-cols-2 gap-2 pt-2">
                    <a href="{{ route('customizer.studio') }}?product_id={{ $cust->product_id }}" class="py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold text-xs text-center transition">
                        Re-Edit
                    </a>
                    <a href="{{ route('checkout') }}?customization_id={{ $cust->id }}" class="py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs text-center transition">
                        Order &rarr;
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full glass-panel p-12 text-center rounded-3xl text-sm text-slate-500">
                You haven't saved any 3D customizations yet.
            </div>
            @endforelse
        </div>

        <div class="pt-6">
            {{ $customizations->links() }}
        </div>
    </div>
</div>
@endsection

