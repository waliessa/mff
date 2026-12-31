<?php

namespace App\Models;

use Database\Factories\DonorFeedbackFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorFeedback extends Model
{
    /** @use HasFactory<DonorFeedbackFactory> */
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'donation_amount' => 'decimal:2',
            'post_amount' => 'boolean',
            'post_name' => 'boolean',
            'is_approved' => 'boolean',
            'is_read' => 'boolean',
        ];
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('is_approved', true);
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('is_read', false);
    }

    public function scopeRecent(Builder $query): Builder
    {
        return $query->latest();
    }

    public function getPublicDisplayNameAttribute(): string
    {
        if ($this->post_name && filled($this->donor_name)) {
            return (string) $this->donor_name;
        }

        return 'Anonymous Supporter';
    }

    public function getFormattedAmountAttribute(): ?string
    {
        if (! $this->post_amount || $this->donation_amount === null) {
            return null;
        }

        $numeric = (float) $this->donation_amount;
        $formatted = fmod($numeric, 1.0) === 0.0
            ? number_format($numeric, 0)
            : number_format($numeric, 2);

        $currency = filled($this->currency) ? strtoupper((string) $this->currency) : 'PKR';

        return "{$currency} {$formatted}";
    }

    public function getTributeLabelAttribute(): ?string
    {
        return match ($this->tribute_type) {
            'honor' => 'In Honor of',
            'remember' => 'In Memory of',
            default => null,
        };
    }

    public function getInitialsAttribute(): string
    {
        if (! $this->post_name || blank($this->donor_name)) {
            return '♥';
        }

        $parts = preg_split('/\s+/', trim((string) $this->donor_name)) ?: [];
        $initials = collect($parts)
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : '♥';
    }
}
