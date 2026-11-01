<?php

namespace App\Models;

use Database\Factories\PostCategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostCategory extends Model
{
    /** @use HasFactory<PostCategoryFactory> */
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $model): void {
            if (blank($model->slug) && filled($model->title)) {
                $baseSlug = Str::slug($model->title);
                $model->slug = $baseSlug ?: 'category-'.time();
            }
        });
    }

    /**
     * @return HasMany<Post, $this>
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'post_category_id')->orderBy('sort_order');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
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

    public function getBreadcrumbImageUrlAttribute(): ?string
    {
        if (blank($this->breadcrumb_image)) {
            return null;
        }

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
}
