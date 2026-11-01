<?php

namespace App\Filament\Resources\CustomPages;

use App\Filament\Resources\CustomPages\Pages\CreateCustomPage;
use App\Filament\Resources\CustomPages\Pages\EditCustomPage;
use App\Filament\Resources\CustomPages\Pages\ListCustomPages;
use App\Filament\Resources\CustomPages\Pages\ViewCustomPage;
use App\Filament\Resources\CustomPages\Schemas\CustomPageForm;
use App\Filament\Resources\CustomPages\Schemas\CustomPageInfolist;
use App\Filament\Resources\CustomPages\Tables\CustomPagesTable;
use App\Models\CustomPage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CustomPageResource extends Resource
{
    protected static ?string $model = CustomPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWindow;

    protected static string|UnitEnum|null $navigationGroup = 'Pages';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Dynamic Pages';

    protected static ?string $modelLabel = 'Dynamic Page';

    protected static ?string $pluralModelLabel = 'Dynamic Pages';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CustomPageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CustomPageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CustomPagesTable::configure($table);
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
            'index' => ListCustomPages::route('/'),
            'create' => CreateCustomPage::route('/create'),
            'view' => ViewCustomPage::route('/{record}'),
            'edit' => EditCustomPage::route('/{record}/edit'),
        ];
    }
}
