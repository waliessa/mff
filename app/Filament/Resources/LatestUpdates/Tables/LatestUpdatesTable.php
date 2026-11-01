<?php

namespace App\Filament\Resources\LatestUpdates\Tables;

use App\Models\LatestUpdate;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class LatestUpdatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Cover')
                    ->state(fn (LatestUpdate $record): string => $record->image_url)
                    ->square()
                    ->height(40)
                    ->width(60)
                    ->extraImgAttributes(['class' => 'rounded-md object-cover']),

                TextColumn::make('title')
                    ->label('Title & Excerpt')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::SemiBold)
                    ->description(fn (LatestUpdate $record): string => $record->excerpt ?? '')
                    ->wrap(),

                TextColumn::make('category')
                    ->label('Category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Achievement' => 'warning',
                        'Student Care' => 'success',
                        'Capacity Building' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('event_date')
                    ->label('Date')
                    ->date('M j, Y')
                    ->sortable(),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),

                ToggleColumn::make('is_active')
                    ->label('Active')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('M j, Y g:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order', 'asc')
            ->reorderable('sort_order')
            ->filters([
                SelectFilter::make('category')
                    ->options(function (): array {
                        $base = [
                            'Achievement' => 'Academic Achievement',
                            'Student Care' => 'Student Care',
                            'Capacity Building' => 'Capacity Building',
                            'Event' => 'Community Event',
                            'Milestone' => 'Foundation Milestone',
                            'Announcement' => 'Announcement',
                        ];

                        try {
                            $fromDb = LatestUpdate::query()
                                ->whereNotNull('category')
                                ->where('category', '!=', '')
                                ->distinct()
                                ->pluck('category', 'category')
                                ->toArray();

                            return array_merge($base, $fromDb);
                        } catch (\Throwable) {
                            return $base;
                        }
                    }),
                TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->boolean(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
