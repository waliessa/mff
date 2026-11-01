<?php

namespace App\Filament\Resources\VolunteerApplications\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class VolunteerApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Applicant Personal Information')
                    ->icon(Heroicon::OutlinedUser)
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('full_name')
                                    ->label('Full Name')
                                    ->required()
                                    ->maxLength(150),

                                TextInput::make('email')
                                    ->label('Email Address')
                                    ->email()
                                    ->required()
                                    ->maxLength(150),

                                TextInput::make('phone')
                                    ->label('Phone / WhatsApp')
                                    ->tel()
                                    ->telRegex('/^[+]?[0-9\s().\/-]+(?:\s*(?:ext|x|ext\.)\s*[0-9]+)?$/i')
                                    ->required()
                                    ->maxLength(50),
                            ]),

                        Grid::make(3)
                            ->schema([
                                TextInput::make('city')
                                    ->label('City / Location')
                                    ->placeholder('e.g. Gilgit, Danyore, Jutial')
                                    ->maxLength(100),

                                TextInput::make('preferred_role')
                                    ->label('Preferred Role / Area')
                                    ->placeholder('e.g. Classroom support, Therapy, Events')
                                    ->maxLength(100),

                                TextInput::make('hours_per_week')
                                    ->label('Weekly Time Commitment')
                                    ->placeholder('e.g. 4-8 hours / week')
                                    ->maxLength(100),
                            ]),

                        Textarea::make('motivation')
                            ->label('Applicant Motivation & Background')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Administrative Status & Review Notes')
                    ->icon(Heroicon::OutlinedClipboardDocumentCheck)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('status')
                                    ->label('Application Status')
                                    ->options([
                                        'pending' => 'Pending Review',
                                        'reviewed' => 'Reviewed',
                                        'contacted' => 'Contacted / Interview Scheduled',
                                        'accepted' => 'Accepted & Assigned',
                                        'rejected' => 'Archived / Rejected',
                                    ])
                                    ->default('pending')
                                    ->required(),

                                TextInput::make('availability')
                                    ->label('Availability Notes')
                                    ->placeholder('e.g. Weekday mornings, Weekends'),
                            ]),

                        Textarea::make('notes')
                            ->label('Internal Admin Notes')
                            ->placeholder('Add internal notes regarding interviews, orientation scheduling, or supervisor assignments...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
