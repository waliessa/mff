<?php

namespace App\Filament\Resources\DonorFeedbacks\Pages;

use App\Filament\Resources\DonorFeedbacks\DonorFeedbackResource;
use Filament\Resources\Pages\ListRecords;

class ListDonorFeedbacks extends ListRecords
{
    protected static string $resource = DonorFeedbackResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
