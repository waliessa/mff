<?php

namespace App\Filament\Resources\InvolvementOpportunities;

use App\Filament\Resources\InvolvementOpportunities\Pages\CreateInvolvementOpportunity;
use App\Filament\Resources\InvolvementOpportunities\Pages\EditInvolvementOpportunity;
use App\Filament\Resources\InvolvementOpportunities\Pages\ListInvolvementOpportunities;
use App\Filament\Resources\InvolvementOpportunities\Pages\ViewInvolvementOpportunity;
use App\Filament\Resources\InvolvementOpportunities\Schemas\InvolvementOpportunityForm;
use App\Filament\Resources\InvolvementOpportunities\Schemas\InvolvementOpportunityInfolist;
use App\Filament\Resources\InvolvementOpportunities\Tables\InvolvementOpportunitiesTable;
use App\Models\InvolvementOpportunity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class InvolvementOpportunityResource extends Resource
{
    protected static ?string $model = InvolvementOpportunity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHandRaised;

    protected static string|UnitEnum|null $navigationGroup = 'Website Management';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Get Involved';

    protected static ?string $modelLabel = 'Involvement Card';

    protected static ?string $pluralModelLabel = 'Get Involved';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return InvolvementOpportunityForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InvolvementOpportunityInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InvolvementOpportunitiesTable::configure($table);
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
            'index' => ListInvolvementOpportunities::route('/'),
            'create' => CreateInvolvementOpportunity::route('/create'),
            'view' => ViewInvolvementOpportunity::route('/{record}'),
            'edit' => EditInvolvementOpportunity::route('/{record}/edit'),
        ];
    }
}
