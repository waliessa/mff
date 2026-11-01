<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $model): void {
            if (blank($model->slug) && filled($model->title)) {
                $baseSlug = Str::slug($model->title);
                $model->slug = $baseSlug ?: 'post-'.time();
            }
        });
    }

    /**
     * @return BelongsTo<PostCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }

    /**
     * Alias for category relation.
     *
     * @return BelongsTo<PostCategory, $this>
     */
    public function postCategory(): BelongsTo
    {
        return $this->category();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('date')->orderByDesc('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->image)) {
            return asset('images/about/about-intro-classroom.png');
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

    public function getBreadcrumbImageUrlAttribute(): ?string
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

        // Fallback to category breadcrumb image if available
        if ($this->relationLoaded('category') && $this->category?->breadcrumb_image_url) {
            return $this->category->breadcrumb_image_url;
        }

        return null;
    }
}
