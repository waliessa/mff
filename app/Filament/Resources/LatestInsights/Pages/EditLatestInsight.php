<?php

namespace App\Filament\Resources\LatestInsights\Pages;

use App\Filament\Resources\LatestInsights\LatestInsightResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditLatestInsight extends EditRecord
{
    protected static string $resource = LatestInsightResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
