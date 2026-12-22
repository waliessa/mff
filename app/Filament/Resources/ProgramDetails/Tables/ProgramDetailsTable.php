<?php

namespace App\Filament\Resources\ProgramDetails\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProgramDetailsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('display_order', 'asc')
            ->columns([
                ImageColumn::make('image')
                    ->label('Thumbnail')
                    ->disk('public')
                    ->circular(false)
                    ->extraImgAttributes(['class' => 'rounded-lg object-cover w-12 h-10']),

                TextColumn::make('program.title')
                    ->label('Assigned Program')
                    ->badge()
                    ->color('warning')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Section Title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record): string => str(strip_tags((string) $record->content))->limit(60)->toString()),

                TextColumn::make('layout_style')
                    ->label('Layout')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'multi_image_grid', 'multi_image_grid_left' => 'info',
                        'image_left' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'multi_image_grid' => '2x2 Grid',
                        'multi_image_grid_left' => '2x2 Grid Left',
                        'image_left' => 'Image Left',
                        'image_right' => 'Image Right',
                        default => 'Single Image',
                    }),

                TextColumn::make('badges')
                    ->label('Badges')
                    ->badge()
                    ->color('success')
                    ->state(fn ($record): int => is_array($record->badges) ? count($record->badges) : 0)
                    ->formatStateUsing(fn (int $state): string => "{$state} badges"),

                TextColumn::make('display_order')
                    ->label('#')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('program_id')
                    ->relationship('program', 'title')
                    ->label('Filter by Program'),

                TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
