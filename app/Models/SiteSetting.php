<?php

namespace App\Models;

use App\Services\TurnstileService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    protected $table = 'site_settings';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'stats' => 'array',
            'stats_section_is_active' => 'boolean',
            'impact_metrics' => 'array',
            'turnstile_enabled' => 'boolean',
            'about_history_is_active' => 'boolean',
            'about_values_is_active' => 'boolean',
            'about_accreditations_is_active' => 'boolean',
            'about_intro_is_active' => 'boolean',
            'about_story_is_active' => 'boolean',
            'about_story_milestones' => 'array',
            'team_show_patrons' => 'boolean',
            'team_show_board' => 'boolean',
            'team_show_founding' => 'boolean',
            'team_show_organogram' => 'boolean',
            'team_show_annual_reports' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('site_settings');
        });

        static::deleted(function () {
            Cache::forget('site_settings');
        });
    }

    public static function current(): self
    {
        $cached = Cache::get('site_settings');

        if ($cached instanceof self) {
            return $cached;
        }

        if (is_array($cached)) {
            return (new static)->newFromBuilder($cached);
        }

        // Cache was missing, corrupted, or an __PHP_Incomplete_Class
        Cache::forget('site_settings');

        $setting = static::query()->first() ?? static::create([
            'school_name' => 'Mehnaz Fatima Foundation',
            'school_tagline' => 'Quality Education • Inclusive Rehabilitation',
            'logo_alt' => 'Mehnaz Fatima Foundation Logo',
            'footer_logo_alt' => 'Mehnaz Fatima Foundation Footer Logo',
            'phone' => '+92 (5811) 455-200',
            'email' => 'info@mehnazfatima.org',
            'address' => 'Mehnaz Fatima Foundation Complex, Near Serena Hotel, Jutial, Gilgit, Pakistan',
            'office_hours' => 'Mon – Fri 8:00 AM – 3:00 PM',
            'social_links' => [
                ['platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com', 'is_active' => true],
                ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com', 'is_active' => true],
                ['platform' => 'linkedin', 'label' => 'LinkedIn', 'url' => 'https://linkedin.com', 'is_active' => true],
                ['platform' => 'youtube', 'label' => 'YouTube', 'url' => 'https://youtube.com', 'is_active' => true],
            ],
            'stats_section_is_active' => true,
            'stats_section_kicker' => 'Statistics',
            'stats_section_title' => 'Some Statistics About MFF',
            'stats_section_description' => null,
            'stats' => [
                ['label' => 'Classrooms', 'value' => '30 +', 'icon' => 'building', 'icon_color' => '#EF7F2E', 'card_theme_color' => '#EF7F2E', 'card_bg_color' => '#ffffff', 'is_active' => true],
                ['label' => 'Alumni', 'value' => '900 +', 'icon' => 'graduation-cap', 'icon_color' => '#EF7F2E', 'card_theme_color' => '#EF7F2E', 'card_bg_color' => '#ffffff', 'is_active' => true],
                ['label' => 'Teachers', 'value' => '40+', 'icon' => 'teachers', 'icon_color' => '#EF7F2E', 'card_theme_color' => '#EF7F2E', 'card_bg_color' => '#ffffff', 'is_active' => true],
                ['label' => 'Students', 'value' => '700+', 'icon' => 'students', 'icon_color' => '#EF7F2E', 'card_theme_color' => '#EF7F2E', 'card_bg_color' => '#ffffff', 'is_active' => true],
            ],
            'impact_title' => 'Our Impact',
            'impact_subtitle' => "For over 15 years, we've been transforming lives through education. Here's the measurable impact we've made in our communities.",
            'impact_metrics' => [
                ['title' => 'Students Served', 'value' => '500+', 'description' => 'Children receiving quality education', 'icon' => 'users', 'color' => 'orange', 'is_active' => true],
                ['title' => 'Graduates', 'value' => '250+', 'description' => 'Successfully completed Programs', 'icon' => 'certificate', 'color' => 'green', 'is_active' => true],
                ['title' => 'Special Needs', 'value' => '50+', 'description' => 'Inclusive education support', 'icon' => 'heart', 'color' => 'orange', 'is_active' => true],
                ['title' => 'Years of Excellence', 'value' => '15+', 'description' => 'Serving the community since 2008', 'icon' => 'award', 'color' => 'green', 'is_active' => true],
                ['title' => 'Success Rate', 'value' => '95%', 'description' => 'Students showing improvement', 'icon' => 'trending-up', 'color' => 'orange', 'is_active' => true],
                ['title' => 'Locations', 'value' => '3', 'description' => 'Across Gilgit-Baltistan', 'icon' => 'map-pin', 'color' => 'green', 'is_active' => true],
            ],
            'partners_title' => 'Partners & Supporters',
            'partners_subtitle' => "For over 15 years, we've been transforming lives through education. Here's the measurable impact we've made in our communities.",
            'partners_is_active' => true,
            'turnstile_enabled' => false,
        ]);

        Cache::forever('site_settings', $setting->getRawOriginal());

        return $setting;
    }

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo) {
            return Storage::disk('public')->url($this->logo);
        }

        return asset('images/logo.png');
    }

    public function getFooterLogoUrlAttribute(): string
    {
        if ($this->footer_logo) {
            return Storage::disk('public')->url($this->footer_logo);
        }

        return $this->logo_url;
    }

    public function getFaviconUrlAttribute(): string
    {
        if ($this->favicon) {
            if (str_starts_with($this->favicon, 'http://') || str_starts_with($this->favicon, 'https://')) {
                return $this->favicon;
            }

            if (Storage::disk('public')->exists($this->favicon)) {
                return Storage::disk('public')->url($this->favicon);
            }

            if (file_exists(public_path($this->favicon))) {
                return asset($this->favicon);
            }

            return Storage::disk('public')->url($this->favicon);
        }

        if ($this->logo) {
            return $this->logo_url;
        }

        return asset('images/logo.png');
    }

    public function getPatronVideoPosterUrlAttribute(): string
    {
        if (blank($this->insights_patron_video_poster)) {
            return 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=1280&q=80';
        }

        if (str_starts_with($this->insights_patron_video_poster, 'http://') || str_starts_with($this->insights_patron_video_poster, 'https://')) {
            return $this->insights_patron_video_poster;
        }

        if (Storage::disk('public')->exists($this->insights_patron_video_poster)) {
            return Storage::disk('public')->url($this->insights_patron_video_poster);
        }

        if (file_exists(public_path($this->insights_patron_video_poster))) {
            return asset($this->insights_patron_video_poster);
        }

        return Storage::disk('public')->url($this->insights_patron_video_poster);
    }

    public function getPatronEmbedUrlAttribute(): string
    {
        if (blank($this->insights_patron_video_url)) {
            return 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1';
        }

        $url = trim($this->insights_patron_video_url);

        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $url, $matches)) {
            return 'https://www.youtube-nocookie.com/embed/'.$matches[1].'?autoplay=1';
        }

        return $url;
    }

    public function getAboutHeroBgImageUrlAttribute(): string
    {
        if (blank($this->about_hero_bg_image)) {
            return asset('images/about/about-hero-bg.png');
        }

        if (str_starts_with($this->about_hero_bg_image, 'http://') || str_starts_with($this->about_hero_bg_image, 'https://')) {
            return $this->about_hero_bg_image;
        }

        if (Storage::disk('public')->exists($this->about_hero_bg_image)) {
            return Storage::disk('public')->url($this->about_hero_bg_image);
        }

        if (file_exists(public_path($this->about_hero_bg_image))) {
            return asset($this->about_hero_bg_image);
        }

        return Storage::disk('public')->url($this->about_hero_bg_image);
    }

    public function getImpactHeroBgImageUrlAttribute(): string
    {
        if (blank($this->impact_hero_bg_image)) {
            return asset('images/bredcrum.jpg');
        }

        if (str_starts_with($this->impact_hero_bg_image, 'http://') || str_starts_with($this->impact_hero_bg_image, 'https://')) {
            return $this->impact_hero_bg_image;
        }

        if (Storage::disk('public')->exists($this->impact_hero_bg_image)) {
            return Storage::disk('public')->url($this->impact_hero_bg_image);
        }

        if (file_exists(public_path($this->impact_hero_bg_image))) {
            return asset($this->impact_hero_bg_image);
        }

        return Storage::disk('public')->url($this->impact_hero_bg_image);
    }

    public function getAboutIntroImageUrlAttribute(): string
    {
        if (blank($this->about_intro_image)) {
            return asset('images/about/about-intro-classroom.png');
        }

        if (str_starts_with($this->about_intro_image, 'http://') || str_starts_with($this->about_intro_image, 'https://')) {
            return $this->about_intro_image;
        }

        if (Storage::disk('public')->exists($this->about_intro_image)) {
            return Storage::disk('public')->url($this->about_intro_image);
        }

        if (file_exists(public_path($this->about_intro_image))) {
            return asset($this->about_intro_image);
        }

        return Storage::disk('public')->url($this->about_intro_image);
    }

    public function getAboutStoryImageUrlAttribute(): string
    {
        if (blank($this->about_story_image)) {
            return asset('images/about/about-story-history.png');
        }

        if (str_starts_with($this->about_story_image, 'http://') || str_starts_with($this->about_story_image, 'https://')) {
            return $this->about_story_image;
        }

        if (Storage::disk('public')->exists($this->about_story_image)) {
            return Storage::disk('public')->url($this->about_story_image);
        }

        if (file_exists(public_path($this->about_story_image))) {
            return asset($this->about_story_image);
        }

        return Storage::disk('public')->url($this->about_story_image);
    }

    public function getBlogHeroBgImageUrlAttribute(): string
    {
        if (blank($this->blog_hero_bg_image)) {
            if (file_exists(public_path('images/hero-education.jpg'))) {
                return asset('images/hero-education.jpg');
            }

            if (file_exists(public_path('images/about/about-hero-bg.png'))) {
                return asset('images/about/about-hero-bg.png');
            }

            return 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80';
        }

        if (str_starts_with($this->blog_hero_bg_image, 'http://') || str_starts_with($this->blog_hero_bg_image, 'https://')) {
            return $this->blog_hero_bg_image;
        }

        if (Storage::disk('public')->exists($this->blog_hero_bg_image)) {
            return Storage::disk('public')->url($this->blog_hero_bg_image);
        }

        if (file_exists(public_path($this->blog_hero_bg_image))) {
            return asset($this->blog_hero_bg_image);
        }

        return Storage::disk('public')->url($this->blog_hero_bg_image);
    }

    public function getTeamHeroBgImageUrlAttribute(): string
    {
        if (filled($this->team_hero_bg_image)) {
            if (str_starts_with($this->team_hero_bg_image, 'http://') || str_starts_with($this->team_hero_bg_image, 'https://')) {
                return $this->team_hero_bg_image;
            }

            if (Storage::disk('public')->exists($this->team_hero_bg_image)) {
                return Storage::disk('public')->url($this->team_hero_bg_image);
            }

            if (file_exists(public_path($this->team_hero_bg_image))) {
                return asset($this->team_hero_bg_image);
            }

            return Storage::disk('public')->url($this->team_hero_bg_image);
        }

        return $this->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    }

    public function getVideoGalleryHeroBgImageUrlAttribute(): string
    {
        if (filled($this->video_gallery_hero_bg_image)) {
            if (str_starts_with($this->video_gallery_hero_bg_image, 'http://') || str_starts_with($this->video_gallery_hero_bg_image, 'https://')) {
                return $this->video_gallery_hero_bg_image;
            }

            if (Storage::disk('public')->exists($this->video_gallery_hero_bg_image)) {
                return Storage::disk('public')->url($this->video_gallery_hero_bg_image);
            }

            if (file_exists(public_path($this->video_gallery_hero_bg_image))) {
                return asset($this->video_gallery_hero_bg_image);
            }

            return Storage::disk('public')->url($this->video_gallery_hero_bg_image);
        }

        return $this->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    }

    public function getGalleryHeroBgImageUrlAttribute(): string
    {
        if (filled($this->gallery_hero_bg_image)) {
            if (str_starts_with($this->gallery_hero_bg_image, 'http://') || str_starts_with($this->gallery_hero_bg_image, 'https://')) {
                return $this->gallery_hero_bg_image;
            }

            if (Storage::disk('public')->exists($this->gallery_hero_bg_image)) {
                return Storage::disk('public')->url($this->gallery_hero_bg_image);
            }

            if (file_exists(public_path($this->gallery_hero_bg_image))) {
                return asset($this->gallery_hero_bg_image);
            }

            return Storage::disk('public')->url($this->gallery_hero_bg_image);
        }

        return $this->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    }

    public function getMessagesHeroBgImageUrlAttribute(): string
    {
        if (filled($this->messages_hero_bg_image)) {
            if (str_starts_with($this->messages_hero_bg_image, 'http://') || str_starts_with($this->messages_hero_bg_image, 'https://')) {
                return $this->messages_hero_bg_image;
            }

            if (Storage::disk('public')->exists($this->messages_hero_bg_image)) {
                return Storage::disk('public')->url($this->messages_hero_bg_image);
            }

            if (file_exists(public_path($this->messages_hero_bg_image))) {
                return asset($this->messages_hero_bg_image);
            }

            return Storage::disk('public')->url($this->messages_hero_bg_image);
        }

        return asset('images/messages/message-breadcrumb.jpg');
    }

    public function getOrganogramHeroBgImageUrlAttribute(): string
    {
        if (filled($this->organogram_hero_bg_image)) {
            if (str_starts_with($this->organogram_hero_bg_image, 'http://') || str_starts_with($this->organogram_hero_bg_image, 'https://')) {
                return $this->organogram_hero_bg_image;
            }

            if (Storage::disk('public')->exists($this->organogram_hero_bg_image)) {
                return Storage::disk('public')->url($this->organogram_hero_bg_image);
            }

            if (file_exists(public_path($this->organogram_hero_bg_image))) {
                return asset($this->organogram_hero_bg_image);
            }

            return Storage::disk('public')->url($this->organogram_hero_bg_image);
        }

        return asset('images/bredcrum.jpg');
    }

    public function getDownloadsHeroBgImageUrlAttribute(): string
    {
        if (filled($this->downloads_hero_bg_image)) {
            if (str_starts_with($this->downloads_hero_bg_image, 'http://') || str_starts_with($this->downloads_hero_bg_image, 'https://')) {
                return $this->downloads_hero_bg_image;
            }

            if (Storage::disk('public')->exists($this->downloads_hero_bg_image)) {
                return Storage::disk('public')->url($this->downloads_hero_bg_image);
            }

            if (file_exists(public_path($this->downloads_hero_bg_image))) {
                return asset($this->downloads_hero_bg_image);
            }

            return Storage::disk('public')->url($this->downloads_hero_bg_image);
        }

        return asset('images/bredcrum.jpg');
    }

    public function getEffectiveTurnstileSiteKeyAttribute(): ?string
    {
        return app(TurnstileService::class)->resolveSiteKey(null, $this);
    }

    public function getEffectiveTurnstileSecretKeyAttribute(): ?string
    {
        return app(TurnstileService::class)->resolveSecretKey(null, $this);
    }

    public function shouldRenderTurnstileWidget(): bool
    {
        return app(TurnstileService::class)->shouldRenderWidget(
            customEnabled: null,
            customSiteKey: null,
            siteSettings: $this,
        );
    }

    public function isTurnstileActive(): bool
    {
        return app(TurnstileService::class)->isActive(
            customEnabled: null,
            customSiteKey: null,
            customSecretKey: null,
            siteSettings: $this,
        );
    }
}
