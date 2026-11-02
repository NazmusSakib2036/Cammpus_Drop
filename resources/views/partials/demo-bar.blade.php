<div class="bg-gradient-to-r from-violet-950/80 via-slate-900/90 to-cyan-950/80 border-b border-violet-500/20 text-xs text-slate-300 py-1.5 px-4 backdrop-blur-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-500/20 text-violet-300 border border-violet-500/30">
                ⚡ DEMO ROLE SWITCHER
            </span>
            <span class="hidden sm:inline text-slate-400">Current:</span>
            @auth
                <span class="font-semibold text-white bg-slate-800/80 px-2 py-0.5 rounded-md border border-slate-700">
                    {{ Auth::user()->name }} ({{ strtoupper(str_replace('_', ' ', Auth::user()->role)) }})
                </span>
            @else
                <span class="text-amber-400 font-medium">Guest Visitor (Not Logged In)</span>
            @endauth
        </div>

        <div class="flex items-center flex-wrap gap-1.5">
            <span class="text-slate-400 text-[11px] hidden md:inline">Quick Login:</span>
            <a href="{{ route('demo.switch-role', 'super_admin') }}" class="px-2 py-0.5 rounded bg-slate-800 hover:bg-violet-600/30 hover:text-white hover:border-violet-400 border border-slate-700 transition">
                👑 Super Admin
            </a>
            <a href="{{ route('demo.switch-role', 'club_rep') }}" class="px-2 py-0.5 rounded bg-slate-800 hover:bg-indigo-600/30 hover:text-white hover:border-indigo-400 border border-slate-700 transition">
                🎓 Club Rep
            </a>
            <a href="{{ route('demo.switch-role', 'supplier') }}" class="px-2 py-0.5 rounded bg-slate-800 hover:bg-cyan-600/30 hover:text-white hover:border-cyan-400 border border-slate-700 transition">
                🏭 Supplier
            </a>
            <a href="{{ route('demo.switch-role', 'designer') }}" class="px-2 py-0.5 rounded bg-slate-800 hover:bg-pink-600/30 hover:text-white hover:border-pink-400 border border-slate-700 transition">
                🎨 Designer
            </a>
            <a href="{{ route('demo.switch-role', 'customer') }}" class="px-2 py-0.5 rounded bg-slate-800 hover:bg-emerald-600/30 hover:text-white hover:border-emerald-400 border border-slate-700 transition">
                🎒 Student
            </a>
            @auth
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-2 py-0.5 rounded bg-rose-950/60 hover:bg-rose-900 text-rose-300 border border-rose-800/50 transition">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</div>

