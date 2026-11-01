<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CallToAction extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'display_pages' => 'array',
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

    public function scopeForPage(Builder $query, string $page): Builder
    {
        return $query->where(function (Builder $q) use ($page) {
            $q->whereNull('display_pages')
                ->orWhere('display_pages', 'like', '%"all"%')
                ->orWhere('display_pages', 'like', '%"'.$page.'"%')
                ->orWhere('display_pages', '[]')
                ->orWhere('display_pages', '');
        });
    }

    public function getBackgroundClassesAttribute(): string
    {
        return match ($this->background_style) {
            'orange_solid' => 'bg-[#EF7F2E]',
            'slate_dark' => 'bg-slate-900 border border-slate-800',
            'emerald_gradient' => 'bg-gradient-to-r from-[#2AAC59] via-[#1f9349] to-[#EF7F2E]',
            default => 'bg-gradient-to-r from-[#EF7F2E] via-[#E26F1E] to-[#2AAC59]',
        };
    }
}
