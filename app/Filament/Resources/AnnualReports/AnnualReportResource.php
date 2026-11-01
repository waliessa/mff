<?php

namespace App\Filament\Resources\AnnualReports;

use App\Filament\Resources\AnnualReports\Pages\CreateAnnualReport;
use App\Filament\Resources\AnnualReports\Pages\EditAnnualReport;
use App\Filament\Resources\AnnualReports\Pages\ListAnnualReports;
use App\Filament\Resources\AnnualReports\Schemas\AnnualReportForm;
use App\Filament\Resources\AnnualReports\Tables\AnnualReportsTable;
use App\Models\AnnualReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AnnualReportResource extends Resource
{
    protected static ?string $model = AnnualReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    /**
     * Dedicated Reports navigation group (distinct from Website Management).
     */
    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Annual Reports / Governance';

    protected static ?string $modelLabel = 'Annual Report';

    protected static ?string $pluralModelLabel = 'Annual Reports / Governance';

    public static function form(Schema $schema): Schema
    {
        return AnnualReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AnnualReportsTable::configure($table);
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
            'index' => ListAnnualReports::route('/'),
            'create' => CreateAnnualReport::route('/create'),
            'edit' => EditAnnualReport::route('/{record}/edit'),
        ];
    }
}
