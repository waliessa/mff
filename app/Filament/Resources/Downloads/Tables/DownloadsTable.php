<?php

namespace App\Filament\Resources\Downloads\Tables;

use App\Models\Download;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class DownloadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->columns([
                TextColumn::make('title')
                    ->label('Document Title')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->weight('semibold')
                    ->description(fn (Download $record) => $record->file_name ?: ($record->isGoogleDriveLink() ? 'Google Drive Link' : ($record->external_url ? parse_url($record->external_url, PHP_URL_HOST) : null))),

                TextColumn::make('file_type')
                    ->label('Type')
                    ->state(fn (Download $record) => $record->file_type_badge)
                    ->badge()
                    ->color(fn (Download $record) => $record->isGoogleDriveLink() ? 'info' : 'gray'),

                TextColumn::make('file_size_formatted')
                    ->label('Size')
                    ->state(fn (Download $record) => $record->formatted_file_size ?: '—'),

                TextColumn::make('download_count')
                    ->label('Downloads')
                    ->numeric()
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Active'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->recordActions([
                Action::make('open_file')
                    ->label('Open')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->url(fn (Download $record) => $record->file_url)
                    ->openUrlInNewTab()
                    ->visible(fn (Download $record) => $record->has_file),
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
