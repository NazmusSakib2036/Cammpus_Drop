@extends('layouts.app')

@section('title', 'Contact & Campus Concierge — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <div class="text-center space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-cyan-400">Direct Concierge</span>
            <h1 class="text-4xl font-black font-display text-white">
                Contact CampusDrop Support
            </h1>
            <p class="text-slate-400 text-sm max-w-xl mx-auto">
                Need help with your club batch drop, quotation queries, or factory verification? Our team is on standby.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-7 glass-panel p-8 rounded-3xl border border-slate-800 space-y-4">
                <h3 class="font-bold text-white text-base">Send Us a Direct Message</h3>
                <form onsubmit="event.preventDefault(); window.showToast('success', 'Thank you! Your message has been sent to our campus operations team.'); this.reset();" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Your Name</label>
                        <input type="text" required placeholder="e.g. Farhan Chowdhury" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white focus:border-violet-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Email Address</label>
                        <input type="email" required placeholder="you@university.edu" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white focus:border-violet-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Subject</label>
                        <input type="text" required placeholder="e.g. Bulk Fest Order Inquiry" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white focus:border-violet-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Message</label>
                        <textarea rows="4" required placeholder="Describe your question or requirements..." class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white focus:border-violet-500 focus:outline-none"></textarea>
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white shadow-lg shadow-violet-600/30 transition">
                        Dispatch Message &rarr;
                    </button>
                </form>
            </div>

            <div class="md:col-span-5 space-y-6">
                <div class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-4 text-xs">
                    <h4 class="font-bold text-white text-sm">Campus Operations HQ</h4>
                    <p class="text-slate-400">Dhaka Hub &bull; Merul Badda / Bashundhara R/A, Dhaka 1212</p>
                    <div class="space-y-2 pt-2 border-t border-slate-800">
                        <div class="text-slate-300">📧 support@campusdrop.com</div>
                        <div class="text-slate-300">📞 +880 1711-000001 (WhatsApp Available)</div>
                        <div class="text-slate-300">⏰ Mon &ndash; Sat: 9:00 AM &ndash; 8:00 PM</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

