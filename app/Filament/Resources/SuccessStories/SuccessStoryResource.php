<?php

namespace App\Filament\Resources\SuccessStories;

use App\Filament\Resources\SuccessStories\Pages\CreateSuccessStory;
use App\Filament\Resources\SuccessStories\Pages\EditSuccessStory;
use App\Filament\Resources\SuccessStories\Pages\ListSuccessStories;
use App\Filament\Resources\SuccessStories\Schemas\SuccessStoryForm;
use App\Filament\Resources\SuccessStories\Tables\SuccessStoriesTable;
use App\Models\SuccessStory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SuccessStoryResource extends Resource
{
    protected static ?string $model = SuccessStory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = 'Website Management';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Success Stories';

    protected static ?string $modelLabel = 'Success Story';

    protected static ?string $pluralModelLabel = 'Success Stories';

    public static function form(Schema $schema): Schema
    {
        return SuccessStoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SuccessStoriesTable::configure($table);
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
            'index' => ListSuccessStories::route('/'),
            'create' => CreateSuccessStory::route('/create'),
            'edit' => EditSuccessStory::route('/{record}/edit'),
        ];
    }
}
