<?php

namespace App\Models;

use Database\Factories\MessageFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Message extends Model
{
    /** @use HasFactory<MessageFactory> */
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $model): void {
            if (blank($model->slug) && filled($model->title)) {
                $baseSlug = Str::slug($model->title);
                $model->slug = $baseSlug ?: 'message-'.time();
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
            return asset('images/default-image.jpg');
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

    public function getExcerptAttribute(): string
    {
        $plain = trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $this->message)));

        return Str::limit($plain, 180);
    }
}
