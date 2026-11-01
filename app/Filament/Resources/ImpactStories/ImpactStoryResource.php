<?php

namespace App\Filament\Resources\ImpactStories;

use App\Filament\Resources\ImpactStories\Pages\CreateImpactStory;
use App\Filament\Resources\ImpactStories\Pages\EditImpactStory;
use App\Filament\Resources\ImpactStories\Pages\ListImpactStories;
use App\Filament\Resources\ImpactStories\Pages\ViewImpactStory;
use App\Filament\Resources\ImpactStories\Schemas\ImpactStoryForm;
use App\Filament\Resources\ImpactStories\Schemas\ImpactStoryInfolist;
use App\Filament\Resources\ImpactStories\Tables\ImpactStoriesTable;
use App\Models\ImpactStory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ImpactStoryResource extends Resource
{
    protected static ?string $model = ImpactStory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = 'Website Management';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Stories of Impact';

    protected static ?string $modelLabel = 'Impact Story';

    protected static ?string $pluralModelLabel = 'Stories of Impact';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return ImpactStoryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ImpactStoryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ImpactStoriesTable::configure($table);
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
            'index' => ListImpactStories::route('/'),
            'create' => CreateImpactStory::route('/create'),
            'view' => ViewImpactStory::route('/{record}'),
            'edit' => EditImpactStory::route('/{record}/edit'),
        ];
    }
}
