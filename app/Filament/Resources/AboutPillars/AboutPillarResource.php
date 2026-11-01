<?php

namespace App\Filament\Resources\AboutPillars;

use App\Filament\Resources\AboutPillars\Pages\CreateAboutPillar;
use App\Filament\Resources\AboutPillars\Pages\EditAboutPillar;
use App\Filament\Resources\AboutPillars\Pages\ListAboutPillars;
use App\Filament\Resources\AboutPillars\Pages\ViewAboutPillar;
use App\Filament\Resources\AboutPillars\Schemas\AboutPillarForm;
use App\Filament\Resources\AboutPillars\Tables\AboutPillarsTable;
use App\Models\AboutPillar;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AboutPillarResource extends Resource
{
    protected static ?string $model = AboutPillar::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = 'About Page';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Vision & Values';

    protected static ?string $modelLabel = 'Pillar Card';

    protected static ?string $pluralModelLabel = 'Vision, Mission & Values';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return AboutPillarForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AboutPillarsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAboutPillars::route('/'),
            'create' => CreateAboutPillar::route('/create'),
            'view' => ViewAboutPillar::route('/{record}'),
            'edit' => EditAboutPillar::route('/{record}/edit'),
        ];
    }
}
