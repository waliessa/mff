<?php

namespace App\Filament\Resources\InvolvementOpportunities\Pages;

use App\Filament\Resources\InvolvementOpportunities\InvolvementOpportunityResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInvolvementOpportunity extends ViewRecord
{
    protected static string $resource = InvolvementOpportunityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
