@props(['active' => 'dashboard'])

<div class="flex flex-wrap items-center gap-2 border-b border-slate-800 pb-4 mb-6">
    <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-1.5 rounded-xl font-bold text-xs transition {{ $active === 'dashboard' ? 'bg-violet-600 text-white shadow' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }}">
        ⚡ Command Center
    </a>
    <a href="{{ route('admin.products') }}" class="px-3.5 py-1.5 rounded-xl font-bold text-xs transition {{ $active === 'products' ? 'bg-violet-600 text-white shadow' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }}">
        👕 Products & Demos
    </a>
    <a href="{{ route('admin.categories') }}" class="px-3.5 py-1.5 rounded-xl font-bold text-xs transition {{ $active === 'categories' ? 'bg-violet-600 text-white shadow' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }}">
        🏷️ Categories
    </a>
    <a href="{{ route('admin.fabrics') }}" class="px-3.5 py-1.5 rounded-xl font-bold text-xs transition {{ $active === 'fabrics' ? 'bg-violet-600 text-white shadow' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }}">
        🧵 Fabrics & Materials
    </a>
    <a href="{{ route('admin.settings') }}" class="px-3.5 py-1.5 rounded-xl font-bold text-xs transition {{ $active === 'settings' ? 'bg-violet-600 text-white shadow' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }}">
        ⚙️ Shipping & Pricing Rules
    </a>
    <a href="{{ route('admin.coupons') }}" class="px-3.5 py-1.5 rounded-xl font-bold text-xs transition {{ $active === 'coupons' ? 'bg-violet-600 text-white shadow' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }}">
        🎟️ Discounts & Coupons
    </a>
    <a href="{{ route('admin.users') }}" class="px-3.5 py-1.5 rounded-xl font-bold text-xs transition {{ $active === 'users' ? 'bg-violet-600 text-white shadow' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }}">
        👥 Users
    </a>
</div>

