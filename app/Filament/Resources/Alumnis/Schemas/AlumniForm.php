<?php

namespace App\Filament\Resources\Alumnis\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class AlumniForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Alumni Profile & Success Story')
                        ->description('Enter the alumni member details, their journey, and fond memories of MFF.')
                        ->icon(Heroicon::OutlinedAcademicCap)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Full Name')
                                        ->placeholder('e.g. Dr. Shagoofa')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('profession')
                                        ->label('Current Profession / Role')
                                        ->placeholder('e.g. Dentist at Rehman Hospital')
                                        ->maxLength(255),
                                ]),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('institution')
                                        ->label('Institution / Organization / Higher Education')
                                        ->placeholder('e.g. AKHSS Hunza, AKHSS Gilgit, IMDC')
                                        ->maxLength(255),

                                    TextInput::make('batch')
                                        ->label('Batch / Program Period')
                                        ->placeholder('e.g. MFF Alumna, Class of 2018, YES Scholar')
                                        ->maxLength(100),
                                ]),

                            Textarea::make('story')
                                ->label('Alumni Story / Testimonial')
                                ->placeholder('Share how MFF shaped their academic foundation, personal strength, or current career...')
                                ->rows(6)
                                ->required()
                                ->maxLength(2000),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Portrait Photo')
                        ->description('Optional photograph of the alumnus.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('photo')
                                ->label('Alumnus Photo')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('alumni')
                                ->visibility('public')
                                ->helperText('Portrait photo (optional). Stories without photos will display as clean quote cards.'),
                        ]),

                    Section::make('Visibility & Sorting')
                        ->schema([
                            Toggle::make('is_featured')
                                ->label('Featured')
                                ->helperText('Highlight prominently at the top.')
                                ->default(false),

                            Toggle::make('is_active')
                                ->label('Visible on Public Website')
                                ->default(true),

                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers appear first.'),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
