<?php

namespace App\Filament\Resources\SuccessStories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class SuccessStoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->columns([
                ImageColumn::make('image')
                    ->label('Photo')
                    ->defaultImageUrl(fn ($record) => $record->image_url),

                TextColumn::make('name')
                    ->label('Name')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Headline')
                    ->badge()
                    ->color('info')
                    ->searchable(),

                TextColumn::make('description')
                    ->label('Story Excerpt')
                    ->formatStateUsing(fn (?string $state): string => Str::limit(trim(html_entity_decode(strip_tags((string) $state), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 65))
                    ->tooltip(fn ($record): string => trim(html_entity_decode(strip_tags((string) $record->description), ENT_QUOTES | ENT_HTML5, 'UTF-8')))
                    ->wrap(),

                TextColumn::make('achievement')
                    ->label('Milestone')
                    ->badge()
                    ->color('success')
                    ->placeholder('—'),

                ColorColumn::make('accent_color')
                    ->label('Accent'),

                ToggleColumn::make('is_featured')
                    ->label('Featured'),

                ToggleColumn::make('is_active')
                    ->label('Active'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
            ])
            ->filters([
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
