<?php

namespace App\Filament\Resources\AboutPillars\Pages;

use App\Filament\Resources\AboutPillars\AboutPillarResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAboutPillar extends ViewRecord
{
    protected static string $resource = AboutPillarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
