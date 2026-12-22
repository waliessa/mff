<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DonationSetting extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'causes' => 'array',
            'faqs' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public static function current(): self
    {
        $setting = static::first();

        if ($setting) {
            return $setting;
        }

        return static::create(static::defaults());
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'hero_title' => 'Your Giving Makes a Difference.',
            'hero_subtitle' => 'As we are a non-profit organization, all funds are used to improve the organization. We primarily collect funds for poor children, orphans and those with disabilities, in order to provide them with high quality education, rehabilitation services, and fee remission for those who are in need. We estimate our need for 2026-2027 to be 18 M PKR ($65,000) for our Rehabilitation Programme and 9 M PKR ($32,500) for those in need.',
            'hero_breadcrumb_label' => 'Donate',
            'hero_button_label' => 'View Bank Details & QR Code',
            'hero_button_url' => '#donations-within-pakistan',
            'breadcrumb_image' => null,
            'breadcrumb_detail_text' => null,
            'hero_bg_image' => null,
            'kicker' => 'DONATIONS & SUPPORT',
            'intro_heading' => 'Your Giving Makes a Difference.',
            'intro_description' => 'As we are a non-profit organization, all funds are used to improve the organization. We primarily collect funds for poor children, orphans and those with disabilities, in order to provide them with high quality education, rehabilitation services, and fee remission for those who are in need. We estimate our need for 2026-2027 to be 18 M PKR ($65,000) for our Rehabilitation Programme and 9 M PKR ($32,500) for those in need.',
            'pakistan_heading' => 'Donations within Pakistan',
            'pakistan_description' => 'For those in Pakistan, please use the bank information or QR code below to make contributions. You will need to go into your bank app first to scan the code.',
            'bank_name' => 'Soneri Bank Limited',
            'bank_details_heading' => 'MFF Bank Details',
            'account_title' => 'Mehnaz Fatima Foundation (MFF)',
            'iban' => 'PK79SONE0001020006717811',
            'account_number' => '20006717811',
            'swift_code' => 'SONEPKKAGLH',
            'qr_code_image' => 'images/donations/donation-qr-code.png',
            'international_heading' => 'Donations outside of Pakistan',
            'international_description' => 'For those outside Pakistan, donations may be made through the Zauqi Charitable and Educational Trust using the link below.',
            'international_url' => 'https://zauqitrust.networkforgood.com',
            'international_button_label' => 'Donate via Zauqi Charitable & Educational Trust',
            'impact_image' => 'images/donations/donation-impact-girl.jpg',
            'tax_exemption_title' => '100% Tax Deductible & Officially Certified',
            'tax_exemption_description' => 'Mehnaz Fatima Foundation is registered with the Securities and Exchange Commission of Pakistan (SECP) under Section 42 of the Companies Act 2017, accredited by Pakistan Centre for Philanthropy (PCP), and holds active tax exemption under Section 61 of the Income Tax Ordinance 2001.',
            'tax_certificate_file' => null,
            'receipt_instructions' => 'After transferring your donation via online banking, mobile wallet, or QR code scan, please send a screenshot or receipt along with your name to our WhatsApp or email to receive your official tax-exempt donation acknowledgment.',
            'receipt_whatsapp' => '+92 345 5184284',
            'receipt_email' => 'donations@mehnazfatima.org',
            'causes' => [
                [
                    'title' => 'Sponsor an Inclusive Student',
                    'amount' => 'PKR 6,500 / month',
                    'description' => 'Covers monthly tuition, specialized educational materials, speech therapy, and assistive equipment for one child.',
                    'badge' => 'High Priority',
                    'icon' => 'academic-cap',
                ],
                [
                    'title' => 'Physical & Speech Therapy Kit',
                    'amount' => 'PKR 12,000 / one-time',
                    'description' => 'Funds sensory integration toys, physiotherapy exercise bands, and adaptive learning devices.',
                    'badge' => 'Essential Care',
                    'icon' => 'heart',
                ],
                [
                    'title' => 'Classroom Nutrition & Transport',
                    'amount' => 'PKR 4,000 / month',
                    'description' => 'Ensures healthy daily nutrition and accessible specialized van transportation for rural students.',
                    'badge' => 'Wellness',
                    'icon' => 'truck',
                ],
                [
                    'title' => 'General / Zakat & Sadqah Fund',
                    'amount' => 'Any Amount',
                    'description' => 'Supports urgent school facility maintenance, scholarship shortfalls, and emergency student care.',
                    'badge' => 'Zakat Eligible',
                    'icon' => 'sparkles',
                ],
            ],
            'faqs' => [
                [
                    'question' => 'Is my donation to Mehnaz Fatima Foundation tax-exempt?',
                    'answer' => 'Yes. Donations to MFF are eligible for tax credit under Section 61 of the Income Tax Ordinance 2001. We provide an official donation receipt with our registration and NTN details for your tax records.',
                ],
                [
                    'question' => 'Can I give my Zakat to MFF?',
                    'answer' => 'Yes, absolutely. We maintain a strictly ring-fenced Zakat fund dedicated exclusively to eligible (Mustahiq) children with special needs and underprivileged students to cover their education, therapy, and uniforms.',
                ],
                [
                    'question' => 'How can I send my payment receipt after transferring?',
                    'answer' => 'You can conveniently tap the WhatsApp button or email us with your transaction screenshot, donor name, and contact details. Our finance office issues an official acknowledgment within 24-48 hours.',
                ],
                [
                    'question' => 'Can international donors donate via wire transfer?',
                    'answer' => 'Yes. We accept direct international bank wire transfers (SWIFT/BIC). Please check the International Wire Account card below for our IBAN and SWIFT code.',
                ],
            ],
            'is_active' => true,
        ];
    }

    public function getHeroBgImageUrlAttribute(): string
    {
        if (blank($this->hero_bg_image)) {
            if (file_exists(public_path('images/volunteer/volunteer-hero-bg.jpg'))) {
                return asset('images/volunteer/volunteer-hero-bg.jpg');
            }

            return asset('images/about/about-hero-bg.png');
        }

        if (str_starts_with($this->hero_bg_image, 'http://') || str_starts_with($this->hero_bg_image, 'https://')) {
            return $this->hero_bg_image;
        }

        if (Storage::disk('public')->exists($this->hero_bg_image)) {
            return Storage::disk('public')->url($this->hero_bg_image);
        }

        if (file_exists(public_path($this->hero_bg_image))) {
            return asset($this->hero_bg_image);
        }

        return Storage::disk('public')->url($this->hero_bg_image);
    }

    public function getBreadcrumbImageUrlAttribute(): string
    {
        if (filled($this->breadcrumb_image)) {
            if (str_starts_with($this->breadcrumb_image, 'http://') || str_starts_with($this->breadcrumb_image, 'https://')) {
                return $this->breadcrumb_image;
            }

            if (Storage::disk('public')->exists($this->breadcrumb_image)) {
                return Storage::disk('public')->url($this->breadcrumb_image);
            }

            if (file_exists(public_path($this->breadcrumb_image))) {
                return asset($this->breadcrumb_image);
            }

            return Storage::disk('public')->url($this->breadcrumb_image);
        }

        return $this->hero_bg_image_url;
    }

    public function getImpactImageUrlAttribute(): ?string
    {
        if (blank($this->impact_image)) {
            return null;
        }

        if (str_starts_with($this->impact_image, 'http://') || str_starts_with($this->impact_image, 'https://')) {
            return $this->impact_image;
        }

        if (Storage::disk('public')->exists($this->impact_image)) {
            return Storage::disk('public')->url($this->impact_image);
        }

        if (file_exists(public_path($this->impact_image))) {
            return asset($this->impact_image);
        }

        return Storage::disk('public')->url($this->impact_image);
    }

    public function getTaxCertificateFileUrlAttribute(): ?string
    {
        if (blank($this->tax_certificate_file)) {
            return null;
        }

        if (str_starts_with($this->tax_certificate_file, 'http://') || str_starts_with($this->tax_certificate_file, 'https://')) {
            return $this->tax_certificate_file;
        }

        if (Storage::disk('public')->exists($this->tax_certificate_file)) {
            return Storage::disk('public')->url($this->tax_certificate_file);
        }

        return Storage::disk('public')->url($this->tax_certificate_file);
    }

    public function getQrCodeImageUrlAttribute(): ?string
    {
        if (blank($this->qr_code_image)) {
            if (file_exists(public_path('images/donations/donation-qr-code.png'))) {
                return asset('images/donations/donation-qr-code.png');
            }

            return null;
        }

        if (str_starts_with($this->qr_code_image, 'http://') || str_starts_with($this->qr_code_image, 'https://')) {
            return $this->qr_code_image;
        }

        if (Storage::disk('public')->exists($this->qr_code_image)) {
            return Storage::disk('public')->url($this->qr_code_image);
        }

        if (file_exists(public_path($this->qr_code_image))) {
            return asset($this->qr_code_image);
        }

        return Storage::disk('public')->url($this->qr_code_image);
    }
}
