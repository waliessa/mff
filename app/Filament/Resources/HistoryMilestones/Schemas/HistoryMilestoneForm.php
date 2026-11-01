<?php

namespace App\Filament\Resources\HistoryMilestones\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class HistoryMilestoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Milestone Identity & Headings')
                        ->description('Define the milestone timeline point and key headline.')
                        ->icon(Heroicon::OutlinedClock)
                        ->schema([
                            TextInput::make('year')
                                ->label('Timeline Year / Label')
                                ->placeholder('e.g. 1998, 2005, 2010, 2017, Today')
                                ->required()
                                ->maxLength(50)
                                ->helperText('Displayed on the interactive timeline buttons.'),

                            TextInput::make('year_badge')
                                ->label('Badge Text (Optional)')
                                ->placeholder('e.g. 1998, The Beginning, Today')
                                ->maxLength(100)
                                ->helperText('Highlighted pill above the title in the story box.'),

                            TextInput::make('title')
                                ->label('Milestone Title')
                                ->placeholder('e.g. Mehnaz Fatima Educational & Welfare Organization (MFEWO) Established')
                                ->required()
                                ->maxLength(255)
                                ->columnSpanFull(),

                            TextInput::make('summary')
                                ->label('Summary Subtitle')
                                ->placeholder('e.g. Founded as MFEWO; launched first Montessori in Gilgit.')
                                ->maxLength(255)
                                ->columnSpanFull(),
                        ])
                        ->columns(2),

                    Section::make('Milestone Narrative & Key Achievement')
                        ->description('The detailed story and impact takeaway for this milestone.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Textarea::make('body')
                                ->label('Detailed Story / Body')
                                ->placeholder('Full description of the milestone achievements and community context...')
                                ->rows(4)
                                ->required()
                                ->columnSpanFull(),

                            TextInput::make('key_achievement')
                                ->label('Key Achievement Takeaway')
                                ->placeholder('e.g. Pioneered early years Montessori education across Gilgit-Baltistan.')
                                ->maxLength(255)
                                ->helperText('Displayed at the bottom of the card with an accent icon.')
                                ->columnSpanFull(),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Publication & Order')
                        ->description('Manage display visibility and ordering.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers appear earlier on the timeline.'),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true)
                                ->helperText('Toggle whether this milestone appears on the About page.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
