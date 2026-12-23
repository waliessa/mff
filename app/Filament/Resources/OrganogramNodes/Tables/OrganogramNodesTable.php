<?php

namespace App\Filament\Resources\OrganogramNodes\Tables;

use App\Models\OrganogramNode;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class OrganogramNodesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('tier', 'asc')
            ->columns([
                ImageColumn::make('avatar')
                    ->label('Photo')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => $record->avatar_url),

                TextColumn::make('tier')
                    ->label('Hierarchy Tier')
                    ->formatStateUsing(fn ($state) => OrganogramNode::tierOptions()[$state] ?? "Tier {$state}")
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        OrganogramNode::TIER_PATRONS => 'warning',
                        OrganogramNode::TIER_BOD => 'info',
                        OrganogramNode::TIER_CEO => 'danger',
                        OrganogramNode::TIER_DEPARTMENTS => 'success',
                        OrganogramNode::TIER_MANAGEMENT => 'primary',
                        OrganogramNode::TIER_TEAMS => 'gray',
                        default => 'success',
                    })
                    ->sortable(),

                TextColumn::make('role')
                    ->label('Role / Title')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Name / Members')
                    ->formatStateUsing(function ($state, OrganogramNode $record): string {
                        $membersCount = is_array($record->members) ? count($record->members) : 0;

                        if ($membersCount > 0) {
                            return $membersCount.' '.Str::plural('member', $membersCount);
                        }

                        return filled($state) ? (string) $state : '—';
                    })
                    ->searchable(),

                TextColumn::make('parent.role')
                    ->label('Reports To')
                    ->badge()
                    ->color('gray')
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('subtitle')
                    ->label('Subtitle')
                    ->searchable()
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),

                ToggleColumn::make('is_active')
                    ->label('Active'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('tier')
                    ->label('Tier / Level')
                    ->options(OrganogramNode::tierOptions()),

                TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->trueLabel('Active Only')
                    ->falseLabel('Inactive Only'),
            ])
            ->recordActions([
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
