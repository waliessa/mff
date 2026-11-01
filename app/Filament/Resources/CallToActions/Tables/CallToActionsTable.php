<?php

namespace App\Filament\Resources\CallToActions\Tables;

use App\Models\CallToAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CallToActionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('heading')
                    ->label('Banner Headline')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->weight(FontWeight::Bold)
                    ->description(fn (CallToAction $record): string => $record->badge_text ? "Badge: {$record->badge_text}" : ''),

                TextColumn::make('display_pages')
                    ->label('Target Pages')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn ($state): string => match ($state) {
                        'all' => 'All Pages',
                        'about' => 'About Page',
                        'home' => 'Home Page',
                        'programs' => 'Programs',
                        'updates' => 'News/Events',
                        default => ucfirst($state),
                    }),

                TextColumn::make('background_style')
                    ->label('Theme')
                    ->badge()
                    ->color('warning')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'mff_gradient' => 'MFF Gradient',
                        'orange_solid' => 'Orange Solid',
                        'slate_dark' => 'Slate Dark',
                        'emerald_gradient' => 'Emerald Gradient',
                        default => ucfirst($state),
                    }),

                TextColumn::make('primary_button_text')
                    ->label('Primary Action')
                    ->badge()
                    ->color('success')
                    ->description(fn (CallToAction $record): string => $record->primary_button_url ?? ''),

                ToggleColumn::make('is_active')
                    ->label('Active')
                    ->sortable(),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('M j, Y g:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order', 'asc')
            ->reorderable('sort_order')
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->boolean(),
            ])
            ->actions([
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
