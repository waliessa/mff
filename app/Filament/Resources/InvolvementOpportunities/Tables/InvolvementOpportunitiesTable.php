<?php

namespace App\Filament\Resources\InvolvementOpportunities\Tables;

use App\Models\InvolvementOpportunity;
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

class InvolvementOpportunitiesTable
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
                        'heart' => '❤️ heart',
                        'users' => '👥 users',
                        'briefcase' => '💼 briefcase',
                        'handshake' => '🤝 handshake',
                        'book-open' => '📖 book',
                        'academic-cap' => '🎓 cap',
                        default => $state,
                    }),
                TextColumn::make('title')
                    ->label('Card Title')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::SemiBold)
                    ->description(fn (InvolvementOpportunity $record): string => $record->description)
                    ->wrap(),
                TextColumn::make('theme_style')
                    ->label('Theme')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'orange_solid' => '🟧 Solid Orange',
                        'orange_soft' => '⬜ Neutral Card',
                        'green_soft' => '🟩 Soft Green',
                        'amber_soft' => '🟨 Soft Amber',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'orange_solid', 'orange_soft' => 'warning',
                        'green_soft' => 'success',
                        'amber_soft' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('button_label')
                    ->label('CTA Button')
                    ->badge()
                    ->color('gray')
                    ->description(fn (InvolvementOpportunity $record): string => $record->button_url),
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
                SelectFilter::make('theme_style')
                    ->options([
                        'orange_solid' => 'Solid MFF Orange',
                        'orange_soft' => 'Neutral Card (Orange Button)',
                        'green_soft' => 'Soft Green (Green Button)',
                        'amber_soft' => 'Soft Amber (Amber Button)',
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
