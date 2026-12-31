<?php

namespace App\Filament\Resources\DonorFeedbacks\Tables;

use App\Models\DonorFeedback;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class DonorFeedbacksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),

                TextColumn::make('donor_name')
                    ->label('Donor')
                    ->weight('bold')
                    ->placeholder('Anonymous')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('note')
                    ->label('Donor Scroll Note')
                    ->limit(55)
                    ->wrap()
                    ->searchable(),

                TextColumn::make('donation_amount')
                    ->label('Amount')
                    ->formatStateUsing(fn ($state, DonorFeedback $record): string => $state !== null
                        ? strtoupper((string) ($record->currency ?: 'PKR')).' '.number_format((float) $state)
                        : '—')
                    ->sortable(),

                TextColumn::make('tribute_type')
                    ->label('Tribute')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'honor' => 'success',
                        'remember' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state, DonorFeedback $record): string => match ($state) {
                        'honor' => 'Honor: '.($record->honoree_name ?: '—'),
                        'remember' => 'Memory: '.($record->honoree_name ?: '—'),
                        default => 'General',
                    }),

                ToggleColumn::make('is_approved')
                    ->label('Public')
                    ->sortable(),

                IconColumn::make('is_read')
                    ->label('Read')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_approved')
                    ->label('Approved on Donor Scroll'),

                TernaryFilter::make('is_read')
                    ->label('Read Status'),

                SelectFilter::make('tribute_type')
                    ->label('Tribute Type')
                    ->options([
                        'honor' => 'Honor',
                        'remember' => 'Remember',
                    ]),
            ])
            ->recordActions([
                EditAction::make()->label('Review'),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
