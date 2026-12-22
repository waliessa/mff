<?php

namespace App\Models;

use Database\Factories\GalleryImageFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class GalleryImage extends Model
{
    /** @use HasFactory<GalleryImageFactory> */
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_taken' => 'date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<GalleryCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    /**
     * Resolve the full image URL.
     */
    public function imageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (blank($this->image)) {
                return asset('images/logo.png');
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
        });
    }

    /**
     * Resolve category name safely.
     */
    public function categoryName(): Attribute
    {
        return Attribute::get(fn (): string => $this->category?->name ?? 'General');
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
        return $query->orderBy('sort_order')
            ->orderByDesc('is_featured')
            ->orderByDesc('date_taken')
            ->orderByDesc('id');
    }

    public function scopeCategory(Builder $query, string|int $category): Builder
    {
        if (is_numeric($category)) {
            return $query->where('gallery_category_id', (int) $category);
        }

        return $query->whereHas('category', fn ($q) => $q->where('slug', $category));
    }
}
