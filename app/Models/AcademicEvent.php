<?php

namespace App\Models;

use Database\Factories\AcademicEventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AcademicEvent extends Model
{
    /** @use HasFactory<AcademicEventFactory> */
    use HasFactory;

    public const CATEGORY_ACADEMIC = 'academic';
    public const CATEGORY_HOLIDAY = 'holiday';
    public const CATEGORY_EXAM = 'exam';
    public const CATEGORY_SPORTS = 'sports';
    public const CATEGORY_MEETING = 'meeting';
    public const CATEGORY_CELEBRATION = 'celebration';
    public const CATEGORY_ADMISSION = 'admission';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_all_day' => 'boolean',
            'is_highlighted' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (AcademicEvent $event): void {
            if (blank($event->slug)) {
                $base = Str::slug($event->title);
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$base}-{$i}";
                    $i++;
                }
                $event->slug = $slug;
            }
        });
    }

    public static function categories(): array
    {
        return [
            self::CATEGORY_ACADEMIC => 'Academic Milestone / Term',
            self::CATEGORY_HOLIDAY => 'Public Holiday / Break',
            self::CATEGORY_EXAM => 'Examinations & Assessments',
            self::CATEGORY_SPORTS => 'Sports & Co-Curricular',
            self::CATEGORY_CELEBRATION => 'School Functions & Events',
            self::CATEGORY_MEETING => 'Parent-Teacher & Faculty Meetings',
            self::CATEGORY_ADMISSION => 'Admissions & Enrollment',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('start_date')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function scopeHighlighted(Builder $query): Builder
    {
        return $query->where('is_highlighted', true);
    }

    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('start_date', '>=', Carbon::today())
                ->orWhere(function (Builder $sub) {
                    $sub->whereNotNull('end_date')
                        ->where('end_date', '>=', Carbon::today());
                });
        });
    }

    public function scopeForMonth(Builder $query, int $year, int $month): Builder
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = Carbon::create($year, $month, 1)->endOfMonth();

        return $query->where(function (Builder $q) use ($start, $end) {
            $q->whereBetween('start_date', [$start, $end])
                ->orWhereBetween('end_date', [$start, $end])
                ->orWhere(function (Builder $sub) use ($start, $end) {
                    $sub->where('start_date', '<=', $start)
                        ->where('end_date', '>=', $end);
                });
        });
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::categories()[$this->category] ?? ucfirst($this->category);
    }

    public function getEffectiveColorAttribute(): string
    {
        if (filled($this->color)) {
            return $this->color;
        }

        return match ($this->category) {
            self::CATEGORY_HOLIDAY => '#2AAC59', // MFF Green
            self::CATEGORY_EXAM => '#E11D48', // Rose / Red
            self::CATEGORY_ACADEMIC => '#EF7F2E', // MFF Orange
            self::CATEGORY_SPORTS => '#2563EB', // Blue
            self::CATEGORY_CELEBRATION => '#9333EA', // Purple
            self::CATEGORY_MEETING => '#0D9488', // Teal
            self::CATEGORY_ADMISSION => '#D97706', // Amber
            default => '#EF7F2E',
        };
    }

    public function getIsMultiDayAttribute(): bool
    {
        return $this->end_date !== null && ! $this->start_date->isSameDay($this->end_date);
    }

    public function getFormattedDateRangeAttribute(): string
    {
        if (! $this->start_date) {
            return '';
        }

        if (! $this->is_multi_day) {
            return $this->start_date->format('M d, Y');
        }

        if ($this->start_date->isSameMonth($this->end_date)) {
            return $this->start_date->format('M d') . ' – ' . $this->end_date->format('d, Y');
        }

        if ($this->start_date->isSameYear($this->end_date)) {
            return $this->start_date->format('M d') . ' – ' . $this->end_date->format('M d, Y');
        }

        return $this->start_date->format('M d, Y') . ' – ' . $this->end_date->format('M d, Y');
    }

    public function getFormattedTimingAttribute(): ?string
    {
        if ($this->is_all_day) {
            return 'All Day';
        }

        if (blank($this->start_time)) {
            return null;
        }

        $formatted = Carbon::parse($this->start_time)->format('g:i A');

        if (filled($this->end_time)) {
            $formatted .= ' – ' . Carbon::parse($this->end_time)->format('g:i A');
        }

        return $formatted;
    }

    public function getHasAttachmentAttribute(): bool
    {
        return filled($this->attachment_path);
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        if (blank($this->attachment_path)) {
            return null;
        }

        if (str_starts_with($this->attachment_path, 'http://') || str_starts_with($this->attachment_path, 'https://')) {
            return $this->attachment_path;
        }

        if (Storage::disk('public')->exists($this->attachment_path)) {
            return Storage::disk('public')->url($this->attachment_path);
        }

        if (file_exists(public_path($this->attachment_path))) {
            return asset($this->attachment_path);
        }

        return asset('storage/' . ltrim($this->attachment_path, '/'));
    }
}
