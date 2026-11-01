<?php

namespace App\Filament\Resources\HistoryMilestones\Pages;

use App\Filament\Resources\HistoryMilestones\HistoryMilestoneResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewHistoryMilestone extends ViewRecord
{
    protected static string $resource = HistoryMilestoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
