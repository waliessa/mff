<!-- Appended Component: Newsletter Subscription Box -->
<section class="py-12 sm:py-16 bg-slate-900 text-white border-t border-slate-800 transition-colors">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight leading-snug mb-2">
            Stay Updated on Our Journey
        </h2>
        <p class="text-sm sm:text-[15px] text-slate-300 font-normal leading-relaxed max-w-xl mx-auto mb-6">
            Subscribe to our quarterly newsletter for updates on student milestones, inclusive events, and progress in Gilgit-Baltistan.
        </p>

        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="max-w-md mx-auto space-y-3">
            @csrf
            <div class="flex flex-col sm:flex-row items-center gap-2">
                <input
                    type="email"
                    name="email"
                    required
                    placeholder="Enter your email address..."
                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl bg-slate-800 border border-slate-700 text-white placeholder-slate-400 focus:outline-hidden focus:border-[#EF7F2E]"
                >
                <button
                    type="submit"
                    class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#EF7F2E] hover:bg-[#D96B1D] text-white font-bold text-xs sm:text-sm shadow-xs transition-colors shrink-0 cursor-pointer"
                >
                    Subscribe
                </button>
            </div>
            @if ($siteSettings?->shouldRenderTurnstileWidget())
                <div class="pt-1 flex flex-col items-center justify-center">
                    <div class="cf-turnstile" data-sitekey="{{ $siteSettings->effective_turnstile_site_key }}" data-theme="dark"></div>
                    @error('cf-turnstile-response')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            @endif
        </form>
    </div>
</section>
