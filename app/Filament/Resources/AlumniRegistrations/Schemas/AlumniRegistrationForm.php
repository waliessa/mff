<?php

namespace App\Filament\Resources\AlumniRegistrations\Schemas;

use App\Models\AlumniRegistration;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class AlumniRegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Personal & Academic Profile')
                        ->description('Core details submitted by the alumnus.')
                        ->icon(Heroicon::OutlinedUser)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Full Name')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('age')
                                        ->label('Age')
                                        ->required()
                                        ->maxLength(10),
                                ]),

                            Grid::make(3)
                                ->schema([
                                    Radio::make('gender')
                                        ->label('Gender')
                                        ->options(AlumniRegistration::genderOptions())
                                        ->inline()
                                        ->required(),

                                    TextInput::make('region')
                                        ->label('Region / Area')
                                        ->placeholder('e.g. Gilgit, Hunza, Nagar')
                                        ->required()
                                        ->maxLength(100),

                                    TextInput::make('language')
                                        ->label('Language(s)')
                                        ->placeholder('e.g. Shina, Burushaski, Urdu')
                                        ->required()
                                        ->maxLength(100),
                                ]),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('current_occupation')
                                        ->label('Current Occupation')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('graduation_year')
                                        ->label('Year of Graduation / Period')
                                        ->required()
                                        ->maxLength(30),
                                ]),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('current_city')
                                        ->label('Current City')
                                        ->required()
                                        ->maxLength(100),

                                    Select::make('field')
                                        ->label('Professional Field')
                                        ->options(AlumniRegistration::fieldOptions())
                                        ->searchable(),
                                ]),
                        ]),

                    Section::make('Alumni Story & Testimonial')
                        ->description('Story submitted for publication consideration.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Textarea::make('story')
                                ->label('Story / MFF Experience')
                                ->rows(5)
                                ->maxLength(3000),

                            FileUpload::make('photo')
                                ->label('Alumnus Photo')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('alumni')
                                ->visibility('public'),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Contact Details')
                        ->icon(Heroicon::OutlinedEnvelope)
                        ->schema([
                            TextInput::make('email')
                                ->label('Email Address')
                                ->email()
                                ->required(),

                            TextInput::make('phone')
                                ->label('Phone Number')
                                ->tel()
                                ->required(),
                        ]),

                    Section::make('Involvement & Consent')
                        ->icon(Heroicon::OutlinedHandRaised)
                        ->schema([
                            Toggle::make('volunteer_with_mff')
                                ->label('Volunteer with MFF?')
                                ->helperText('Alumnus wants to volunteer time or skills.'),

                            Toggle::make('publish_story_consent')
                                ->label('Publish on Website Consent?')
                                ->helperText('Consented to display story publicly on MFF alumni directory.'),
                        ]),

                    Section::make('Administrative Status')
                        ->icon(Heroicon::OutlinedCog6Tooth)
                        ->schema([
                            Select::make('status')
                                ->label('Review Status')
                                ->options(AlumniRegistration::statusOptions())
                                ->default('pending')
                                ->required(),

                            Textarea::make('admin_notes')
                                ->label('Internal Admin Notes')
                                ->placeholder('Notes on follow-up, verification, or outreach...')
                                ->rows(3),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
