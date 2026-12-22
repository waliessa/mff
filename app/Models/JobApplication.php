<?php

namespace App\Models;

use Database\Factories\JobApplicationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class JobApplication extends Model
{
    /** @use HasFactory<JobApplicationFactory> */
    use HasFactory;

    protected $table = 'job_applications';

    protected $guarded = [];

    /**
     * The job listing this application is for.
     *
     * @return BelongsTo<JobListing, $this>
     */
    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class, 'job_listing_id');
    }

    public static function statusOptions(): array
    {
        return [
            'pending' => 'Pending Review',
            'reviewed' => 'Reviewed',
            'shortlisted' => 'Shortlisted',
            'rejected' => 'Rejected',
        ];
    }

    /**
     * Public URL for the candidate resume/CV document.
     */
    public function resumeUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (blank($this->resume_path)) {
                return null;
            }

            if (str_starts_with($this->resume_path, 'http://') || str_starts_with($this->resume_path, 'https://')) {
                return $this->resume_path;
            }

            if (Storage::disk('public')->exists($this->resume_path)) {
                return Storage::disk('public')->url($this->resume_path);
            }

            if (file_exists(public_path($this->resume_path))) {
                return asset($this->resume_path);
            }

            return Storage::disk('public')->url($this->resume_path);
        });
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeShortlisted(Builder $query): Builder
    {
        return $query->where('status', 'shortlisted');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }
}
