<?php

namespace App\Models;

use Database\Factories\TeamMemberFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeamMember extends Model
{
    /** @use HasFactory<TeamMemberFactory> */
    use HasFactory;

    protected $table = 'team_members';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expertise_areas' => 'array',
            'achievements' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $model): void {
            if (blank($model->slug) && filled($model->name)) {
                $baseSlug = Str::slug($model->name);
                $model->slug = $baseSlug ?: 'member-'.time();
            }
        });
    }

    /**
     * @return BelongsToMany<TeamCategory, $this>
     */
    public function teamCategories(): BelongsToMany
    {
        return $this->belongsToMany(TeamCategory::class, 'team_category_team_member')
            ->withTimestamps()
            ->orderBy('team_categories.sort_order')
            ->orderBy('team_categories.name');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeForCategory(Builder $query, string|int|TeamCategory $category): Builder
    {
        return $query->whereHas('teamCategories', function (Builder $categoryQuery) use ($category): void {
            if ($category instanceof TeamCategory) {
                $categoryQuery->where('team_categories.id', $category->id);
            } elseif (is_int($category)) {
                $categoryQuery->where('team_categories.id', $category);
            } else {
                $categoryQuery->where('team_categories.slug', $category);
            }
        });
    }

    public function getPhotoUrlAttribute(): string
    {
        if (filled($this->photo)) {
            if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
                return $this->photo;
            }

            if (Storage::disk('public')->exists($this->photo)) {
                return Storage::disk('public')->url($this->photo);
            }

            if (file_exists(public_path($this->photo))) {
                return asset($this->photo);
            }
        }

        // Professional avatar fallback with member's initials and brand colors
        $initials = collect(explode(' ', $this->name))
            ->filter(fn ($part) => ! in_array(strtolower($part), ['dr.', 'dr', 'mr.', 'mr', 'ms.', 'ms', 'mrs.', 'mrs']))
            ->map(fn ($segment) => mb_substr($segment, 0, 1))
            ->take(2)
            ->join('');

        if (blank($initials)) {
            $initials = mb_substr($this->name, 0, 2);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($initials ?: 'MFF').'&background=EF7F2E&color=ffffff&size=512&bold=true&font-size=0.4';
    }

    public function getCategoryNameAttribute(): string
    {
        $categories = $this->relationLoaded('teamCategories')
            ? $this->teamCategories
            : $this->teamCategories()->get();

        $names = $categories->pluck('name')->filter()->all();

        return $names !== [] ? implode(', ', $names) : 'Uncategorized';
    }
}
