<?php

namespace App\Filament\Resources\AboutPillars\Pages;

use App\Filament\Resources\AboutPillars\AboutPillarResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAboutPillar extends EditRecord
{
    protected static string $resource = AboutPillarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
