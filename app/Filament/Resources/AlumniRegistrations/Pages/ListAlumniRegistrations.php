<?php

namespace App\Filament\Resources\AlumniRegistrations\Pages;

use App\Filament\Resources\AlumniRegistrations\AlumniRegistrationResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListAlumniRegistrations extends ListRecords
{
    protected static string $resource = AlumniRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_registration_page')
                ->label('View Public Registration Page')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(url('/alumni/register'), shouldOpenInNewTab: true),

            Action::make('view_alumni_stories')
                ->label('View Alumni Directory')
                ->icon(Heroicon::OutlinedAcademicCap)
                ->color('gray')
                ->url(url('/alumni'), shouldOpenInNewTab: true),

            CreateAction::make()
                ->label('Manual Registration'),
        ];
    }
}
