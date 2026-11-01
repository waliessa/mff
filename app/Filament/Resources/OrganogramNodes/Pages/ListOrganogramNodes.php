<?php

namespace App\Filament\Resources\OrganogramNodes\Pages;

use App\Filament\Resources\OrganogramNodes\OrganogramNodeResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListOrganogramNodes extends ListRecords
{
    protected static string $resource = OrganogramNodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('team_page_settings')
                ->label('Team Page Settings (Show/Hide Organogram)')
                ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                ->color('warning')
                ->url(url('/admin/team-page')),
            CreateAction::make(),
        ];
    }
}
