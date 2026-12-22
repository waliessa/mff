<?php

namespace App\Models;

use Database\Factories\JobListingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class JobListing extends Model
{
    /** @use HasFactory<JobListingFactory> */
    use HasFactory;

    protected $table = 'job_listings';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'posted_date' => 'date',
            'closing_date' => 'date',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'auto_archive_on_close' => 'boolean',
            'positions_count' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (JobListing $job) {
            if (blank($job->slug)) {
                $job->slug = Str::slug($job->title);
                $originalSlug = $job->slug;
                $counter = 1;

                while (static::where('slug', $job->slug)->exists()) {
                    $job->slug = $originalSlug.'-'.$counter++;
                }
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Applications submitted for this job listing.
     *
     * @return HasMany<JobApplication, $this>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class, 'job_listing_id');
    }

    public static function departmentOptions(): array
    {
        return [
            'Special Education' => 'Special Education',
            'Rehabilitation & Therapies' => 'Rehabilitation & Therapies',
            'Early Childhood Development' => 'Early Childhood Development (ECD)',
            'Inclusive Schooling' => 'Inclusive Schooling',
            'Administration & Operations' => 'Administration & Operations',
            'Finance & Accounts' => 'Finance & Accounts',
            'Information Technology' => 'Information Technology',
            'Executive & Leadership' => 'Executive & Leadership',
        ];
    }

    public static function employmentTypeOptions(): array
    {
        return [
            'Full-time' => 'Full-time',
            'Part-time' => 'Part-time',
            'Contract' => 'Contractual / Project-based',
            'Visiting' => 'Visiting / Consultant',
            'Internship' => 'Internship / Trainee',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            'open' => 'Open / Accepting Applications',
            'closed' => 'Closed',
            'archived' => 'Archived',
        ];
    }

    /**
     * Determine if the job vacancy is closed or expired.
     */
    public function isClosed(): bool
    {
        if ($this->status === 'closed' || $this->status === 'archived') {
            return true;
        }

        if ($this->closing_date instanceof Carbon && $this->closing_date->endOfDay()->isPast()) {
            return true;
        }

        return false;
    }

    /**
     * Determine if the job is active and currently accepting applications.
     */
    public function isOpen(): bool
    {
        return $this->is_active && ! $this->isClosed() && $this->status === 'open';
    }

    /**
     * Number of calendar days left until the application deadline.
     */
    public function daysRemaining(): ?int
    {
        if (! $this->closing_date instanceof Carbon) {
            return null;
        }

        if ($this->isClosed()) {
            return 0;
        }

        return (int) max(0, now()->startOfDay()->diffInDays($this->closing_date->endOfDay(), false));
    }

    /**
     * Public URL for downloadable PDF application form / TORs.
     */
    public function attachmentFileUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (blank($this->attachment_form_url)) {
                return null;
            }

            if (str_starts_with($this->attachment_form_url, 'http://') || str_starts_with($this->attachment_form_url, 'https://')) {
                return $this->attachment_form_url;
            }

            if (Storage::disk('public')->exists($this->attachment_form_url)) {
                return Storage::disk('public')->url($this->attachment_form_url);
            }

            if (file_exists(public_path($this->attachment_form_url))) {
                return asset($this->attachment_form_url);
            }

            return Storage::disk('public')->url($this->attachment_form_url);
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where('status', 'open')
            ->whereDate('closing_date', '>=', now()->toDateString());
    }

    public function scopeClosedOrArchived(Builder $query): Builder
    {
        return $query->where(function (Builder $sub) {
            $sub->where('status', 'closed')
                ->orWhere('status', 'archived')
                ->orWhereDate('closing_date', '<', now()->toDateString());
        });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderByDesc('posted_date');
    }
}
