<?php

namespace App\Models;

use Database\Factories\OrganogramNodeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class OrganogramNode extends Model
{
    /** @use HasFactory<OrganogramNodeFactory> */
    use HasFactory;

    public const TIER_PATRONS = 1;

    public const TIER_BOD = 2;

    public const TIER_CEO = 3;

    public const TIER_DEPARTMENTS = 4;

    public const TIER_MANAGEMENT = 5;

    public const TIER_TEAMS = 6;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tier' => 'integer',
            'members' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function tierOptions(): array
    {
        return [
            self::TIER_PATRONS => 'Tier 1 — Patrons (Advisory)',
            self::TIER_BOD => 'Tier 2 — Board of Directors (BoD)',
            self::TIER_CEO => 'Tier 3 — Chief Executive Officer (CEO)',
            self::TIER_DEPARTMENTS => 'Tier 4 — Directors / Branch Heads (Optional)',
            self::TIER_MANAGEMENT => 'Tier 5 — Departments / Sections & Teams (Optional)',
            self::TIER_TEAMS => 'Tier 6 — Sub-Units / Field & Support Teams (Optional)',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('tier')->orderBy('sort_order')->orderBy('id');
    }

    public function scopeTier(Builder $query, int $tier): Builder
    {
        return $query->where('tier', $tier);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (blank($this->avatar)) {
            if (filled($this->name)) {
                return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=2AAC59&color=ffffff&bold=true';
            }

            return null;
        }

        if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
            return $this->avatar;
        }

        if (Storage::disk('public')->exists($this->avatar)) {
            return Storage::disk('public')->url($this->avatar);
        }

        if (file_exists(public_path($this->avatar))) {
            return asset($this->avatar);
        }

        return Storage::disk('public')->url($this->avatar);
    }

    public function getFormattedTierAttribute(): string
    {
        return self::tierOptions()[$this->tier] ?? 'Tier '.$this->tier;
    }
}
