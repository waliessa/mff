<?php

namespace App\Filament\Resources\AlumniRegistrations;

use App\Filament\Resources\AlumniRegistrations\Pages\CreateAlumniRegistration;
use App\Filament\Resources\AlumniRegistrations\Pages\EditAlumniRegistration;
use App\Filament\Resources\AlumniRegistrations\Pages\ListAlumniRegistrations;
use App\Filament\Resources\AlumniRegistrations\Schemas\AlumniRegistrationForm;
use App\Filament\Resources\AlumniRegistrations\Tables\AlumniRegistrationsTable;
use App\Models\AlumniRegistration;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AlumniRegistrationResource extends Resource
{
    protected static ?string $model = AlumniRegistration::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static string|UnitEnum|null $navigationGroup = 'Website Management';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Alumni Registrations';

    protected static ?string $modelLabel = 'Alumni Registration';

    protected static ?string $pluralModelLabel = 'Alumni Registrations';

    public static function getNavigationBadge(): ?string
    {
        $count = rescue(fn () => AlumniRegistration::where('status', 'pending')->count(), 0, false);

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return AlumniRegistrationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AlumniRegistrationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAlumniRegistrations::route('/'),
            'create' => CreateAlumniRegistration::route('/create'),
            'edit' => EditAlumniRegistration::route('/{record}/edit'),
        ];
    }
}
