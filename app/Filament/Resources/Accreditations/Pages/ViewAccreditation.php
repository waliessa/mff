<?php

namespace App\Filament\Resources\Accreditations\Pages;

use App\Filament\Resources\Accreditations\AccreditationResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAccreditation extends ViewRecord
{
    protected static string $resource = AccreditationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
