<?php

namespace App\Models;

use Database\Factories\SliderFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Slider extends Model
{
    /** @use HasFactory<SliderFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'badge',
        'badge_icon',
        'title',
        'description',
        'image',
        'overlay_style',
        'primary_button_label',
        'primary_button_url',
        'secondary_button_label',
        'secondary_button_url',
        'sort_order',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Scope a query to only include active slides.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to sort slides by their designated order.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Get the public URL for the slider background image.
     */
    public function getImageUrlAttribute(): string
    {
        if (blank($this->image)) {
            return asset('images/slider-1-bg.jpg');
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
     * Get rendered SVG markup for the badge icon.
     */
    public function getBadgeIconSvgAttribute(): string
    {
        $defaultSvg = '<svg class="w-3.5 h-3.5 text-primary text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>';

        if (blank($this->badge_icon)) {
            return $defaultSvg;
        }

        if (str_starts_with(trim($this->badge_icon), '<svg')) {
            return $this->badge_icon;
        }

        $iconName = str_starts_with($this->badge_icon, 'heroicon-')
            ? $this->badge_icon
            : 'heroicon-o-'.ltrim($this->badge_icon, 'o-');

        try {
            return svg($iconName, 'w-3.5 h-3.5 text-primary text-[#EF7F2E]')->toHtml();
        } catch (\Throwable) {
            return $defaultSvg;
        }
    }
}
