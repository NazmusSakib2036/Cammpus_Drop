<footer class="bg-slate-100 dark:bg-slate-950 border-t border-slate-200 dark:border-slate-800/80 pt-16 pb-12 text-slate-600 dark:text-slate-400 text-sm transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-200 dark:border-slate-800/80">
            <!-- Brand Column -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-violet-600 to-cyan-400 p-0.5 shadow-md shadow-violet-600/30">
                        <div class="w-full h-full bg-white dark:bg-slate-950 rounded-[10px] flex items-center justify-center">
                            <span class="text-lg font-black text-violet-600 dark:text-white">CD</span>
                        </div>
                    </div>
                    <span class="font-display font-black text-xl tracking-tight text-slate-900 dark:text-white">
                        CAMPUS<span class="text-violet-600 dark:text-violet-400">DROP</span>
                    </span>
                </div>
                <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed max-w-sm">
                    The next-generation AI-powered 3D campus merchandise marketplace. Empowering university students, departments, and clubs to design in 3D, order together, and manufacture premium streetwear.
                </p>
                <div class="flex items-center gap-3 pt-2">
                    <span class="text-xs uppercase tracking-widest text-slate-500 font-bold">Trusted by</span>
                    <span class="px-2 py-0.5 rounded text-[11px] bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300">BUET</span>
                    <span class="px-2 py-0.5 rounded text-[11px] bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300">DU</span>
                    <span class="px-2 py-0.5 rounded text-[11px] bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300">NSU</span>
                    <span class="px-2 py-0.5 rounded text-[11px] bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300">BRACU</span>
                </div>
            </div>

            <!-- Platform Links -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white">Explore Engine</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('products.index') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Merch Catalog</a></li>
                    <li><a href="{{ route('ai-studio.index') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">AI Design Studio</a></li>
                    <li><a href="{{ route('customizer.studio') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Interactive 3D Customizer</a></li>
                    <li><a href="{{ route('campaigns.index') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Group Order Drops</a></li>
                    <li><a href="{{ route('designs.index') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Community Showcase</a></li>
                </ul>
            </div>

            <!-- Clubs & Partners -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white">Campus & Partners</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('bulk-quote') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition font-semibold text-violet-600 dark:text-cyan-400">Instant Bulk Merch Quote</a></li>
                    <li><a href="{{ route('pricing') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Pro AI Credits & Pricing</a></li>
                    <li><a href="{{ route('clubs.index') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">University Clubs Directory</a></li>
                    <li><a href="{{ route('suppliers.index') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Verified Manufacturers</a></li>
                    <li><a href="{{ route('suppliers.apply') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Join as Partner Factory</a></li>
                </ul>
            </div>

            <!-- Trust & Compliance -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white">Security & Help</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('support.index') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Helpdesk & Order Refunds</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">About CampusDrop</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Bulk Sizing & FAQ</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">Terms & Privacy</a></li>
                    <li><span class="inline-flex items-center gap-1 text-emerald-600 dark:text-emerald-400 font-semibold">● 100% Verified Production</span></li>
                </ul>
            </div>
        </div>

        <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div>
                &copy; {{ date('Y') }} CampusDrop Bangladesh. Designed & engineered for campus innovators.
            </div>
            <div class="flex items-center gap-4">
                <span>Payment Partners:</span>
                <span class="font-bold text-pink-600 dark:text-pink-400">bKash</span>
                <span class="font-bold text-orange-600 dark:text-orange-400">Nagad</span>
                <span class="font-bold text-blue-600 dark:text-blue-400">SSLCommerz</span>
                <span class="font-medium text-slate-600 dark:text-slate-400">COD</span>
            </div>
        </div>
    </div>
</footer>
