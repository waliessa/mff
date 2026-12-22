<?php

namespace App\Models;

use Database\Factories\ProgramDetailFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProgramDetail extends Model
{
    /** @use HasFactory<ProgramDetailFactory> */
    use HasFactory;

    protected $fillable = [
        'program_id',
        'title',
        'subtitle',
        'content',
        'description_items',
        'layout_style',
        'image',
        'images',
        'badges',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'description_items' => 'array',
        'images' => 'array',
        'badges' => 'array',
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * @return BelongsTo<Program, $this>
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    /**
     * Formatted public URL for the main single image.
     */
    protected function formattedImageUrl(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                if (blank($this->image)) {
                    return null;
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
     * Formatted URLs for the multiple images array.
     */
    protected function formattedImages(): Attribute
    {
        return Attribute::make(
            get: function (): array {
                if (empty($this->images) || ! is_array($this->images)) {
                    return [];
                }

                return array_map(function ($img): string {
                    if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                        return $img;
                    }

                    if (str_starts_with($img, '/')) {
                        return asset(ltrim($img, '/'));
                    }

                    return Storage::disk('public')->url($img);
                }, $this->images);
            }
        );
    }
}
