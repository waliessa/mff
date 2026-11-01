<!-- Appended Component: Partners & Supporters Slider -->
<section class="py-10 sm:py-14 bg-white dark:bg-slate-950 border-t border-slate-200/80 dark:border-slate-800 transition-colors overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h3 class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                <span class="w-2 h-2 rounded-full bg-[#EF7F2E]"></span>
                <span>Our Institutional Partners &amp; Supporters</span>
            </h3>
        </div>

        @php
            $displayPartners = ($partners ?? collect())->isNotEmpty()
                ? $partners
                : collect([
                    (object) ['name' => 'Pakistan Montessori Association', 'logo_url' => asset('images/logo.png')],
                    (object) ['name' => 'SECP Registered Organization', 'logo_url' => asset('images/logo.png')],
                    (object) ['name' => 'PCP Accredited Partner', 'logo_url' => asset('images/logo.png')],
                ]);
        @endphp

        <div class="flex flex-wrap items-center justify-center gap-8 sm:gap-12 opacity-80 hover:opacity-100 transition-opacity">
            @foreach ($displayPartners as $partner)
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800">
                    <img src="{{ $partner->logo_url ?? asset('images/logo.png') }}" alt="{{ $partner->name }}" class="h-8 w-auto max-w-[120px] object-contain">
                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ $partner->name }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>
