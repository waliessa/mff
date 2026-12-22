<?php

namespace App\Models;

use Database\Factories\CareerSettingFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CareerSetting extends Model
{
    /** @use HasFactory<CareerSettingFactory> */
    use HasFactory;

    protected $table = 'career_settings';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_archived_jobs' => 'boolean',
            'auto_archive_expired' => 'boolean',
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
            'hero_title' => 'Careers & Vacancies at MFF',
            'hero_subtitle' => 'Join our passionate team of educators, specialized therapists, and development professionals shaping inclusive education in Gilgit-Baltistan.',
            'hero_breadcrumb_label' => 'Careers',
            'breadcrumb_image' => null,
            'hr_email' => 'hro@mff.org.pk',
            'hr_phone' => '+92-5811 454966',
            'general_instructions' => 'Interested candidates are encouraged to submit their detailed CV, educational transcripts, and national ID copy to our HR department via email or in person at our Main Campus, Near Serena Hotel Jutial, Gilgit.',
            'show_archived_jobs' => true,
            'auto_archive_expired' => true,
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
            $image = $this->breadcrumb_image;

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
     * Determine if Turnstile verification should be active.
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
