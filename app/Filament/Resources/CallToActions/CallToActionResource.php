<?php

namespace App\Filament\Resources\CallToActions;

use App\Filament\Resources\CallToActions\Pages\CreateCallToAction;
use App\Filament\Resources\CallToActions\Pages\EditCallToAction;
use App\Filament\Resources\CallToActions\Pages\ListCallToActions;
use App\Filament\Resources\CallToActions\Pages\ViewCallToAction;
use App\Filament\Resources\CallToActions\Schemas\CallToActionForm;
use App\Filament\Resources\CallToActions\Tables\CallToActionsTable;
use App\Models\CallToAction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CallToActionResource extends Resource
{
    protected static ?string $model = CallToAction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static string|UnitEnum|null $navigationGroup = 'Website Management';

    protected static ?int $navigationSort = 9;

    protected static ?string $navigationLabel = 'Call to Actions';

    protected static ?string $modelLabel = 'CTA Banner';

    protected static ?string $pluralModelLabel = 'Call to Action Banners';

    protected static ?string $recordTitleAttribute = 'heading';

    public static function form(Schema $schema): Schema
    {
        return CallToActionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CallToActionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCallToActions::route('/'),
            'create' => CreateCallToAction::route('/create'),
            'view' => ViewCallToAction::route('/{record}'),
            'edit' => EditCallToAction::route('/{record}/edit'),
        ];
    }
}
