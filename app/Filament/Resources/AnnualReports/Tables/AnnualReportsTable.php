<?php

namespace App\Filament\Resources\AnnualReports\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AnnualReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('year', 'desc')
            ->columns([
                TextColumn::make('year')
                    ->label('Year')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('warning')
                    ->weight('bold'),

                TextColumn::make('title')
                    ->label('Report Card / Highlights')
                    ->searchable()
                    ->wrap()
                    ->weight('medium'),

                TextColumn::make('category')
                    ->label('Category')
                    ->badge()
                    ->color('info')
                    ->searchable(),

                TextColumn::make('file_status')
                    ->label('Document')
                    ->state(fn ($record) => $record->has_file ? 'Attached' : 'Pending')
                    ->badge()
                    ->color(fn ($record) => $record->has_file ? 'success' : 'gray'),

                ToggleColumn::make('is_active')
                    ->label('Active'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('M d, Y')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Category')
                    ->options([
                        'Annual Report' => 'Annual Report',
                        'Governance Framework' => 'Governance Framework',
                        'Financial Audit' => 'Financial Audit',
                        'Impact Assessment' => 'Impact Assessment',
                        'Policy Document' => 'Policy Document',
                    ]),

                TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->trueLabel('Active Only')
                    ->falseLabel('Inactive Only'),
            ])
            ->recordActions([
                Action::make('view_file')
                    ->label('View')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('info')
                    ->url(fn ($record) => $record->view_url)
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => $record->has_file),

                Action::make('download_file')
                    ->label('Download')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('success')
                    ->url(fn ($record) => $record->download_url)
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => $record->has_file),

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
