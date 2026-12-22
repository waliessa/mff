<?php

namespace App\Filament\Resources\AlumniRegistrations\Pages;

use App\Filament\Resources\AlumniRegistrations\AlumniRegistrationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAlumniRegistration extends EditRecord
{
    protected static string $resource = AlumniRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
