@extends('layouts.admin')

@section('title', 'User Management — Admin CampusDrop')
@section('page-title', 'User Accounts')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">Platform Registered Users</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Manage student accounts, club leaders, factory partners, and platform administrators.</p>
        </div>
    </div>

    <!-- Users Master Table Card -->
    <div class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">

        <!-- Filter & Search Bar -->
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-sm font-display font-bold text-slate-900 dark:text-white">Directory</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 font-mono">
                    {{ $users->total() }}
                </span>
            </div>

            <form action="{{ route('admin.users') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <select name="role" onchange="this.form.submit()"
                        class="px-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold focus:outline-none focus:border-violet-500">
                    <option value="">All Roles</option>
                    <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer / Student</option>
                    <option value="club_rep" {{ request('role') === 'club_rep' ? 'selected' : '' }}>Club Rep</option>
                    <option value="supplier" {{ request('role') === 'supplier' ? 'selected' : '' }}>Supplier</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="super_admin" {{ request('role') === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                </select>

                <div class="relative w-full sm:w-56">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, student ID..."
                           class="w-full pl-8 pr-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs placeholder:text-slate-400 focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                @if(request('search') || request('role'))
                    <a href="{{ route('admin.users') }}" class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs font-semibold transition">Clear</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3.5 px-5">User Account</th>
                        <th class="py-3.5 px-4">Role</th>
                        <th class="py-3.5 px-4">University</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Student ID</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">AI Credits</th>
                        <th class="py-3.5 px-5 whitespace-nowrap">Account Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @forelse($users as $u)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35 transition-colors">
                        <td class="py-3.5 px-5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" class="w-9 h-9 rounded-xl object-cover bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shrink-0">
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900 dark:text-white">{{ $u->name }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-violet-50 text-violet-700 border border-violet-200 dark:bg-violet-500/15 dark:text-violet-300 dark:border-violet-500/30">
                                {{ str_replace('_', ' ', $u->role) }}
                            </span>
                        </td>

                        <td class="py-3.5 px-4 text-slate-700 dark:text-slate-300 font-medium whitespace-nowrap">
                            {{ $u->university?->code ?? 'N/A' }}
                        </td>

                        <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400 font-mono whitespace-nowrap">
                            {{ $u->student_id ?? '—' }}
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-md font-bold text-[11px] bg-sky-50 text-sky-700 border border-sky-200 dark:bg-cyan-500/15 dark:text-cyan-300 dark:border-cyan-500/30">
                                {{ $u->aiCredit?->balance ?? 25 }} Credits
                            </span>
                        </td>

                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase text-emerald-700 dark:text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                {{ $u->status ?? 'active' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-16 px-4 text-center">
                            <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-2xl mb-3">👥</div>
                            <div class="font-bold text-slate-800 dark:text-slate-200 text-sm">No users found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
            {{ $users->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
