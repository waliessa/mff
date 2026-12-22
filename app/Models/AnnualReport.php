<?php

namespace App\Models;

use Database\Factories\AnnualReportFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AnnualReport extends Model
{
    /** @use HasFactory<AnnualReportFactory> */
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
        return $query->orderByDesc('year')->orderBy('sort_order')->orderBy('id');
    }

    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function getFileUrlAttribute(): ?string
    {
        if (blank($this->file)) {
            return $this->external_url;
        }

        if (str_starts_with($this->file, 'http://') || str_starts_with($this->file, 'https://')) {
            return $this->file;
        }

        if (Storage::disk('public')->exists($this->file)) {
            return Storage::disk('public')->url($this->file);
        }

        if (file_exists(public_path($this->file))) {
            return asset($this->file);
        }

        return Storage::disk('public')->url($this->file);
    }

    public function getViewUrlAttribute(): ?string
    {
        if (filled($this->file) && $this->exists) {
            return route('reports.view', $this);
        }

        return $this->external_url ?? $this->file_url;
    }

    public function getDownloadUrlAttribute(): ?string
    {
        if (filled($this->file) && $this->exists) {
            return route('reports.download', $this);
        }

        return $this->external_url ?? $this->file_url;
    }

    public function getHasFileAttribute(): bool
    {
        return filled($this->file) || filled($this->external_url);
    }

    public function getReportCardAttribute(): string
    {
        return $this->title;
    }

    public function getFileFormatAttribute(): string
    {
        if (filled($this->file)) {
            $ext = strtoupper(pathinfo($this->file, PATHINFO_EXTENSION));

            return $ext ?: 'PDF';
        }

        if (filled($this->external_url)) {
            return 'ONLINE';
        }

        return 'PDF';
    }

    public function getFileSizeAttribute(): ?string
    {
        if (filled($this->file) && Storage::disk('public')->exists($this->file)) {
            $bytes = Storage::disk('public')->size($this->file);
            if ($bytes >= 1048576) {
                return round($bytes / 1048576, 1).' MB';
            }
            if ($bytes >= 1024) {
                return round($bytes / 1024, 0).' KB';
            }

            return $bytes.' B';
        }

        return null;
    }
}
