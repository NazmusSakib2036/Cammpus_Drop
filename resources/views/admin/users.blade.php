@extends('layouts.admin')

@section('title', 'User Management — Admin CampusDrop')
@section('page-title', 'User Accounts')

@section('content')
<div class="space-y-6" x-data="{
    addModal: {{ $errors->any() ? 'true' : 'false' }},
    editModal: false,
    creditModal: false,
    editAction: '',
    creditAction: '',
    targetUser: '',
    editForm: {
        name: '',
        email: '',
        phone: '',
        role: 'customer',
        university_id: '',
        student_id: '',
        status: 'active',
        password: ''
    },
    openEditModal(user, actionUrl) {
        this.editAction = actionUrl;
        this.editForm = {
            name: user.name,
            email: user.email,
            phone: user.phone ?? '',
            role: user.role ?? 'customer',
            university_id: user.university_id ?? '',
            student_id: user.student_id ?? '',
            status: user.status ?? 'active',
            password: ''
        };
        this.editModal = true;
    },
    openCreditModal(userName, actionUrl) {
        this.targetUser = userName;
        this.creditAction = actionUrl;
        this.creditModal = true;
    }
}">

    <!-- Page Header with Top-Right "+ Add New User" CTA -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">Platform Registered Users</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Create accounts, assign campus/admin/supplier roles, manage status, and credit AI wallets.</p>
        </div>
        <div class="shrink-0">
            <button type="button" @click="addModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Add New User</span>
            </button>
        </div>
    </div>

    @if($errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-300 text-xs space-y-1">
        <div class="font-bold">Validation Error:</div>
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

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
                        <th class="py-3.5 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3.5 px-5 text-right whitespace-nowrap">Actions</th>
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
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $u->email }} @if($u->phone) &bull; {{ $u->phone }} @endif</div>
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
                            @if(($u->aiCredit?->tier ?? 'standard') !== 'standard')
                                <span class="ml-1 text-[10px] font-bold uppercase text-violet-600 dark:text-violet-400">{{ $u->aiCredit->tier }}</span>
                            @endif
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if(($u->status ?? 'active') === 'active')
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase text-emerald-700 dark:text-emerald-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Active
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase text-rose-600 dark:text-rose-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Suspended
                                </span>
                            @endif
                        </td>

                        <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-1">
                            <button type="button"
                                    @click='openCreditModal(@json($u->name), "{{ route('admin.users.credits', $u->id) }}")'
                                    class="px-2.5 py-1.5 rounded-lg bg-violet-50 hover:bg-violet-100 text-violet-700 border border-violet-200 dark:bg-violet-500/15 dark:hover:bg-violet-500/25 dark:text-violet-300 dark:border-violet-500/30 text-xs font-bold transition cursor-pointer">
                                + Credits
                            </button>

                            <button type="button"
                                    @click='openEditModal(@json($u), "{{ route('admin.users.update', $u->id) }}")'
                                    class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 text-xs font-semibold transition cursor-pointer">
                                Edit
                            </button>

                            @if($u->id !== Auth::id())
                            <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete user {{ addslashes($u->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 dark:bg-rose-500/10 dark:hover:bg-rose-500/20 dark:text-rose-400 dark:border-rose-500/25 text-xs font-bold transition cursor-pointer">
                                    Delete
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-16 px-4 text-center">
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

    <!-- Add New User Modal -->
    <div x-show="addModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-lg w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl" @click.outside="addModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Create New User Account</h3>
                    <p class="text-[11px] text-slate-500">Directly provision a customer, club leader, factory partner, or administrator.</p>
                </div>
                <button type="button" @click="addModal = false" class="p-1 text-slate-400 hover:text-slate-700">&times;</button>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Tariq Ahmed"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="user@university.edu"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Password *</label>
                        <input type="password" name="password" required minlength="6" placeholder="Min 6 characters"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+88017..."
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Account Role *</label>
                        <select name="role" required class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                            <option value="customer">Customer / Student</option>
                            <option value="club_rep">Club Representative</option>
                            <option value="supplier">Partner Supplier / Factory</option>
                            <option value="admin">Catalog / Dispatch Admin</option>
                            <option value="super_admin">Super Administrator</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Account Status *</label>
                        <select name="status" required class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                            <option value="active">Active</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">University</label>
                        <select name="university_id" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            <option value="">-- Optional --</option>
                            @foreach($universities as $uni)
                                <option value="{{ $uni->id }}">{{ $uni->name }} ({{ $uni->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Student ID / Initial Credits</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="student_id" value="{{ old('student_id') }}" placeholder="ID#"
                                   class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            <input type="number" name="ai_credits" value="{{ old('ai_credits', 25) }}" min="0" placeholder="25"
                                   class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="addModal = false" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold cursor-pointer">Create User</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div x-show="editModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-lg w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl" @click.outside="editModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Edit User Account</h3>
                <button type="button" @click="editModal = false" class="p-1 text-slate-400 hover:text-slate-700">&times;</button>
            </div>

            <form :action="editAction" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Full Name *</label>
                        <input type="text" name="name" x-model="editForm.name" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Email Address *</label>
                        <input type="email" name="email" x-model="editForm.email" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Phone Number</label>
                        <input type="text" name="phone" x-model="editForm.phone"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">New Password (Optional)</label>
                        <input type="password" name="password" x-model="editForm.password" placeholder="Leave blank to keep existing"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Account Role *</label>
                        <select name="role" x-model="editForm.role" required class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                            <option value="customer">Customer / Student</option>
                            <option value="club_rep">Club Representative</option>
                            <option value="supplier">Partner Supplier / Factory</option>
                            <option value="admin">Catalog / Dispatch Admin</option>
                            <option value="super_admin">Super Administrator</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Account Status *</label>
                        <select name="status" x-model="editForm.status" required class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                            <option value="active">Active</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">University</label>
                        <select name="university_id" x-model="editForm.university_id" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            <option value="">-- Optional --</option>
                            @foreach($universities as $uni)
                                <option value="{{ $uni->id }}">{{ $uni->name }} ({{ $uni->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Student ID</label>
                        <input type="text" name="student_id" x-model="editForm.student_id"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold cursor-pointer">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Grant AI Credits Modal -->
    <div x-show="creditModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-sm w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl" @click.outside="creditModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Grant AI Studio Credits</h3>
                    <p class="text-[11px] text-slate-500" x-text="targetUser"></p>
                </div>
                <button type="button" @click="creditModal = false" class="p-1 text-slate-400 hover:text-slate-700">&times;</button>
            </div>

            <form :action="creditAction" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1.5">Credits to Add *</label>
                    <input type="number" name="amount" value="50" min="1" max="5000" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1.5">Upgrade Account Tier</label>
                    <select name="tier" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                        <option value="">Keep Current Tier</option>
                        <option value="student">Student</option>
                        <option value="pro">Creator Pro</option>
                        <option value="club">Campus Club Bundle</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="creditModal = false" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold cursor-pointer">Credit Account</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
