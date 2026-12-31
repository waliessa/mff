<?php

namespace App\Filament\Resources\DonorFeedbacks;

use App\Filament\Resources\DonorFeedbacks\Pages\EditDonorFeedback;
use App\Filament\Resources\DonorFeedbacks\Pages\ListDonorFeedbacks;
use App\Filament\Resources\DonorFeedbacks\Schemas\DonorFeedbackForm;
use App\Filament\Resources\DonorFeedbacks\Tables\DonorFeedbacksTable;
use App\Models\DonorFeedback;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class DonorFeedbackResource extends Resource
{
    protected static ?string $model = DonorFeedback::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Donation Section';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Donor Feedback & Scroll';

    protected static ?string $modelLabel = 'Donor Feedback';

    protected static ?string $pluralModelLabel = 'Donor Feedbacks';

    public static function getNavigationBadge(): ?string
    {
        $unreadCount = DonorFeedback::unread()->count();

        return $unreadCount > 0 ? (string) $unreadCount : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return DonorFeedbackForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonorFeedbacksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDonorFeedbacks::route('/'),
            'edit' => EditDonorFeedback::route('/{record}/edit'),
        ];
    }
}
