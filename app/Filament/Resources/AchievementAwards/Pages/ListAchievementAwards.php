<?php

namespace App\Filament\Resources\AchievementAwards\Pages;

use App\Filament\Resources\AchievementAwards\AchievementAwardResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAchievementAwards extends ListRecords
{
    protected static string $resource = AchievementAwardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
