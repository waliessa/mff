<?php

namespace App\Filament\Resources\InvolvementOpportunities\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class InvolvementOpportunityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Card Details')
                        ->description('Configure the title and descriptive paragraph for this action card.')
                        ->icon(Heroicon::OutlinedSparkles)
                        ->schema([
                            TextInput::make('title')
                                ->label('Card Title')
                                ->placeholder('e.g. Donate, Volunteer, Career Opportunities')
                                ->required()
                                ->maxLength(100),
                            Textarea::make('description')
                                ->label('Short Paragraph / Description')
                                ->placeholder('e.g. Support our mission with one-time or recurring donations. Every contribution makes a difference.')
                                ->rows(3)
                                ->required()
                                ->maxLength(500),
                        ]),

                    Section::make('Appearance & Theme')
                        ->description('Select the icon and color styling for this card.')
                        ->icon(Heroicon::OutlinedPaintBrush)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    Select::make('icon')
                                        ->label('Icon')
                                        ->options([
                                            'heart' => '❤️ Heart (Donate / Care)',
                                            'users' => '👥 Users (Volunteer / Community)',
                                            'briefcase' => '💼 Briefcase (Careers / Jobs)',
                                            'handshake' => '🤝 Handshake (Partnership / CSR)',
                                            'book-open' => '📖 Book Open (Education)',
                                            'academic-cap' => '🎓 Academic Cap (Mentorship)',
                                            'sparkles' => '✨ Sparkles (Initiatives)',
                                        ])
                                        ->default('heart')
                                        ->required()
                                        ->native(false),
                                    Select::make('theme_style')
                                        ->label('Theme Styling')
                                        ->options([
                                            'orange_solid' => '🟧 Solid MFF Orange (White Button)',
                                            'orange_soft' => '⬜ Neutral Slate (MFF Orange Button)',
                                            'green_soft' => '🟩 MFF Soft Green (Green Button)',
                                            'amber_soft' => '🟨 Soft Amber (Amber Button)',
                                        ])
                                        ->default('orange_solid')
                                        ->required()
                                        ->native(false),
                                ]),
                        ]),

                    Section::make('Key Bullet Points')
                        ->description('List of key action items or opportunities shown on the card.')
                        ->icon(Heroicon::OutlinedListBullet)
                        ->schema([
                            TagsInput::make('bullet_points')
                                ->label('Bullet Points')
                                ->placeholder('Type bullet item and press Enter')
                                ->helperText('e.g. One-time Donation, Monthly Giving, Sponsor a Child'),
                        ]),

                    Section::make('Call to Action Button')
                        ->description('Configure the button label and target link.')
                        ->icon(Heroicon::OutlinedCursorArrowRays)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('button_label')
                                        ->label('Button Label')
                                        ->default('Learn more')
                                        ->required(),
                                    TextInput::make('button_url')
                                        ->label('Target URL / Section Anchor')
                                        ->default('#contact')
                                        ->placeholder('e.g. #donate, #contact, /programs')
                                        ->required(),
                                ]),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Publishing & Order')
                        ->description('Control visibility and sorting in the grid.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Cards are ordered ascending (0, 1, 2...).')
                                ->required(),
                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true)
                                ->helperText('Toggle whether this card is visible to visitors.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
