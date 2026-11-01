<?php

namespace App\Filament\Resources\ImpactMetrics\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ImpactMetricForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Metric Card Details')
                        ->description('Configure the title, metric value, and description for this impact card.')
                        ->icon(Heroicon::OutlinedSparkles)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('title')
                                        ->label('Metric Title')
                                        ->placeholder('e.g. Students Served')
                                        ->required()
                                        ->maxLength(100),
                                    TextInput::make('value')
                                        ->label('Metric Value / Stat')
                                        ->placeholder('e.g. 500+, 95%, 15+')
                                        ->helperText('Prominently displayed in large bold text.')
                                        ->required()
                                        ->maxLength(50),
                                ]),
                            Textarea::make('description')
                                ->label('Card Small Paragraph / Description')
                                ->placeholder('e.g. Children receiving quality inclusive education and therapies.')
                                ->helperText('A short paragraph displayed beneath the stat value on this card.')
                                ->rows(3)
                                ->maxLength(255),
                        ]),

                    Section::make('Visual Appearance')
                        ->description('Customize the icon and theme color used for this card.')
                        ->icon(Heroicon::OutlinedPaintBrush)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    Select::make('icon')
                                        ->label('Card Icon')
                                        ->options([
                                            'users' => '👥 Users / Students',
                                            'certificate' => '📜 Certificate / Diploma',
                                            'heart' => '❤️ Heart / Care & Therapy',
                                            'award' => '🏆 Award / Ribbon Badge',
                                            'trending-up' => '📈 Trending Up / Growth',
                                            'map-pin' => '📍 Map Pin / Locations',
                                            'book-open' => '📖 Book / Education',
                                            'academic-cap' => '🎓 Graduation Cap',
                                            'building' => '🏫 Building / Campus',
                                            'sparkles' => '✨ Sparkles / Excellence',
                                        ])
                                        ->default('users')
                                        ->required()
                                        ->native(false),
                                    Select::make('color')
                                        ->label('Accent Color')
                                        ->options([
                                            'orange' => '🟧 MFF Orange (#EF7F2E)',
                                            'green' => '🟩 MFF Green (#2AAC59)',
                                        ])
                                        ->default('orange')
                                        ->required()
                                        ->native(false),
                                ]),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Publishing & Ordering')
                        ->description('Control visibility and sorting on the homepage.')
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
                                ->helperText('Toggle whether this card is visible to website visitors.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
