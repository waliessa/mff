<?php

namespace App\Filament\Resources\Trainings\Tables;

use App\Enums\TrainingSection;
use App\Models\Training;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class TrainingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('section')
                    ->label('Section')
                    ->badge()
                    ->formatStateUsing(fn (TrainingSection|string|null $state): string => $state instanceof TrainingSection
                        ? $state->shortLabel()
                        : (TrainingSection::tryFrom((string) $state)?->shortLabel() ?? (string) $state))
                    ->color(fn (TrainingSection|string|null $state): string => $state instanceof TrainingSection
                        ? $state->badgeColor()
                        : (TrainingSection::tryFrom((string) $state)?->badgeColor() ?? 'gray'))
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Title / Topic')
                    ->weight('bold')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->description(fn (Training $record): ?string => $record->participant_name && $record->participant_name !== $record->title
                        ? 'Participant: '.$record->participant_name
                        : ($record->facilitator ? 'Facilitator: '.$record->facilitator : null)),

                TextColumn::make('partner_or_institute')
                    ->label('Partner / Institute')
                    ->searchable()
                    ->placeholder('—')
                    ->wrap()
                    ->toggleable(),

                TextColumn::make('period')
                    ->label('Year / Period')
                    ->searchable()
                    ->sortable()
                    ->placeholder('—'),

                ToggleColumn::make('is_featured')
                    ->label('Featured')
                    ->toggleable(isToggledHiddenByDefault: true),

                ToggleColumn::make('is_active')
                    ->label('Active'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->filters([
                SelectFilter::make('section')
                    ->label('Section')
                    ->options(TrainingSection::options()),

                TernaryFilter::make('is_active')
                    ->label('Active Status'),

                TernaryFilter::make('is_featured')
                    ->label('Featured Status'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
