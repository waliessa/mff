<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AlumniSetting extends Model
{
    use HasFactory;

    protected $table = 'alumni_settings';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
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
            'hero_title' => 'Alumni Stories & Milestones',
            'hero_subtitle' => 'Celebrating the inspiring journeys, professional milestones, and community impact of Mehnaz Fatima Foundation graduates.',
            'hero_breadcrumb_label' => 'Alumni',
            'breadcrumb_image' => null,
            'registration_breadcrumb_image' => null,
            'hero_bg_image' => null,
            'registration_title' => 'Are You an MFF Alumnus?',
            'registration_description' => 'Stay connected with your alma mater, share your success story, mentor younger students, or collaborate with our regional initiatives.',
            'registration_url' => '/alumni/register',
            'registration_button_text' => 'Register as Alumnus',
            'registration_page_title' => 'Alumni Registration',
            'registration_page_subtitle' => 'Join the Mehnaz Fatima Foundation Alumni Network. Reconnect with fellow graduates, mentor current students, and share your inspiring journey with our community.',
            'registration_success_message' => 'Thank you for registering with the MFF Alumni Network! Your details have been submitted successfully.',
            'turnstile_enabled' => false,
            'turnstile_site_key' => null,
            'turnstile_secret_key' => null,
            'is_active' => true,
        ];
    }

    /**
     * Public URL for the breadcrumb/hero background photo.
     */
    public function breadcrumbImageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $image = $this->breadcrumb_image ?: $this->hero_bg_image;

            if (filled($image)) {
                if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
                    return $image;
                }

                if (Storage::disk('public')->exists($image)) {
                    return Storage::disk('public')->url($image);
                }

                if (file_exists(public_path($image))) {
                    return asset($image);
                }

                return Storage::disk('public')->url($image);
            }

            $site = rescue(fn () => SiteSetting::current(), null, false);

            return $site?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
        });
    }

    public function heroBgImageUrl(): Attribute
    {
        return $this->breadcrumbImageUrl();
    }

    /**
     * Public URL for the Alumni Registration page breadcrumb/hero background photo.
     */
    public function registrationBreadcrumbImageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $image = $this->registration_breadcrumb_image ?: $this->breadcrumb_image ?: $this->hero_bg_image;

            if (filled($image)) {
                if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
                    return $image;
                }

                if (Storage::disk('public')->exists($image)) {
                    return Storage::disk('public')->url($image);
                }

                if (file_exists(public_path($image))) {
                    return asset($image);
                }

                return Storage::disk('public')->url($image);
            }

            return asset('images/bredcrum.jpg');
        });
    }

    /**
     * Resolves the effective Turnstile Site Key (custom or site-wide).
     */
    public function effectiveTurnstileSiteKey(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (filled($this->turnstile_site_key)) {
                return $this->turnstile_site_key;
            }

            $site = rescue(fn () => SiteSetting::current(), null, false);

            return $site?->turnstile_site_key;
        });
    }

    /**
     * Resolves the effective Turnstile Secret Key (custom or site-wide).
     */
    public function effectiveTurnstileSecretKey(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (filled($this->turnstile_secret_key)) {
                return $this->turnstile_secret_key;
            }

            $site = rescue(fn () => SiteSetting::current(), null, false);

            return $site?->turnstile_secret_key;
        });
    }

    /**
     * Determine if Turnstile security verification should be enforced.
     */
    public function isTurnstileActive(): Attribute
    {
        return Attribute::get(function (): bool {
            return (bool) $this->turnstile_enabled
                && filled($this->effective_turnstile_site_key)
                && filled($this->effective_turnstile_secret_key);
        });
    }
}
