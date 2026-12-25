<?php

namespace App\Filament\Resources\Downloads\Tables;

use App\Models\Download;
use Filament\Actions\Action;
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

class DownloadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->columns([
                TextColumn::make('title')
                    ->label('Form / Document Title')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->weight('medium')
                    ->description(fn (Download $record) => $record->file_name ?: ($record->isGoogleDriveLink() ? 'Google Drive Link' : ($record->external_url ? parse_url($record->external_url, PHP_URL_HOST) : $record->slug))),

                TextColumn::make('category')
                    ->label('Category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Download::CATEGORY_ADMISSION => 'success',
                        Download::CATEGORY_JOB => 'warning',
                        Download::CATEGORY_ACADEMIC => 'info',
                        Download::CATEGORY_CIRCULAR => 'primary',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('file_type')
                    ->label('Format')
                    ->state(fn (Download $record) => $record->file_type_badge)
                    ->badge()
                    ->color('gray'),

                TextColumn::make('file_size_formatted')
                    ->label('Size')
                    ->state(fn (Download $record) => $record->formatted_file_size ?: '—'),

                TextColumn::make('download_count')
                    ->label('Downloads')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean()
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Active'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('M d, Y')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Category')
                    ->options(Download::categoryOptions()),

                TernaryFilter::make('is_featured')
                    ->label('Featured Only'),

                TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->recordActions([
                Action::make('open_file')
                    ->label('Download')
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
