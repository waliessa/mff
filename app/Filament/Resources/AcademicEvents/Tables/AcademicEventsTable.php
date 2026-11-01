<?php

namespace App\Filament\Resources\AcademicEvents\Tables;

use App\Models\AcademicEvent;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AcademicEventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('start_date', 'asc')
            ->columns([
                TextColumn::make('start_date')
                    ->label('Date')
                    ->date('M d, Y')
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                TextColumn::make('formatted_date_range')
                    ->label('Span')
                    ->state(fn (AcademicEvent $record) => $record->is_multi_day ? $record->formatted_date_range : 'Single Day')
                    ->badge()
                    ->color(fn (AcademicEvent $record) => $record->is_multi_day ? 'info' : 'gray'),

                TextColumn::make('title')
                    ->label('Event Title')
                    ->searchable()
                    ->wrap()
                    ->weight('bold')
                    ->description(fn (AcademicEvent $record) => $record->location ? '📍 ' . $record->location : null),

                TextColumn::make('category')
                    ->label('Category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        AcademicEvent::CATEGORY_HOLIDAY => 'success',
                        AcademicEvent::CATEGORY_EXAM => 'danger',
                        AcademicEvent::CATEGORY_ACADEMIC => 'warning',
                        AcademicEvent::CATEGORY_SPORTS => 'info',
                        AcademicEvent::CATEGORY_CELEBRATION => 'purple',
                        AcademicEvent::CATEGORY_MEETING => 'teal',
                        AcademicEvent::CATEGORY_ADMISSION => 'amber',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (AcademicEvent $record) => $record->category_label)
                    ->sortable()
                    ->searchable(),

                TextColumn::make('target_audience')
                    ->label('Audience')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('is_highlighted')
                    ->label('Marked')
                    ->boolean()
                    ->trueIcon(Heroicon::OutlinedStar)
                    ->falseIcon(Heroicon::OutlinedMinus)
                    ->trueColor('warning')
                    ->falseColor('gray')
                    ->alignCenter()
                    ->sortable(),

                IconColumn::make('has_attachment')
                    ->label('File')
                    ->boolean()
                    ->trueIcon(Heroicon::OutlinedPaperClip)
                    ->falseIcon(Heroicon::OutlinedMinus)
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->alignCenter(),

                ToggleColumn::make('is_active')
                    ->label('Active'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Category')
                    ->options(AcademicEvent::categories()),

                TernaryFilter::make('is_highlighted')
                    ->label('Marked Milestones Only'),

                TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->default(true),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
