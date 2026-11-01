<?php

namespace App\Filament\Resources\AchievementAwards;

use App\Filament\Resources\AchievementAwards\Pages\CreateAchievementAward;
use App\Filament\Resources\AchievementAwards\Pages\EditAchievementAward;
use App\Filament\Resources\AchievementAwards\Pages\ListAchievementAwards;
use App\Filament\Resources\AchievementAwards\Schemas\AchievementAwardForm;
use App\Filament\Resources\AchievementAwards\Tables\AchievementAwardsTable;
use App\Models\AchievementAward;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AchievementAwardResource extends Resource
{
    protected static ?string $model = AchievementAward::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTrophy;

    protected static string|UnitEnum|null $navigationGroup = 'Website Management';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Achievements & Awards';

    protected static ?string $modelLabel = 'Achievement & Award';

    protected static ?string $pluralModelLabel = 'Achievements & Awards';

    public static function form(Schema $schema): Schema
    {
        return AchievementAwardForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AchievementAwardsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAchievementAwards::route('/'),
            'create' => CreateAchievementAward::route('/create'),
            'edit' => EditAchievementAward::route('/{record}/edit'),
        ];
    }
}
