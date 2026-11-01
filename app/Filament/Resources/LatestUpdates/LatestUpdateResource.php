<?php

namespace App\Filament\Resources\LatestUpdates;

use App\Filament\Resources\LatestUpdates\Pages\CreateLatestUpdate;
use App\Filament\Resources\LatestUpdates\Pages\EditLatestUpdate;
use App\Filament\Resources\LatestUpdates\Pages\ListLatestUpdates;
use App\Filament\Resources\LatestUpdates\Pages\ViewLatestUpdate;
use App\Filament\Resources\LatestUpdates\Schemas\LatestUpdateForm;
use App\Filament\Resources\LatestUpdates\Schemas\LatestUpdateInfolist;
use App\Filament\Resources\LatestUpdates\Tables\LatestUpdatesTable;
use App\Models\LatestUpdate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class LatestUpdateResource extends Resource
{
    protected static ?string $model = LatestUpdate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Website Management';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Updates & Events';

    protected static ?string $modelLabel = 'Update / Event';

    protected static ?string $pluralModelLabel = 'Updates & Events';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return LatestUpdateForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LatestUpdateInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LatestUpdatesTable::configure($table);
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
            'index' => ListLatestUpdates::route('/'),
            'create' => CreateLatestUpdate::route('/create'),
            'view' => ViewLatestUpdate::route('/{record}'),
            'edit' => EditLatestUpdate::route('/{record}/edit'),
        ];
    }
}
