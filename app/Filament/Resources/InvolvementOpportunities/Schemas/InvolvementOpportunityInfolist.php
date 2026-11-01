<?php

namespace App\Filament\Resources\InvolvementOpportunities\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;

class InvolvementOpportunityInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Card Details')
                        ->icon(Heroicon::OutlinedSparkles)
                        ->schema([
                            TextEntry::make('title')
                                ->label('Card Title')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('description')
                                ->label('Description'),
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('icon')
                                        ->label('Icon')
                                        ->badge(),
                                    TextEntry::make('theme_style')
                                        ->label('Theme Styling')
                                        ->badge(),
                                ]),
                            TextEntry::make('bullet_points')
                                ->label('Bullet Points')
                                ->badge(),
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('button_label')
                                        ->label('Button Label'),
                                    TextEntry::make('button_url')
                                        ->label('Button URL'),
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
