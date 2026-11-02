@extends('layouts.app')

@section('title', 'Create Account — CampusDrop')

@section('content')
<div class="min-h-[calc(100vh-180px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative">
    <div class="absolute w-96 h-96 bg-violet-600/10 rounded-full blur-3xl pointer-events-none top-1/4 right-1/4"></div>

    <div class="max-w-xl w-full space-y-6 glass-panel p-8 sm:p-10 rounded-3xl relative z-10 border border-slate-800/80 shadow-2xl">
        <div class="text-center">
            <div class="inline-flex p-3 rounded-2xl bg-gradient-to-tr from-violet-600/20 to-cyan-500/20 border border-violet-500/30 text-violet-300 mb-2">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
            <h2 class="text-2xl font-black tracking-tight text-white font-display">
                Join CampusDrop Today
            </h2>
            <p class="mt-1 text-xs text-slate-400">
                Unlock the 3D Customizer, AI Design Studio & Bulk Ordering. (Get 25 free credits)
            </p>
        </div>

        <form class="space-y-4" action="{{ route('register.post') }}" method="POST">
            @csrf

            @if($errors->any())
                <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Full Name</label>
                    <input name="name" type="text" required value="{{ old('name') }}" placeholder="e.g. Shakib Al Hasan" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white placeholder-slate-500 text-sm focus:border-violet-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Email Address</label>
                    <input name="email" type="email" required value="{{ old('email') }}" placeholder="you@university.edu" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white placeholder-slate-500 text-sm focus:border-violet-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">I am registering as</label>
                    <select name="role" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                        <option value="customer">Student / Customer</option>
                        <option value="club_rep">Club / Department Representative</option>
                        <option value="designer">Campus Designer / Artist</option>
                        <option value="supplier">Apparel Manufacturer / Supplier</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">University (Optional)</label>
                    <select name="university_id" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                        <option value="">Select University</option>
                        @foreach($universities as $uni)
                            <option value="{{ $uni->id }}">{{ $uni->code }} — {{ $uni->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Student / Registration ID</label>
                    <input name="student_id" type="text" value="{{ old('student_id') }}" placeholder="e.g. 2105021" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white placeholder-slate-500 text-sm focus:border-violet-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Phone Number</label>
                    <input name="phone" type="text" value="{{ old('phone') }}" placeholder="+8801700000000" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white placeholder-slate-500 text-sm focus:border-violet-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Password</label>
                    <input name="password" type="password" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Confirm Password</label>
                    <input name="password_confirmation" type="password" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                </div>
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 shadow-lg shadow-violet-600/30 transition duration-200">
                Complete Registration
            </button>
        </form>

        <div class="text-center text-xs text-slate-400">
            Already have an account?
            <a href="{{ route('login') }}" class="font-bold text-violet-400 hover:text-violet-300 ml-1">
                Sign In Instead
            </a>
        </div>
    </div>
</div>
@endsection

