<?php

namespace App\Filament\Resources\LatestUpdates\Pages;

use App\Filament\Resources\LatestUpdates\LatestUpdateResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewLatestUpdate extends ViewRecord
{
    protected static string $resource = LatestUpdateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
