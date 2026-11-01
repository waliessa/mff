<?php

namespace App\Filament\Resources\CallToActions\Pages;

use App\Filament\Resources\CallToActions\CallToActionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCallToAction extends ViewRecord
{
    protected static string $resource = CallToActionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
