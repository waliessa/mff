<?php

namespace App\Filament\Resources\ImpactMetrics\Tables;

use App\Models\ImpactMetric;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ImpactMetricsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('icon')
                    ->label('Icon')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'users' => '👥 users',
                        'certificate' => '📜 certificate',
                        'heart' => '❤️ heart',
                        'award' => '🏆 award',
                        'trending-up' => '📈 trending-up',
                        'map-pin' => '📍 map-pin',
                        'book-open' => '📖 book-open',
                        'academic-cap' => '🎓 academic-cap',
                        'building' => '🏫 building',
                        'sparkles' => '✨ sparkles',
                        default => $state,
                    }),
                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::SemiBold)
                    ->description(fn (ImpactMetric $record): ?string => $record->description)
                    ->wrap(),
                TextColumn::make('value')
                    ->label('Value / Stat')
                    ->badge()
                    ->weight(FontWeight::Bold)
                    ->color(fn (ImpactMetric $record): string => $record->color === 'green' ? 'success' : 'warning'),
                TextColumn::make('color')
                    ->label('Theme')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'green' => 'MFF Green',
                        default => 'MFF Orange',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'green' => 'success',
                        default => 'warning',
                    }),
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
                SelectFilter::make('color')
                    ->options([
                        'orange' => 'MFF Orange',
                        'green' => 'MFF Green',
                    ]),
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
