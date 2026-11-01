<?php

namespace App\Filament\Resources\LatestUpdates\Schemas;

use App\Models\LatestUpdate;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;

class LatestUpdateInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Update / Event Details')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            TextEntry::make('title')
                                ->label('Title')
                                ->weight(FontWeight::SemiBold),

                            Grid::make(3)
                                ->schema([
                                    TextEntry::make('category')
                                        ->label('Category')
                                        ->badge(),
                                    TextEntry::make('event_date')
                                        ->label('Date')
                                        ->date(),
                                    TextEntry::make('location')
                                        ->label('Location'),
                                ]),

                            TextEntry::make('excerpt')
                                ->label('Card Excerpt'),

                            TextEntry::make('content')
                                ->label('Full Story Content')
                                ->html(),

                            ImageEntry::make('image')
                                ->label('Cover Image')
                                ->state(fn (LatestUpdate $record): string => $record->image_url)
                                ->height(250)
                                ->extraImgAttributes(['class' => 'rounded-xl object-cover']),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Visibility & Timestamps')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextEntry::make('button_label')
                                ->label('Button Label'),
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
