<?php

namespace App\Filament\Resources\ProgramDetails;

use App\Filament\Resources\ProgramDetails\Pages\CreateProgramDetail;
use App\Filament\Resources\ProgramDetails\Pages\EditProgramDetail;
use App\Filament\Resources\ProgramDetails\Pages\ListProgramDetails;
use App\Filament\Resources\ProgramDetails\Schemas\ProgramDetailForm;
use App\Filament\Resources\ProgramDetails\Tables\ProgramDetailsTable;
use App\Models\ProgramDetail;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ProgramDetailResource extends Resource
{
    protected static ?string $model = ProgramDetail::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Academic Programs';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return ProgramDetailForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgramDetailsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProgramDetails::route('/'),
            'create' => CreateProgramDetail::route('/create'),
            'edit' => EditProgramDetail::route('/{record}/edit'),
        ];
    }
}
