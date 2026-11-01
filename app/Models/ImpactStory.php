<?php

namespace App\Models;

use Database\Factories\ImpactStoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ImpactStory extends Model
{
    /** @use HasFactory<ImpactStoryFactory> */
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stats' => 'array',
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
        return $query->orderBy('sort_order')->orderBy('id');
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if (empty($this->author_avatar)) {
                    return 'https://ui-avatars.com/api/?name='.urlencode($this->author_name).'&background=EF7F2E&color=ffffff&bold=true';
                }

                if (str_starts_with($this->author_avatar, 'http://') || str_starts_with($this->author_avatar, 'https://')) {
                    return $this->author_avatar;
                }

                return Storage::disk('public')->url($this->author_avatar);
            }
        );
    }
}
