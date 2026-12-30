<?php

namespace App\Filament\Resources\Partners\Schemas;

use App\Models\Partner;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;

class PartnerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Partner Details')
                        ->icon(Heroicon::OutlinedBuildingOffice2)
                        ->schema([
                            TextEntry::make('name')
                                ->label('Partner Name')
                                ->weight(FontWeight::Bold),

                            TextEntry::make('website_url')
                                ->label('Website URL')
                                ->url(fn (?string $state): ?string => $state)
                                ->openUrlInNewTab()
                                ->placeholder('—'),

                            TextEntry::make('description')
                                ->label('Description')
                                ->html()
                                ->placeholder('No description provided.')
                                ->columnSpanFull(),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Logo Preview')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            ImageEntry::make('logo')
                                ->label('Logo')
                                ->state(fn (Partner $record): string => $record->logo_url)
                                ->height(80),
                        ]),

                    Section::make('Status')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->schema([
                            TextEntry::make('sort_order')
                                ->label('Order'),

                            IconEntry::make('is_active')
                                ->label('Active')
                                ->boolean(),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
