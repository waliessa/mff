<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DonationAccount extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_recommended' => 'boolean',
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

    public function getQrCodeImageUrlAttribute(): ?string
    {
        if (blank($this->qr_code_image)) {
            return null;
        }

        if (str_starts_with($this->qr_code_image, 'http://') || str_starts_with($this->qr_code_image, 'https://')) {
            return $this->qr_code_image;
        }

        if (Storage::disk('public')->exists($this->qr_code_image)) {
            return Storage::disk('public')->url($this->qr_code_image);
        }

        if (file_exists(public_path($this->qr_code_image))) {
            return asset($this->qr_code_image);
        }

        return Storage::disk('public')->url($this->qr_code_image);
    }

    public function getBankLogoUrlAttribute(): ?string
    {
        if (blank($this->bank_logo)) {
            return null;
        }

        if (str_starts_with($this->bank_logo, 'http://') || str_starts_with($this->bank_logo, 'https://')) {
            return $this->bank_logo;
        }

        if (Storage::disk('public')->exists($this->bank_logo)) {
            return Storage::disk('public')->url($this->bank_logo);
        }

        if (file_exists(public_path($this->bank_logo))) {
            return asset($this->bank_logo);
        }

        return Storage::disk('public')->url($this->bank_logo);
    }

    public function getFormattedCategoryAttribute(): string
    {
        return match ($this->category) {
            'raast' => 'Raast (Instant Transfer)',
            'mobile_wallet' => 'Mobile Wallet (EasyPaisa / JazzCash)',
            'international' => 'International Wire Transfer',
            default => 'Local Bank Transfer',
        };
    }

    public function getFormattedDetailsForCopyAttribute(): string
    {
        $lines = [
            "Bank: {$this->bank_name}",
            "Account Title: {$this->account_title}",
            "Account Number: {$this->account_number}",
        ];

        if (filled($this->iban)) {
            $lines[] = "IBAN: {$this->iban}";
        }

        if (filled($this->swift_code)) {
            $lines[] = "SWIFT/BIC: {$this->swift_code}";
        }

        if (filled($this->branch_name)) {
            $branch = $this->branch_name;
            if (filled($this->branch_code)) {
                $branch .= " (Code: {$this->branch_code})";
            }
            $lines[] = "Branch: {$branch}";
        }

        return implode("\n", $lines);
    }
}
