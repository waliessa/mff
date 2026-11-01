<?php

namespace App\Filament\Resources\OrganogramNodes;

use App\Filament\Resources\OrganogramNodes\Pages\CreateOrganogramNode;
use App\Filament\Resources\OrganogramNodes\Pages\EditOrganogramNode;
use App\Filament\Resources\OrganogramNodes\Pages\ListOrganogramNodes;
use App\Filament\Resources\OrganogramNodes\Schemas\OrganogramNodeForm;
use App\Filament\Resources\OrganogramNodes\Tables\OrganogramNodesTable;
use App\Models\OrganogramNode;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class OrganogramNodeResource extends Resource
{
    protected static ?string $model = OrganogramNode::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    protected static string|UnitEnum|null $navigationGroup = 'About Page';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Organogram';

    protected static ?string $modelLabel = 'Organogram Node';

    protected static ?string $pluralModelLabel = 'Organogram Structure';

    public static function form(Schema $schema): Schema
    {
        return OrganogramNodeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrganogramNodesTable::configure($table);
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
            'index' => ListOrganogramNodes::route('/'),
            'create' => CreateOrganogramNode::route('/create'),
            'edit' => EditOrganogramNode::route('/{record}/edit'),
        ];
    }
}
