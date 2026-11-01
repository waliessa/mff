<?php

namespace App\Filament\Resources\VolunteerRoles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class VolunteerRoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Role Details & Description')
                    ->description('Define the volunteer opportunity title, category badge, and responsibilities.')
                    ->icon(Heroicon::OutlinedUserGroup)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')
                                    ->label('Role Title')
                                    ->placeholder('e.g. Classroom support, Rehabilitation Assistance')
                                    ->required()
                                    ->maxLength(150),

                                TextInput::make('badge')
                                    ->label('Category / Focus Badge')
                                    ->placeholder('e.g. Inclusive Classroom, Clinical Therapy, Community Outreach')
                                    ->maxLength(100),
                            ]),

                        Textarea::make('description')
                            ->label('Role Description & Activities')
                            ->placeholder('Describe how volunteers assist in this area...')
                            ->rows(3)
                            ->required()
                            ->columnSpanFull(),

                        Grid::make(3)
                            ->schema([
                                Select::make('color')
                                    ->label('Accent Color Theme')
                                    ->options([
                                        'orange' => 'MFF Orange',
                                        'green' => 'MFF Green',
                                    ])
                                    ->default('orange')
                                    ->required(),

                                TextInput::make('sort_order')
                                    ->label('Display Order')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),

                                Toggle::make('is_active')
                                    ->label('Active on Volunteer Page')
                                    ->default(true),
                            ]),
                    ]),

                Section::make('Visual Icon & Illustration')
                    ->description('Optionally upload a custom illustration or select an icon.')
                    ->icon(Heroicon::OutlinedPhoto)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('icon')
                                    ->label('Heroicon Icon Preset')
                                    ->options([
                                        'academic-cap' => 'Academic Cap (Education)',
                                        'heart' => 'Heart (Care / Therapy)',
                                        'user-group' => 'User Group (Community Outreach)',
                                        'gift' => 'Gift (Events / Fundraising)',
                                        'sparkles' => 'Sparkles (General)',
                                        'hand-raised' => 'Hand Raised (Assistance)',
                                    ])
                                    ->default('academic-cap'),

                                FileUpload::make('icon_image')
                                    ->label('Custom Icon / Card Illustration (Optional)')
                                    ->disk('public')
                                    ->directory('volunteer/roles')
                                    ->image()
                                    ->helperText('PNG/SVG illustration shown at the top of the card.'),
                            ]),
                    ]),
            ]);
    }
}
