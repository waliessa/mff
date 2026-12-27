<?php

namespace App\Filament\Resources\AnnualReports\Pages;

use App\Filament\Resources\AnnualReports\AnnualReportResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListAnnualReports extends ListRecords
{
    protected static string $resource = AnnualReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('team_page_settings')
                ->label('Team Page Settings (Show/Hide Reports)')
                ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                ->color('warning')
                ->url(url('/cms_admin_access/team-page')),
            CreateAction::make(),
        ];
    }
}
