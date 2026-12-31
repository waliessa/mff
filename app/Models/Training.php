<?php

namespace App\Models;

use App\Enums\TrainingSection;
use Database\Factories\TrainingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Training extends Model
{
    /** @use HasFactory<TrainingFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'section',
        'title',
        'slug',
        'facilitator',
        'partner_or_institute',
        'audience',
        'participant_name',
        'period',
        'remarks',
        'summary',
        'description',
        'highlights',
        'image',
        'external_url',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'section' => TrainingSection::class,
            'highlights' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Training $training): void {
            if (blank($training->slug)) {
                $base = Str::slug($training->title ?: ($training->participant_name ?: 'training'));
                $slug = $base;
                $counter = 1;

                while (static::query()->where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$counter++;
                }

                $training->slug = $slug;
            }
        });
    }

    /**
     * @param  Builder<Training>  $query
     * @return Builder<Training>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<Training>  $query
     * @return Builder<Training>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    /**
     * @param  Builder<Training>  $query
     * @return Builder<Training>
     */
    public function scopeSection(Builder $query, TrainingSection|string $section): Builder
    {
        $value = $section instanceof TrainingSection ? $section->value : $section;

        return $query->where('section', $value);
    }

    /**
     * Public URL for the optional training photo.
     */
    public function imageUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (blank($this->image)) {
                return null;
            }

            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }

            if (Storage::disk('public')->exists($this->image)) {
                return Storage::disk('public')->url($this->image);
            }

            if (file_exists(public_path($this->image))) {
                return asset($this->image);
            }

            return Storage::disk('public')->url($this->image);
        });
    }
}
