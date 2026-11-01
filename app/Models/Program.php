<?php

namespace App\Models;

use Database\Factories\ProgramFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Program extends Model
{
    /** @use HasFactory<ProgramFactory> */
    use HasFactory;

    protected $fillable = [
        'program_category_id',
        'title',
        'slug',
        'summary',
        'show_breadcrumb_banner',
        'breadcrumb_banner_image',
        'breadcrumb_banner_title',
        'breadcrumb_banner_subtitle',
        'breadcrumb_banner_overlay',
        'image',
        'icon',
        'badge',
        'color',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'show_breadcrumb_banner' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<ProgramCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProgramCategory::class, 'program_category_id');
    }

    /**
     * @return HasMany<ProgramDetail, $this>
     */
    public function details(): HasMany
    {
        return $this->hasMany(ProgramDetail::class, 'program_id')->orderBy('display_order');
    }

    /**
     * Formatted public URL for the program main image.
     */
    protected function formattedImageUrl(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if (blank($this->image)) {
                    return asset('images/cause-education.jpg');
                }

                if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                    return $this->image;
                }

                if (str_starts_with($this->image, '/')) {
                    return asset(ltrim($this->image, '/'));
                }

                return Storage::disk('public')->url($this->image);
            }
        );
    }

    /**
     * Formatted public URL for the breadcrumb banner image.
     */
    protected function formattedBreadcrumbBannerUrl(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $banner = $this->breadcrumb_banner_image
                    ?: $this->category?->banner_image
                    ?: $this->image;

                if (blank($banner)) {
                    return asset('images/cause-education.jpg');
                }

                if (str_starts_with($banner, 'http://') || str_starts_with($banner, 'https://')) {
                    return $banner;
                }

                if (str_starts_with($banner, '/')) {
                    return asset(ltrim($banner, '/'));
                }

                return Storage::disk('public')->url($banner);
            }
        );
    }
}
