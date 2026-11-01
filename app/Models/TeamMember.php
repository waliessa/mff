<?php

namespace App\Models;

use Database\Factories\TeamMemberFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeamMember extends Model
{
    /** @use HasFactory<TeamMemberFactory> */
    use HasFactory;

    public const CATEGORY_PATRONS = 'patrons';

    public const CATEGORY_BOARD = 'board_members';

    public const CATEGORY_FOUNDING = 'founding_members';

    public const CATEGORY_LEADERSHIP = 'leadership';

    public const CATEGORY_FACULTY = 'faculty';

    public const CATEGORY_STAFF = 'staff';

    protected $table = 'team_members';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'categories' => 'array',
            'role_badges' => 'array',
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

            // Ensure categories is an array containing at least the primary category
            $cats = is_array($model->categories) ? $model->categories : [];
            if (filled($model->category) && ! in_array($model->category, $cats, true)) {
                $cats[] = $model->category;
            }
            $model->categories = array_values(array_unique(array_filter($cats)));
        });
    }

    /**
     * @return array<string, string>
     */
    public static function categoriesOptions(): array
    {
        return [
            self::CATEGORY_PATRONS => 'Patrons',
            self::CATEGORY_BOARD => 'Board Members',
            self::CATEGORY_FOUNDING => 'Founding Members',
            self::CATEGORY_LEADERSHIP => 'Executive Leadership & Management',
            self::CATEGORY_FACULTY => 'Academic Faculty & Special Educators',
            self::CATEGORY_STAFF => 'Clinical Therapists & Support Staff',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeForCategory(Builder $query, string $category): Builder
    {
        return $query->where(function (Builder $q) use ($category): void {
            $q->where('category', $category)
                ->orWhereJsonContains('categories', $category);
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
        $options = static::categoriesOptions();

        return $options[$this->category] ?? Str::headline($this->category);
    }

    /**
     * Return category-specific title if defined in role_badges, otherwise standard designation.
     */
    public function getRoleForCategory(?string $category = null): string
    {
        if ($category && is_array($this->role_badges) && filled($this->role_badges[$category] ?? null)) {
            return (string) $this->role_badges[$category];
        }

        return (string) ($this->designation ?: 'Team Member');
    }

    /**
     * @return array<int, string>
     */
    public function getAllCategoriesAttribute(): array
    {
        $cats = is_array($this->categories) ? $this->categories : [];
        if (filled($this->category) && ! in_array($this->category, $cats, true)) {
            $cats[] = $this->category;
        }

        return array_values(array_unique(array_filter($cats)));
    }
}
