<?php

namespace App\Filament\Resources\VolunteerRoles;

use App\Filament\Resources\VolunteerRoles\Pages\CreateVolunteerRole;
use App\Filament\Resources\VolunteerRoles\Pages\EditVolunteerRole;
use App\Filament\Resources\VolunteerRoles\Pages\ListVolunteerRoles;
use App\Filament\Resources\VolunteerRoles\Schemas\VolunteerRoleForm;
use App\Filament\Resources\VolunteerRoles\Tables\VolunteerRolesTable;
use App\Models\VolunteerRole;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VolunteerRoleResource extends Resource
{
    protected static ?string $model = VolunteerRole::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Volunteer Section';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Volunteer Roles';

    protected static ?string $modelLabel = 'Volunteer Role';

    protected static ?string $pluralModelLabel = 'Volunteer Roles';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return VolunteerRoleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VolunteerRolesTable::configure($table);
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
            'index' => ListVolunteerRoles::route('/'),
            'create' => CreateVolunteerRole::route('/create'),
            'edit' => EditVolunteerRole::route('/{record}/edit'),
        ];
    }
}
