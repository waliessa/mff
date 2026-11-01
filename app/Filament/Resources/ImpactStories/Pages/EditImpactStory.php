<?php

namespace App\Filament\Resources\ImpactStories\Pages;

use App\Filament\Resources\ImpactStories\ImpactStoryResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditImpactStory extends EditRecord
{
    protected static string $resource = ImpactStoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
