<!-- Appended Component: Contact Form Section -->
<section class="py-12 sm:py-16 bg-slate-50 dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-8 space-y-2.5">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                Get In Touch With Us
            </h2>
            <p class="text-sm sm:text-[15px] text-slate-600 dark:text-slate-400 font-normal leading-relaxed">
                Have questions about our programs, admissions, or institutional partnerships? We'd love to connect.
            </p>
        </div>

        <form action="{{ route('contact.submit') }}" method="POST" class="bg-white dark:bg-slate-800 p-6 sm:p-8 rounded-3xl shadow-xs border border-slate-200/80 dark:border-slate-700 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Your Full Name *</label>
                    <input type="text" name="name" required class="w-full px-3.5 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:outline-hidden focus:border-[#EF7F2E]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Email Address *</label>
                    <input type="email" name="email" required class="w-full px-3.5 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:outline-hidden focus:border-[#EF7F2E]">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Subject</label>
                <input type="text" name="subject" class="w-full px-3.5 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:outline-hidden focus:border-[#EF7F2E]">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Message *</label>
                <textarea name="message" rows="4" required class="w-full px-3.5 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:outline-hidden focus:border-[#EF7F2E]"></textarea>
            </div>
            @if ($siteSettings?->shouldRenderTurnstileWidget())
                <div class="pt-1">
                    <div class="cf-turnstile" data-sitekey="{{ $siteSettings->effective_turnstile_site_key }}" data-theme="light"></div>
                    @error('cf-turnstile-response')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>
            @endif
            <div class="text-right pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#EF7F2E] hover:bg-[#D96B1D] text-white font-bold text-xs sm:text-sm transition shadow-xs cursor-pointer">
                    Send Message
                </button>
            </div>
        </form>
    </div>
</section>
