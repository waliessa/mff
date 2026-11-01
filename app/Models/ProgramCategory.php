<?php

namespace App\Models;

use Database\Factories\ProgramCategoryFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class ProgramCategory extends Model
{
    /** @use HasFactory<ProgramCategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'banner_image',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * @return HasMany<Program, $this>
     */
    public function programs(): HasMany
    {
        return $this->hasMany(Program::class, 'program_category_id')->orderBy('sort_order');
    }

    /**
     * Formatted public URL for the category banner image.
     */
    protected function formattedBannerImageUrl(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                if (blank($this->banner_image)) {
                    return null;
                }

                if (str_starts_with($this->banner_image, 'http://') || str_starts_with($this->banner_image, 'https://')) {
                    return $this->banner_image;
                }

                if (str_starts_with($this->banner_image, '/')) {
                    return asset(ltrim($this->banner_image, '/'));
                }

                return Storage::disk('public')->url($this->banner_image);
            }
        );
    }
}
