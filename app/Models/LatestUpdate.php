<?php

namespace App\Models;

use Database\Factories\LatestUpdateFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LatestUpdate extends Model
{
    /** @use HasFactory<LatestUpdateFactory> */
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $model): void {
            if (blank($model->slug) && filled($model->title)) {
                $baseSlug = Str::slug($model->title);
                $model->slug = $baseSlug ?: 'update-'.time();
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('event_date')->orderByDesc('id');
    }

    public function getImageUrlAttribute(): string
    {
        if (blank($this->image)) {
            return 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80';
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

    public function getFormattedDateAttribute(): string
    {
        if ($this->event_date) {
            return $this->event_date->format('M d, Y');
        }

        return $this->created_at ? $this->created_at->format('M d, Y') : '';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
