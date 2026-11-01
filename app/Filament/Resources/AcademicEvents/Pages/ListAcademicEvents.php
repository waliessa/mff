<?php

namespace App\Filament\Resources\AcademicEvents\Pages;

use App\Filament\Resources\AcademicEvents\AcademicEventResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListAcademicEvents extends ListRecords
{
    protected static string $resource = AcademicEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_public_calendar')
                ->label('View Public Calendar')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(url('/academic-calendar'))
                ->openUrlInNewTab(),
            CreateAction::make()
                ->label('Add Calendar Event'),
        ];
    }
}
