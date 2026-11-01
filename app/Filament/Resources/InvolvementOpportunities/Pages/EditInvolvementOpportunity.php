<?php

namespace App\Filament\Resources\InvolvementOpportunities\Pages;

use App\Filament\Resources\InvolvementOpportunities\InvolvementOpportunityResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditInvolvementOpportunity extends EditRecord
{
    protected static string $resource = InvolvementOpportunityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
