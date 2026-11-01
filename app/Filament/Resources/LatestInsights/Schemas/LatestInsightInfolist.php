<?php

namespace App\Filament\Resources\LatestInsights\Schemas;

use App\Models\LatestInsight;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;

class LatestInsightInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Video Details')
                        ->icon(Heroicon::OutlinedPlayCircle)
                        ->schema([
                            TextEntry::make('title')
                                ->label('Video Title')
                                ->weight(FontWeight::SemiBold),
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('duration')
                                        ->label('Duration')
                                        ->badge(),
                                    TextEntry::make('video_url')
                                        ->label('Video URL')
                                        ->url(fn (LatestInsight $record): ?string => $record->video_url, true),
                                ]),
                            ImageEntry::make('thumbnail')
                                ->label('Thumbnail Preview')
                                ->state(fn (LatestInsight $record): string => $record->thumbnail_url)
                                ->height(200)
                                ->extraImgAttributes(['class' => 'rounded-xl object-cover']),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Publishing & Order')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextEntry::make('sort_order')
                                ->label('Sort Order'),
                            IconEntry::make('is_active')
                                ->label('Active on Website')
                                ->boolean(),
                            TextEntry::make('created_at')
                                ->label('Created At')
                                ->dateTime(),
                            TextEntry::make('updated_at')
                                ->label('Last Updated')
                                ->dateTime(),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
