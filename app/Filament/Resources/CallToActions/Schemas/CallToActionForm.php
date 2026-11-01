<?php

namespace App\Filament\Resources\CallToActions\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CallToActionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Call to Action Content')
                        ->description('Craft the headline, badge, and persuasive statement.')
                        ->icon(Heroicon::OutlinedMegaphone)
                        ->schema([
                            TextInput::make('name')
                                ->label('Internal Reference Name')
                                ->placeholder('e.g. Transforming Lives - Main CTA')
                                ->required()
                                ->maxLength(255)
                                ->helperText('Used for administrative identification in the dashboard.')
                                ->columnSpanFull(),

                            TextInput::make('badge_text')
                                ->label('Badge / Kicker')
                                ->placeholder('e.g. Make A Difference')
                                ->maxLength(100)
                                ->helperText('Small upper pill displayed above the headline.'),

                            TextInput::make('heading')
                                ->label('Main Headline')
                                ->placeholder('e.g. Transforming Lives Through Education')
                                ->required()
                                ->maxLength(255)
                                ->columnSpanFull(),

                            Textarea::make('description')
                                ->label('Supporting Message')
                                ->placeholder('e.g. Your support can transform a child\'s future. Whether through donations, volunteering, or partnerships...')
                                ->rows(4)
                                ->required()
                                ->columnSpanFull(),
                        ]),

                    Section::make('Action Buttons')
                        ->description('Configure primary and secondary links.')
                        ->icon(Heroicon::OutlinedCursorArrowRays)
                        ->schema([
                            TextInput::make('primary_button_text')
                                ->label('Primary Button Label')
                                ->placeholder('e.g. Learn more, Get Involved')
                                ->maxLength(100),

                            TextInput::make('primary_button_url')
                                ->label('Primary Button URL')
                                ->placeholder('e.g. /#involved or https://...')
                                ->maxLength(255),

                            TextInput::make('secondary_button_text')
                                ->label('Secondary Button Label (Optional)')
                                ->placeholder('e.g. Contact Us')
                                ->maxLength(100),

                            TextInput::make('secondary_button_url')
                                ->label('Secondary Button URL')
                                ->placeholder('e.g. /#contact')
                                ->maxLength(255),
                        ])
                        ->columns(2),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Page Visibility')
                        ->description('Choose which pages display this banner.')
                        ->icon(Heroicon::OutlinedGlobeAlt)
                        ->schema([
                            CheckboxList::make('display_pages')
                                ->label('Show on Which Pages')
                                ->options([
                                    'all' => 'All Public Pages (Global)',
                                    'about' => 'About Page (/about)',
                                    'home' => 'Home Page (/)',
                                    'programs' => 'Program Details (/programs/*)',
                                    'updates' => 'News & Events (/updates/*)',
                                ])
                                ->columns(1)
                                ->default(['about', 'home'])
                                ->helperText('Select one or more pages where this CTA banner will appear automatically.'),
                        ]),

                    Section::make('Styling & Status')
                        ->description('Customize background theme.')
                        ->icon(Heroicon::OutlinedPaintBrush)
                        ->schema([
                            Select::make('background_style')
                                ->label('Theme & Background')
                                ->options([
                                    'mff_gradient' => 'MFF Gradient (Orange to Green)',
                                    'orange_solid' => 'Warm MFF Orange',
                                    'slate_dark' => 'Deep Slate Dark Theme',
                                    'emerald_gradient' => 'Emerald Green Accent',
                                ])
                                ->default('mff_gradient')
                                ->required(),

                            TextInput::make('sort_order')
                                ->label('Priority Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers appear first when multiple CTAs are active.'),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
