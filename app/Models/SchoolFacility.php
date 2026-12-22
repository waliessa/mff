<?php

namespace App\Models;

use Database\Factories\SchoolFacilityFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SchoolFacility extends Model
{
    /** @use HasFactory<SchoolFacilityFactory> */
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'images' => 'array',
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
                $model->slug = $baseSlug ?: 'facility-'.time();
            }
        });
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
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getImageUrlAttribute(): string
    {
        if (blank($this->image)) {
            return asset('images/facilities/default-facility.jpg');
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

    /**
     * @return array<int, string>
     */
    public function getFormattedImagesAttribute(): array
    {
        if (empty($this->images) || ! is_array($this->images)) {
            return [];
        }

        $urls = [];

        foreach ($this->images as $img) {
            if (blank($img) || ! is_string($img)) {
                continue;
            }

            if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                $urls[] = $img;
            } elseif (Storage::disk('public')->exists($img)) {
                $urls[] = Storage::disk('public')->url($img);
            } elseif (file_exists(public_path(ltrim($img, '/')))) {
                $urls[] = asset(ltrim($img, '/'));
            } else {
                $urls[] = Storage::disk('public')->url($img);
            }
        }

        return $urls;
    }

    /**
     * Combined list of main photograph followed by additional gallery photos.
     *
     * @return array<int, string>
     */
    public function getGalleryImagesAttribute(): array
    {
        $gallery = [];

        if (filled($this->image)) {
            $gallery[] = $this->image_url;
        }

        foreach ($this->formatted_images as $url) {
            if (! in_array($url, $gallery, true)) {
                $gallery[] = $url;
            }
        }

        if (empty($gallery)) {
            $gallery[] = $this->image_url;
        }

        return $gallery;
    }

    public function getExcerptAttribute(): string
    {
        if (blank($this->description)) {
            return '';
        }

        return Str::limit(strip_tags($this->description), 160);
    }
}
