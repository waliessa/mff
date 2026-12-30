<!-- Appended Component: Partners & Supporters Slider -->
<x-partners-section
    :partners="$partners ?? null"
    :title="$siteSettings?->partners_title ?: 'Our Institutional Partners & Supporters'"
    :subtitle="$siteSettings?->partners_subtitle"
    section-id="partners-slider"
    variant="embedded"
/>
