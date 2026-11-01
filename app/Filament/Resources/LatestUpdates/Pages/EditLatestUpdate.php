<?php

namespace App\Filament\Resources\LatestUpdates\Pages;

use App\Filament\Resources\LatestUpdates\LatestUpdateResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditLatestUpdate extends EditRecord
{
    protected static string $resource = LatestUpdateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
