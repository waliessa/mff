<?php

namespace App\Filament\Resources\AboutPillars\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class AboutPillarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Pillar Classification & Heading')
                        ->description('Define whether this card represents Vision, Mission, Core Values, or a custom pillar.')
                        ->icon(Heroicon::OutlinedSparkles)
                        ->schema([
                            Select::make('type')
                                ->label('Pillar Type')
                                ->options([
                                    'vision' => 'Vision',
                                    'mission' => 'Mission',
                                    'core_values' => 'Core Values',
                                    'custom' => 'Custom Pillar Card',
                                ])
                                ->default('custom')
                                ->required(),

                            TextInput::make('title')
                                ->label('Card Title')
                                ->placeholder('e.g. Vision, Mission, Core Values')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('badge')
                                ->label('Footer Highlight / Badge')
                                ->placeholder('e.g. Equal Opportunity for All, Compassion & Excellence')
                                ->maxLength(255)
                                ->helperText('Displayed at the bottom of the card as a guiding tagline.'),

                            Select::make('icon')
                                ->label('Card Icon')
                                ->options([
                                    'heroicon-o-eye' => 'Eye (Vision / Discovery)',
                                    'heroicon-o-shield-check' => 'Shield / Compassion (Mission)',
                                    'heroicon-o-heart' => 'Heart (Values / Compassion)',
                                    'heroicon-o-sparkles' => 'Sparkles (Excellence)',
                                    'heroicon-o-academic-cap' => 'Academic Cap (Education)',
                                    'heroicon-o-user-group' => 'User Group (Community)',
                                ])
                                ->default('heroicon-o-sparkles'),
                        ])
                        ->columns(2),

                    Section::make('Pillar Description & Sub-Items')
                        ->description('Detailed statement or list of values.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Textarea::make('description')
                                ->label('Statement / Description')
                                ->placeholder('Primary description for this pillar...')
                                ->rows(4)
                                ->columnSpanFull(),

                            TagsInput::make('items')
                                ->label('Core Values / Sub-Bullet Items (Optional)')
                                ->placeholder('Type value & press Enter (e.g. Respect & Dignity)')
                                ->helperText('Used for listing specific values (e.g., Respect & Dignity, Inclusion for All).')
                                ->columnSpanFull(),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Display & Ordering')
                        ->description('Manage display visibility and ordering.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
