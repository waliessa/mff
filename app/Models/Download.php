<?php

namespace App\Models;

use Database\Factories\DownloadFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Download extends Model
{
    /** @use HasFactory<DownloadFactory> */
    use HasFactory;

    protected $guarded = [];

    /**
     * Common categories for downloadable files and forms.
     */
    public const CATEGORY_ADMISSION = 'Admission Form';

    public const CATEGORY_JOB = 'Job Application Form';

    public const CATEGORY_ACADEMIC = 'Academic & Student Form';

    public const CATEGORY_PROCUREMENT = 'Tender & Procurement';

    public const CATEGORY_CIRCULAR = 'Policy & Circular';

    public const CATEGORY_GENERAL = 'General Document';

    /**
     * @return array<string, string>
     */
    public static function categoryOptions(): array
    {
        return [
            self::CATEGORY_ADMISSION => 'Admission Form',
            self::CATEGORY_JOB => 'Job Application Form',
            self::CATEGORY_ACADEMIC => 'Academic & Student Form',
            self::CATEGORY_PROCUREMENT => 'Tender & Procurement',
            self::CATEGORY_CIRCULAR => 'Policy & Circular',
            self::CATEGORY_GENERAL => 'General Document',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Download $download) {
            if (blank($download->slug)) {
                $baseSlug = Str::slug($download->title);
                $download->slug = $baseSlug ?: Str::random(8);
            }

            if (filled($download->file_path)) {
                if (blank($download->file_extension)) {
                    $download->file_extension = strtolower(pathinfo($download->file_path, PATHINFO_EXTENSION));
                }

                if (blank($download->file_name)) {
                    $download->file_name = pathinfo($download->file_path, PATHINFO_BASENAME);
                }

                if (blank($download->file_size)) {
                    try {
                        if (Storage::disk('public')->exists($download->file_path)) {
                            $download->file_size = Storage::disk('public')->size($download->file_path);
                        }
                    } catch (\Throwable) {
                        // Ignore file size check errors on remote/unreachable disks
                    }
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'download_count' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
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
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function getFileUrlAttribute(): ?string
    {
        if (blank($this->file_path)) {
            return null;
        }

        if (str_starts_with($this->file_path, 'http://') || str_starts_with($this->file_path, 'https://')) {
            return $this->file_path;
        }

        return Storage::disk('public')->url($this->file_path);
    }

    public function getViewUrlAttribute(): string
    {
        if ($this->exists) {
            return route('downloads.view', $this);
        }

        return $this->file_url ?? '#';
    }

    public function getDownloadUrlAttribute(): string
    {
        if ($this->exists) {
            return route('downloads.download', $this);
        }

        return $this->file_url ?? '#';
    }

    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = (int) $this->file_size;

        if ($bytes <= 0) {
            return '';
        }

        if ($bytes < 1024) {
            return $bytes.' B';
        }

        if ($bytes < 1048576) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / 1048576, 2).' MB';
    }

    public function getFileTypeBadgeAttribute(): string
    {
        $ext = $this->file_extension ?: pathinfo($this->file_path ?? '', PATHINFO_EXTENSION);

        return strtoupper($ext ?: 'FILE');
    }

    public function getIsPdfAttribute(): bool
    {
        $ext = $this->file_extension ?: pathinfo($this->file_path ?? '', PATHINFO_EXTENSION);

        return strtolower($ext) === 'pdf';
    }
}
