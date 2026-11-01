<?php

namespace App\Filament\Resources\AboutPillars\Pages;

use App\Filament\Resources\AboutPillars\AboutPillarResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAboutPillars extends ListRecords
{
    protected static string $resource = AboutPillarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
