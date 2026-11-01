<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Partner / Supporter Information')
                        ->description('Core details about the partner organization or sponsor.')
                        ->icon(Heroicon::OutlinedBuildingOffice2)
                        ->schema([
                            TextInput::make('name')
                                ->label('Partner / Organization Name')
                                ->placeholder('e.g. HABA, Canéva, IDruide')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('website_url')
                                ->label('Website URL (Optional)')
                                ->placeholder('https://www.example.com')
                                ->url()
                                ->maxLength(255)
                                ->helperText('If provided, clicking the logo on the website will open this link in a new tab.'),

                            Textarea::make('description')
                                ->label('Description / Partnership Note')
                                ->placeholder('Brief summary of how this partner collaborates with Mehnaz Fatima Foundation...')
                                ->rows(3)
                                ->maxLength(500),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Partner Logo')
                        ->description('Clean transparent SVG or PNG.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('logo')
                                ->label('Logo Image')
                                ->disk('public')
                                ->directory('partners/logos')
                                ->image()
                                ->imageEditor()
                                ->helperText('Recommended: SVG, PNG, or WebP with transparent or white background.'),
                        ]),

                    Section::make('Display Settings')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Display Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers appear first in the slider.'),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true)
                                ->helperText('Toggle visibility in the Partners slider.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
