<?php

namespace App\Filament\Resources\ImpactStories\Schemas;

use App\Models\ImpactStory;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;

class ImpactStoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Story Details')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            TextEntry::make('title')
                                ->label('Story Headline')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('quote')
                                ->label('Quote Narrative')
                                ->html(),
                            Grid::make(3)
                                ->schema([
                                    ImageEntry::make('author_avatar')
                                        ->label('Photo')
                                        ->disk('public')
                                        ->defaultImageUrl(fn (ImpactStory $record): string => $record->avatar_url)
                                        ->circular(),
                                    TextEntry::make('author_name')
                                        ->label('Author')
                                        ->weight(FontWeight::SemiBold),
                                    TextEntry::make('author_role')
                                        ->label('Role')
                                        ->placeholder('-'),
                                ]),
                        ]),

                    Section::make('Measurable Stat Cards')
                        ->icon(Heroicon::OutlinedChartBar)
                        ->schema([
                            RepeatableEntry::make('stats')
                                ->label('Stat Mini-Cards')
                                ->schema([
                                    Grid::make(3)
                                        ->schema([
                                            TextEntry::make('value')
                                                ->label('Value')
                                                ->badge(),
                                            TextEntry::make('label')
                                                ->label('Label'),
                                            TextEntry::make('color')
                                                ->label('Color')
                                                ->badge(),
                                        ]),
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
