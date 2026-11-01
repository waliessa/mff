<?php

namespace App\Filament\Resources\OrganogramNodes\Pages;

use App\Filament\Resources\OrganogramNodes\OrganogramNodeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOrganogramNode extends EditRecord
{
    protected static string $resource = OrganogramNodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
