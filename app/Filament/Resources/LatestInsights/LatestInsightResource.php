<?php

namespace App\Filament\Resources\LatestInsights;

use App\Filament\Resources\LatestInsights\Pages\CreateLatestInsight;
use App\Filament\Resources\LatestInsights\Pages\EditLatestInsight;
use App\Filament\Resources\LatestInsights\Pages\ListLatestInsights;
use App\Filament\Resources\LatestInsights\Pages\ViewLatestInsight;
use App\Filament\Resources\LatestInsights\Schemas\LatestInsightForm;
use App\Filament\Resources\LatestInsights\Schemas\LatestInsightInfolist;
use App\Filament\Resources\LatestInsights\Tables\LatestInsightsTable;
use App\Models\LatestInsight;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class LatestInsightResource extends Resource
{
    protected static ?string $model = LatestInsight::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedVideoCamera;

    protected static string|UnitEnum|null $navigationGroup = 'Website Management';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Latest Insights';

    protected static ?string $modelLabel = 'Insight Video';

    protected static ?string $pluralModelLabel = 'Latest Insights';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return LatestInsightForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LatestInsightInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LatestInsightsTable::configure($table);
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
            'index' => ListLatestInsights::route('/'),
            'create' => CreateLatestInsight::route('/create'),
            'view' => ViewLatestInsight::route('/{record}'),
            'edit' => EditLatestInsight::route('/{record}/edit'),
        ];
    }
}
