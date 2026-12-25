<?php

namespace App\Models;

use Database\Factories\CustomPageFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomPage extends Model
{
    /** @use HasFactory<CustomPageFactory> */
    use HasFactory;

    protected $table = 'custom_pages';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'appended_components' => 'array',
            'sidebar_widgets' => 'array',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $model): void {
            if (blank($model->slug) && filled($model->title)) {
                $baseSlug = Str::slug($model->title);
                $model->slug = $baseSlug ?: 'page-'.time();
            }

            if ($model->is_published && blank($model->published_at)) {
                $model->published_at = now();
            }

            // Strip empty tags so "<p></p>" or whitespace is saved as null (while keeping media/table blocks)
            if (! self::hasMeaningfulHtml($model->sidebar_content)) {
                $model->sidebar_content = null;
            }
        });
    }

    public static function hasMeaningfulHtml(?string $html): bool
    {
        if (blank($html)) {
            return false;
        }

        if (filled(trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')))) {
            return true;
        }

        return (bool) preg_match('/<(img|iframe|video|audio|hr|table)\b/i', $html);
    }

    public function getHasSidebarContentAttribute(): bool
    {
        return self::hasMeaningfulHtml($this->sidebar_content);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->image)) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (Storage::disk('public')->exists($this->image)) {
            return Storage::disk('public')->url($this->image);
        }

        if (file_exists(public_path($this->image))) {
            return asset($this->image);
        }

        return Storage::disk('public')->url($this->image);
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

        $siteSetting = rescue(fn () => SiteSetting::current(), null, false);

        return $siteSetting?->blog_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    }

    public function getHasFileAttachmentAttribute(): bool
    {
        if (blank($this->file_attachment)) {
            return false;
        }

        if (str_starts_with($this->file_attachment, 'http://') || str_starts_with($this->file_attachment, 'https://')) {
            return true;
        }

        return Storage::disk('public')->exists($this->file_attachment)
            || Storage::disk('local')->exists($this->file_attachment)
            || file_exists(public_path($this->file_attachment));
    }

    public function getFileAttachmentUrlAttribute(): ?string
    {
        if (! $this->has_file_attachment) {
            return null;
        }

        if (str_starts_with($this->file_attachment, 'http://') || str_starts_with($this->file_attachment, 'https://')) {
            return $this->file_attachment;
        }

        return route('pages.download', $this->slug);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
