<?php

namespace App\Filament\Resources\CustomPages\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CustomPagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->columns([
                ImageColumn::make('image')
                    ->label('Cover')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => $record->image_url),

                TextColumn::make('title')
                    ->label('Title')
                    ->weight('bold')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->description(fn ($record) => '/pages/'.$record->slug),

                TextColumn::make('template')
                    ->label('Template')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'left-sidebar' => 'Left Sidebar',
                        'right-sidebar' => 'Right Sidebar',
                        'full-page' => 'Full Page',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'left-sidebar' => 'info',
                        'right-sidebar' => 'warning',
                        'full-page' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('appended_components')
                    ->label('Appended Components')
                    ->badge()
                    ->formatStateUsing(fn ($state) => count((array) $state).' components')
                    ->color('primary')
                    ->toggleable(),

                IconColumn::make('file_attachment')
                    ->label('Attachment')
                    ->boolean()
                    ->trueIcon(Heroicon::OutlinedPaperClip)
                    ->falseIcon(Heroicon::OutlinedXMark)
                    ->getStateUsing(fn ($record) => filled($record->file_attachment)),

                ToggleColumn::make('is_published')
                    ->label('Published'),

                TextColumn::make('published_at')
                    ->label('Published At')
                    ->date('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('template')
                    ->options([
                        'full-page' => 'Full Page',
                        'left-sidebar' => 'Left Sidebar',
                        'right-sidebar' => 'Right Sidebar',
                    ]),

                TernaryFilter::make('is_published')
                    ->label('Publication Status')
                    ->trueLabel('Published Only')
                    ->falseLabel('Draft Only'),
            ])
            ->actions([
                Action::make('preview')
                    ->label('View on Site')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn ($record) => route('pages.show', $record->slug))
                    ->openUrlInNewTab(),

                ViewAction::make(),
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
