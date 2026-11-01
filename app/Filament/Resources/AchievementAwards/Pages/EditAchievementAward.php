<?php

namespace App\Filament\Resources\AchievementAwards\Pages;

use App\Filament\Resources\AchievementAwards\AchievementAwardResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAchievementAward extends EditRecord
{
    protected static string $resource = AchievementAwardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
