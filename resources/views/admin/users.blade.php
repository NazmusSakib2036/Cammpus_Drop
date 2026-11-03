@extends('layouts.app')

@section('title', 'User Accounts — Admin CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="flex items-center justify-between pb-2">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-violet-400 font-semibold hover:underline">&larr; Back to Command Center</a>
                <h1 class="text-2xl font-black font-display text-white mt-1">Platform Registered Users</h1>
                <p class="text-xs text-slate-400">View student members, club leaders, suppliers, and verified campus organizers.</p>
            </div>
        </div>

        @include('admin.nav', ['active' => 'users'])

        <div class="glass-panel rounded-3xl border border-slate-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-500 bg-slate-900/60 border-b border-slate-800">
                        <tr>
                            <th class="p-4">User</th>
                            <th class="p-4">Role</th>
                            <th class="p-4">University</th>
                            <th class="p-4">Student ID / Reg</th>
                            <th class="p-4">AI Credits</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($users as $u)
                        <tr class="hover:bg-slate-900/50 transition">
                            <td class="p-4 flex items-center gap-3">
                                <img src="{{ $u->avatar_url }}" class="w-8 h-8 rounded-lg object-cover">
                                <div>
                                    <div class="font-bold text-white">{{ $u->name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $u->email }}</div>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-violet-500/20 text-violet-300 border border-violet-500/30">
                                    {{ str_replace('_', ' ', $u->role) }}
                                </span>
                            </td>
                            <td class="p-4 text-slate-300">{{ $u->university?->code ?? 'N/A' }}</td>
                            <td class="p-4 text-slate-400 font-mono">{{ $u->student_id ?? '—' }}</td>
                            <td class="p-4 font-bold text-cyan-400">{{ $u->aiCredit?->balance ?? 25 }}</td>
                            <td class="p-4">
                                <span class="text-emerald-400 font-bold uppercase text-[10px]">● {{ $u->status }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection

