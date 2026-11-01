<?php

namespace App\Filament\Resources\Sliders\Schemas;

use App\Models\Slider;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;

class SliderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Slide Content')
                        ->description('Slide headline, badge, and descriptive text.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('badge')
                                        ->label('Badge / Tagline')
                                        ->badge()
                                        ->placeholder('-'),
                                    TextEntry::make('badge_icon')
                                        ->label('Badge Icon')
                                        ->badge()
                                        ->color('gray')
                                        ->placeholder('-'),
                                ]),
                            TextEntry::make('title')
                                ->label('Main Headline')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('description')
                                ->label('Description Text')
                                ->placeholder('-'),
                        ]),

                    Section::make('Call to Action Buttons')
                        ->description('Primary and secondary button configuration.')
                        ->icon(Heroicon::OutlinedCursorArrowRays)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('primary_button_label')
                                        ->label('Primary Label')
                                        ->placeholder('-'),
                                    TextEntry::make('primary_button_url')
                                        ->label('Primary Link / Anchor')
                                        ->placeholder('-'),
                                    TextEntry::make('secondary_button_label')
                                        ->label('Secondary Label')
                                        ->placeholder('-'),
                                    TextEntry::make('secondary_button_url')
                                        ->label('Secondary Link / Anchor')
                                        ->placeholder('-'),
                                ]),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Slide Background Image')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            ImageEntry::make('image')
                                ->hiddenLabel()
                                ->disk('public')
                                ->defaultImageUrl(fn (Slider $record): string => $record->image_url),
                            TextEntry::make('overlay_style')
                                ->label('Overlay Style')
                                ->badge()
                                ->color('gray')
                                ->formatStateUsing(fn ($state) => ucfirst($state ?? 'medium')),
                        ]),

                    Section::make('Status & Ordering')
                        ->icon(Heroicon::OutlinedAdjustmentsVertical)
                        ->schema([
                            IconEntry::make('is_active')
                                ->label('Active on Homepage')
                                ->boolean(),
                            TextEntry::make('sort_order')
                                ->label('Display Order'),
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('created_at')
                                        ->label('Created On')
                                        ->dateTime()
                                        ->placeholder('-'),
                                    TextEntry::make('updated_at')
                                        ->label('Last Updated')
                                        ->dateTime()
                                        ->placeholder('-'),
                                ]),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
