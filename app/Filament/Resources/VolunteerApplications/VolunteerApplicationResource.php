<?php

namespace App\Filament\Resources\VolunteerApplications;

use App\Filament\Resources\VolunteerApplications\Pages\CreateVolunteerApplication;
use App\Filament\Resources\VolunteerApplications\Pages\EditVolunteerApplication;
use App\Filament\Resources\VolunteerApplications\Pages\ListVolunteerApplications;
use App\Filament\Resources\VolunteerApplications\Schemas\VolunteerApplicationForm;
use App\Filament\Resources\VolunteerApplications\Tables\VolunteerApplicationsTable;
use App\Models\VolunteerApplication;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VolunteerApplicationResource extends Resource
{
    protected static ?string $model = VolunteerApplication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Volunteer Section';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Applications';

    protected static ?string $modelLabel = 'Volunteer Application';

    protected static ?string $pluralModelLabel = 'Volunteer Applications';

    public static function form(Schema $schema): Schema
    {
        return VolunteerApplicationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VolunteerApplicationsTable::configure($table);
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
            'index' => ListVolunteerApplications::route('/'),
            'create' => CreateVolunteerApplication::route('/create'),
            'edit' => EditVolunteerApplication::route('/{record}/edit'),
        ];
    }
}
