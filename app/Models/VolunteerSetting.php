<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class VolunteerSetting extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'why_points' => 'array',
            'why_is_active' => 'boolean',
            'process_steps' => 'array',
            'process_is_active' => 'boolean',
            'roles_is_active' => 'boolean',
            'requirements_list' => 'array',
            'benefits_list' => 'array',
            'req_is_active' => 'boolean',
            'turnstile_enabled' => 'boolean',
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
            // Hero
            'hero_title' => 'Make a difference volunteer with us',
            'hero_subtitle' => 'Join our community of changemakers empowering children and families in Gilgit-Baltistan through education and inclusive support.',
            'hero_breadcrumb_label' => 'Volunteer',
            'hero_bg_image' => null,
            'hero_button_label' => 'Become a volunteer',
            'hero_button_url' => '#apply',

            // Why Volunteer
            'why_kicker' => 'PURPOSE & IMPACT',
            'why_title' => 'Why Volunteer (Purpose & Impact)',
            'why_description' => "At Mehnaz Fatima Foundation, volunteers help children with special needs, support inclusive classrooms, and raise awareness in the community.\n\nYour time can change lives one lesson, one smile at a time.",
            'why_button_label' => 'Become a volunteer',
            'why_button_url' => '#apply',
            'why_points' => [
                [
                    'title' => 'Empower Children with Special Needs',
                    'description' => 'Support and empower children with special needs to learn, grow, and thrive.',
                    'icon' => 'heart',
                    'color' => 'orange',
                ],
                [
                    'title' => 'Support Inclusive Education',
                    'description' => 'Promote inclusive learning by supporting children of all abilities in the classroom.',
                    'icon' => 'academic-cap',
                    'color' => 'green',
                ],
                [
                    'title' => 'Engage in Community awareness',
                    'description' => 'Raise awareness and promote positive change within the community.',
                    'icon' => 'user-group',
                    'color' => 'orange',
                ],
            ],
            'why_is_active' => true,

            // How It Works
            'process_kicker' => 'HOW IT WORKS',
            'process_title' => 'How It Works',
            'process_subtitle' => 'A structured and supportive pathway to join our volunteer family in three simple steps.',
            'process_bg_image' => null,
            'process_steps' => [
                [
                    'step_number' => 'Step 1',
                    'title' => 'Fill the volunteer form',
                    'description' => 'Complete our simple online application detailing your interests, skills, and availability.',
                    'icon' => 'document-text',
                ],
                [
                    'step_number' => 'Step 2',
                    'title' => 'Attend Orientation / Training',
                    'description' => 'Meet our team and gain foundational training on inclusive educational and therapy environments.',
                    'icon' => 'presentation-chart-line',
                ],
                [
                    'step_number' => 'Step 3',
                    'title' => 'Get your role Assignment',
                    'description' => 'Begin your rewarding journey directly paired with experienced educators and therapists.',
                    'icon' => 'check-badge',
                ],
            ],
            'process_button_label' => 'Become a volunteer',
            'process_button_url' => '#apply',
            'process_is_active' => true,

            // Volunteer Roles
            'roles_kicker' => 'VOLUNTEER ROLES / AREAS',
            'roles_title' => 'Volunteer Roles / Areas',
            'roles_subtitle' => 'Discover meaningful avenues where your skills, empathy, and dedication make a tangible daily difference.',
            'roles_button_label' => 'Become a volunteer',
            'roles_button_url' => '#apply',
            'roles_is_active' => true,

            // Requirements & Benefits
            'req_kicker' => 'REQUIREMENTS & BENEFITS',
            'req_title' => 'Requirements & Benefits',
            'requirements_title' => 'Requirements',
            'requirements_list' => [
                'Interest in education or child development.',
                'Willingness to work with children with special needs.',
                'Minimum 4 hours per week (flexible).',
            ],
            'benefits_title' => 'Benefits',
            'benefits_list' => [
                'Certificate of participation.',
                'Experience in inclusive education.',
                'Chance to make meaningful impact.',
            ],
            'req_button_label' => 'Become a volunteer',
            'req_button_url' => '#apply',
            'req_is_active' => true,

            // Cloudflare Turnstile
            'turnstile_enabled' => false,
            'turnstile_site_key' => null,
            'turnstile_secret_key' => null,
        ];
    }

    public function getEffectiveTurnstileSiteKeyAttribute(): ?string
    {
        if (filled($this->turnstile_site_key)) {
            return $this->turnstile_site_key;
        }

        return rescue(fn () => SiteSetting::current()->turnstile_site_key, null, false);
    }

    public function getEffectiveTurnstileSecretKeyAttribute(): ?string
    {
        if (filled($this->turnstile_secret_key)) {
            return $this->turnstile_secret_key;
        }

        return rescue(fn () => SiteSetting::current()->turnstile_secret_key, null, false);
    }

    public function isTurnstileActive(): bool
    {
        if (! $this->turnstile_enabled) {
            return false;
        }

        return filled($this->effective_turnstile_site_key) && filled($this->effective_turnstile_secret_key);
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

    public function getProcessBgImageUrlAttribute(): ?string
    {
        if (blank($this->process_bg_image)) {
            return null;
        }

        if (str_starts_with($this->process_bg_image, 'http://') || str_starts_with($this->process_bg_image, 'https://')) {
            return $this->process_bg_image;
        }

        if (Storage::disk('public')->exists($this->process_bg_image)) {
            return Storage::disk('public')->url($this->process_bg_image);
        }

        if (file_exists(public_path($this->process_bg_image))) {
            return asset($this->process_bg_image);
        }

        return Storage::disk('public')->url($this->process_bg_image);
    }
}
