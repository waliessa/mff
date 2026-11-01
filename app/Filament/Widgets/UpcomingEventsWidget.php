<?php

namespace App\Filament\Widgets;

use App\Models\AcademicEvent;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class UpcomingEventsWidget extends TableWidget
{
    protected static ?string $heading = 'Upcoming Academic Events';

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'lg' => 1,
    ];

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => AcademicEvent::query()
                    ->where('is_active', true)
                    ->orderBy('start_date', 'asc')
            )
            ->columns([
                TextColumn::make('title')
                    ->label('Event')
                    ->weight('bold')
                    ->searchable()
                    ->limit(28)
                    ->description(fn (AcademicEvent $record): ?string => $record->location ? '📍 '.$record->location : null),

                TextColumn::make('category')
                    ->label('Category')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => AcademicEvent::categories()[$state] ?? ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        AcademicEvent::CATEGORY_ACADEMIC => 'primary',
                        AcademicEvent::CATEGORY_HOLIDAY => 'info',
                        AcademicEvent::CATEGORY_EXAM => 'danger',
                        AcademicEvent::CATEGORY_SPORTS => 'success',
                        AcademicEvent::CATEGORY_CELEBRATION => 'warning',
                        AcademicEvent::CATEGORY_ADMISSION => 'sky',
                        default => 'gray',
                    }),

                TextColumn::make('start_date')
                    ->label('Date')
                    ->date('M d, Y')
                    ->description(fn (AcademicEvent $record): string => $record->start_date?->diffForHumans() ?? ''),
            ])
            ->paginated([5])
            ->defaultPaginationPageOption(5)
            ->headerActions([
                Action::make('create')
                    ->label('New Event')
                    ->icon(Heroicon::OutlinedPlus)
                    ->color('primary')
                    ->url(route('filament.admin.resources.academic-events.create')),
                Action::make('view_all')
                    ->label('Calendar')
                    ->icon(Heroicon::OutlinedCalendarDays)
                    ->color('gray')
                    ->url(route('filament.admin.resources.academic-events.index')),
            ])
            ->recordActions([
                Action::make('edit')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->url(fn (AcademicEvent $record): string => route('filament.admin.resources.academic-events.edit', ['record' => $record])),
            ]);
    }
}
