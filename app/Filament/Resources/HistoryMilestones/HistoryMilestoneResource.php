<?php

namespace App\Filament\Resources\HistoryMilestones;

use App\Filament\Resources\HistoryMilestones\Pages\CreateHistoryMilestone;
use App\Filament\Resources\HistoryMilestones\Pages\EditHistoryMilestone;
use App\Filament\Resources\HistoryMilestones\Pages\ListHistoryMilestones;
use App\Filament\Resources\HistoryMilestones\Pages\ViewHistoryMilestone;
use App\Filament\Resources\HistoryMilestones\Schemas\HistoryMilestoneForm;
use App\Filament\Resources\HistoryMilestones\Tables\HistoryMilestonesTable;
use App\Models\HistoryMilestone;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class HistoryMilestoneResource extends Resource
{
    protected static ?string $model = HistoryMilestone::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|UnitEnum|null $navigationGroup = 'About Page';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'History Milestones';

    protected static ?string $modelLabel = 'History Milestone';

    protected static ?string $pluralModelLabel = 'History Milestones';

    protected static ?string $recordTitleAttribute = 'year';

    public static function form(Schema $schema): Schema
    {
        return HistoryMilestoneForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HistoryMilestonesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHistoryMilestones::route('/'),
            'create' => CreateHistoryMilestone::route('/create'),
            'view' => ViewHistoryMilestone::route('/{record}'),
            'edit' => EditHistoryMilestone::route('/{record}/edit'),
        ];
    }
}
