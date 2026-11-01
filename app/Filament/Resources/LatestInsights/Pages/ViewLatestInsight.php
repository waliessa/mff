<?php

namespace App\Filament\Resources\LatestInsights\Pages;

use App\Filament\Resources\LatestInsights\LatestInsightResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewLatestInsight extends ViewRecord
{
    protected static string $resource = LatestInsightResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
