<?php

namespace App\Filament\Resources\TeamMembers\Pages;

use App\Filament\Resources\TeamMembers\TeamMemberResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListTeamMembers extends ListRecords
{
    protected static string $resource = TeamMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('page_settings')
                ->label('Page Settings (Organogram & Reports)')
                ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                ->color('warning')
                ->url(url('/cms_admin_access/team-page')),
            Action::make('view_page')
                ->label('View Public Team Page')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(url('/our-team'), shouldOpenInNewTab: true),
            CreateAction::make()
                ->label('Add Team Member'),
        ];
    }
}
