@props([
    'size' => 'md',
    'subtitle' => 'Customize Cloth Store',
    'showText' => true,
    'badge' => null,
])

@php
    $dimClass = match ($size) {
        'sm' => 'w-7 h-7',
        'lg' => 'w-11 h-11',
        'xl' => 'w-14 h-14',
        default => 'w-9 h-9',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <div class="{{ $dimClass }} rounded-full bg-black overflow-hidden ring-2 ring-amber-500/80 shadow-md shadow-amber-500/15 shrink-0 transition-transform duration-200 group-hover:scale-105">
        <img src="{{ asset('images/logo-icon.jpg') }}" alt="CampusDrop Logo" class="w-full h-full object-cover scale-[1.06]">
    </div>
    @if($showText)
        <div class="leading-none">
            <div class="flex items-center gap-1.5">
                <span class="font-display font-black tracking-tight {{ $size === 'sm' ? 'text-sm' : ($size === 'lg' ? 'text-xl' : 'text-base') }} text-slate-900 dark:text-white">
                    Campus<span class="text-amber-500">Drop</span>
                </span>
                @if($badge)
                    <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.5 rounded-md bg-violet-100 text-violet-700 border border-violet-200 dark:bg-violet-500/20 dark:text-violet-300 dark:border-violet-500/30">
                        {{ $badge }}
                    </span>
                @endif
            </div>
            @if($subtitle)
                <div class="text-[9px] font-bold uppercase tracking-widest text-slate-500 dark:text-slate-400 mt-0.5">
                    {{ $subtitle }}
                </div>
            @endif
        </div>
    @endif
</div>
