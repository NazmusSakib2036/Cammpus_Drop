@extends('layouts.app')

@section('title', 'Sign In — CampusDrop')

@section('content')
<div class="min-h-[calc(100vh-180px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative">
    <!-- Ambient Background Glow -->
    <div class="absolute w-96 h-96 bg-violet-600/10 rounded-full blur-3xl pointer-events-none top-1/4 left-1/4"></div>
    <div class="absolute w-96 h-96 bg-cyan-600/10 rounded-full blur-3xl pointer-events-none bottom-1/4 right-1/4"></div>

    <div class="max-w-md w-full space-y-8 glass-panel p-8 sm:p-10 rounded-3xl relative z-10 border border-slate-800/80 shadow-2xl">
        <div class="text-center">
            <div class="inline-flex p-3 rounded-2xl bg-violet-500/10 border border-violet-500/20 text-violet-400 mb-3">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
            </div>
            <h2 class="text-2xl font-black tracking-tight text-white font-display">
                Welcome Back to CampusDrop
            </h2>
            <p class="mt-1 text-xs text-slate-400">
                Sign in to manage your 3D merchandise, club drops & orders.
            </p>
        </div>

        <!-- 1-Click Role Logins for Evaluation -->
        <div class="p-3.5 rounded-2xl bg-slate-900/80 border border-slate-800">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2 text-center">
                ⚡ 1-Click Test Accounts:
            </div>
            <div class="grid grid-cols-3 gap-1.5 text-[11px] font-semibold text-center">
                <a href="{{ route('demo.switch-role', 'super_admin') }}" class="p-1.5 rounded-lg bg-violet-950/60 hover:bg-violet-900 border border-violet-800/60 text-violet-300">
                    👑 Admin
                </a>
                <a href="{{ route('demo.switch-role', 'club_rep') }}" class="p-1.5 rounded-lg bg-indigo-950/60 hover:bg-indigo-900 border border-indigo-800/60 text-indigo-300">
                    🎓 Club Rep
                </a>
                <a href="{{ route('demo.switch-role', 'supplier') }}" class="p-1.5 rounded-lg bg-cyan-950/60 hover:bg-cyan-900 border border-cyan-800/60 text-cyan-300">
                    🏭 Supplier
                </a>
                <a href="{{ route('demo.switch-role', 'designer') }}" class="p-1.5 rounded-lg bg-pink-950/60 hover:bg-pink-900 border border-pink-800/60 text-pink-300">
                    🎨 Designer
                </a>
                <a href="{{ route('demo.switch-role', 'customer') }}" class="p-1.5 rounded-lg bg-emerald-950/60 hover:bg-emerald-900 border border-emerald-800/60 text-emerald-300 col-span-2">
                    🎒 Student (Customer)
                </a>
            </div>
        </div>

        <form class="mt-6 space-y-4" action="{{ route('login.post') }}" method="POST">
            @csrf

            @if($errors->any())
                <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-300 mb-1">Email Address</label>
                <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email', 'admin@campusdrop.com') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-900/90 border border-slate-700/80 text-white placeholder-slate-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 text-sm">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-xs font-semibold text-slate-300">Password</label>
                    <span class="text-[11px] text-slate-500">Default: password123</span>
                </div>
                <input id="password" name="password" type="password" required autocomplete="current-password" value="password123" class="w-full px-4 py-2.5 rounded-xl bg-slate-900/90 border border-slate-700/80 text-white placeholder-slate-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 text-sm">
            </div>

            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded bg-slate-900 border-slate-700 text-violet-600 focus:ring-violet-500">
                    <label for="remember" class="ml-2 block text-slate-400">Remember session</label>
                </div>
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 shadow-lg shadow-violet-600/30 transition duration-200">
                Sign In to Account
            </button>
        </form>

        <div class="text-center text-xs text-slate-400">
            Don't have an account yet?
            <a href="{{ route('register') }}" class="font-bold text-violet-400 hover:text-violet-300 ml-1">
                Create Account (Free 25 AI Credits)
            </a>
        </div>
    </div>
</div>
@endsection

