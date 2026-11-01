<?php

namespace App\Filament\Resources\ImpactStories\Pages;

use App\Filament\Resources\ImpactStories\ImpactStoryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewImpactStory extends ViewRecord
{
    protected static string $resource = ImpactStoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
