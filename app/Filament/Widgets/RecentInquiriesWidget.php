<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentInquiriesWidget extends TableWidget
{
    protected static ?string $heading = 'Recent Inquiries & Messages';

    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'lg' => 1,
    ];

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => ContactMessage::query()->latest()
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Sender')
                    ->weight('bold')
                    ->searchable()
                    ->description(fn (ContactMessage $record): string => $record->email ?: ($record->phone ?: '')),

                TextColumn::make('subject')
                    ->label('Subject')
                    ->limit(24)
                    ->badge()
                    ->color('info')
                    ->searchable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state, ContactMessage $record): string => match ($state ?? ($record->is_read ? 'closed' : 'new')) {
                        'responded' => 'success',
                        'in_review' => 'warning',
                        'closed' => 'gray',
                        default => 'danger',
                    })
                    ->formatStateUsing(fn (?string $state, ContactMessage $record): string => ucfirst(str_replace('_', ' ', $state ?? ($record->is_read ? 'Read' : 'New')))),

                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime('M d, H:i')
                    ->description(fn (ContactMessage $record): string => $record->created_at?->diffForHumans() ?? ''),
            ])
            ->paginated([5])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('No inquiries yet')
            ->emptyStateDescription('Incoming contact messages and public inquiries will appear here.')
            ->emptyStateIcon(Heroicon::OutlinedEnvelope)
            ->headerActions([
                Action::make('view_all')
                    ->label('All Messages')
                    ->icon(Heroicon::OutlinedEnvelope)
                    ->color('gray')
                    ->url(route('filament.admin.resources.contact-messages.index')),
            ])
            ->recordActions([
                Action::make('review')
                    ->icon(Heroicon::OutlinedEye)
                    ->url(fn (ContactMessage $record): string => route('filament.admin.resources.contact-messages.edit', ['record' => $record])),
            ]);
    }
}
