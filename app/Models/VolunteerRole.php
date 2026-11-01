<?php

namespace App\Models;

use Database\Factories\VolunteerRoleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class VolunteerRole extends Model
{
    /** @use HasFactory<VolunteerRoleFactory> */
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getIconImageUrlAttribute(): ?string
    {
        if (blank($this->icon_image)) {
            return null;
        }

        if (str_starts_with($this->icon_image, 'http://') || str_starts_with($this->icon_image, 'https://')) {
            return $this->icon_image;
        }

        if (Storage::disk('public')->exists($this->icon_image)) {
            return Storage::disk('public')->url($this->icon_image);
        }

        if (file_exists(public_path($this->icon_image))) {
            return asset($this->icon_image);
        }

        return Storage::disk('public')->url($this->icon_image);
    }
}
