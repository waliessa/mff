<?php

namespace App\Filament\Resources\LatestInsights\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class LatestInsightForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Video Card Information')
                        ->description('Configure the title, video link, and duration for this video card.')
                        ->icon(Heroicon::OutlinedPlayCircle)
                        ->schema([
                            TextInput::make('title')
                                ->label('Video Title')
                                ->placeholder('e.g. Awareness Campaign on Digital Citizenship.')
                                ->required()
                                ->maxLength(255),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('video_url')
                                        ->label('Video URL')
                                        ->placeholder('https://www.youtube.com/watch?v=...')
                                        ->helperText('Paste a YouTube link or embed URL.')
                                        ->required()
                                        ->maxLength(500),

                                    TextInput::make('duration')
                                        ->label('Video Duration')
                                        ->placeholder('e.g. 3:05')
                                        ->default('3:00')
                                        ->helperText('Format: MM:SS (e.g. 3:05, 4:23)')
                                        ->required()
                                        ->maxLength(20),
                                ]),
                        ]),

                    Section::make('Thumbnail Media')
                        ->description('Upload or provide a poster thumbnail for the video card.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('thumbnail')
                                ->label('Thumbnail Image')
                                ->disk('public')
                                ->directory('insights/thumbnails')
                                ->image()
                                ->imageEditor()
                                ->helperText('Recommended 16:9 aspect ratio (e.g. 640x360 px). If left blank, a placeholder will be used.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Visibility & Order')
                        ->description('Control publishing status and order of appearance.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers appear first in the gallery.')
                                ->required(),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->helperText('Visible in the Latest Insights video gallery on the homepage.')
                                ->default(true),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
