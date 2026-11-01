<?php

namespace App\Filament\Resources\ImpactMetrics\Schemas;

use App\Models\ImpactMetric;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;

class ImpactMetricInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Metric Details')
                        ->icon(Heroicon::OutlinedSparkles)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('title')
                                        ->label('Metric Title')
                                        ->weight(FontWeight::SemiBold),
                                    TextEntry::make('value')
                                        ->label('Metric Value')
                                        ->badge()
                                        ->color(fn (ImpactMetric $record): string => $record->color === 'green' ? 'success' : 'warning'),
                                ]),
                            TextEntry::make('description')
                                ->label('Description')
                                ->placeholder('-'),
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('icon')
                                        ->label('Card Icon')
                                        ->badge()
                                        ->color('gray'),
                                    TextEntry::make('color')
                                        ->label('Theme Color')
                                        ->badge()
                                        ->formatStateUsing(fn (string $state): string => match ($state) {
                                            'green' => 'MFF Green',
                                            default => 'MFF Orange',
                                        })
                                        ->color(fn (string $state): string => match ($state) {
                                            'green' => 'success',
                                            default => 'warning',
                                        }),
                                ]),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Status & Ordering')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextEntry::make('sort_order')
                                ->label('Sort Order'),
                            IconEntry::make('is_active')
                                ->label('Active on Website')
                                ->boolean(),
                            TextEntry::make('created_at')
                                ->label('Created')
                                ->dateTime('M j, Y g:i A'),
                            TextEntry::make('updated_at')
                                ->label('Last Updated')
                                ->dateTime('M j, Y g:i A'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
