<?php

namespace App\Filament\Resources\TeamMembers\Tables;

use App\Models\TeamMember;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class TeamMembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->columns([
                ImageColumn::make('photo')
                    ->label('Photo')
                    ->circular()
                    ->disk('public')
                    ->defaultImageUrl(fn ($record) => $record->photo_url),

                TextColumn::make('name')
                    ->label('Full Name')
                    ->weight('bold')
                    ->searchable()
                    ->sortable()
                    ->description(fn (TeamMember $record) => $record->designation),

                TextColumn::make('category')
                    ->label('Section')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => TeamMember::categoriesOptions()[$state] ?? ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        TeamMember::CATEGORY_PATRONS => 'warning',
                        TeamMember::CATEGORY_BOARD => 'success',
                        TeamMember::CATEGORY_FOUNDING => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('department')
                    ->label('Department')
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('qualifications')
                    ->label('Qualifications')
                    ->limit(35)
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable()
                    ->alignCenter(),

                ToggleColumn::make('is_active')
                    ->label('Active')
                    ->sortable(),

                ToggleColumn::make('is_featured')
                    ->label('Featured')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Group / Section')
                    ->options(TeamMember::categoriesOptions()),

                TernaryFilter::make('is_active')
                    ->label('Active Status'),

                TernaryFilter::make('is_featured')
                    ->label('Featured Status'),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('preview')
                    ->label('View Team')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn () => url('/our-team'), shouldOpenInNewTab: true),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
