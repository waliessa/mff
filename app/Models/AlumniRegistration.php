<?php

namespace App\Models;

use Database\Factories\AlumniRegistrationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AlumniRegistration extends Model
{
    /** @use HasFactory<AlumniRegistrationFactory> */
    use HasFactory;

    protected $table = 'alumni_registrations';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'volunteer_with_mff' => 'boolean',
            'publish_story_consent' => 'boolean',
        ];
    }

    public static function genderOptions(): array
    {
        return [
            'Male' => 'Male',
            'Female' => 'Female',
            'Other' => 'Other',
        ];
    }

    public static function fieldOptions(): array
    {
        return [
            'Rehabilitation' => 'Rehabilitation',
            'Inclusive Education' => 'Inclusive Education',
            'Early Childhood Development' => 'Early Childhood Development (ECD)',
            'Healthcare & Medicine' => 'Healthcare & Medicine',
            'Engineering & Technology' => 'Engineering & Technology',
            'Social Sciences & Humanities' => 'Social Sciences & Humanities',
            'Business & Administration' => 'Business & Administration',
            'Other' => 'Other',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            'pending' => 'Pending Review',
            'approved' => 'Approved',
            'archived' => 'Archived',
        ];
    }

    /**
     * Public URL for the uploaded photo if provided.
     */
    public function photoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (blank($this->photo)) {
                return null;
            }

            if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
                return $this->photo;
            }

            if (Storage::disk('public')->exists($this->photo)) {
                return Storage::disk('public')->url($this->photo);
            }

            if (file_exists(public_path($this->photo))) {
                return asset($this->photo);
            }

            return Storage::disk('public')->url($this->photo);
        });
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }
}
