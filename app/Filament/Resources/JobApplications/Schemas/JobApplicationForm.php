<?php

namespace App\Filament\Resources\JobApplications\Schemas;

use App\Models\JobApplication;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class JobApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Applicant Information')
                        ->icon(Heroicon::OutlinedUser)
                        ->schema([
                            Select::make('job_listing_id')
                                ->label('Target Job Vacancy')
                                ->relationship('jobListing', 'title')
                                ->searchable()
                                ->preload()
                                ->required(),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('applicant_name')
                                        ->label('Full Name')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('email')
                                        ->label('Email Address')
                                        ->email()
                                        ->required(),
                                ]),

                            Grid::make(3)
                                ->schema([
                                    TextInput::make('phone')
                                        ->label('Phone Number')
                                        ->tel()
                                        ->required(),

                                    TextInput::make('city')
                                        ->label('Current City')
                                        ->placeholder('e.g. Gilgit, Islamabad'),

                                    TextInput::make('experience_years')
                                        ->label('Total Experience')
                                        ->placeholder('e.g. 3 Years'),
                                ]),

                            TextInput::make('current_position')
                                ->label('Current / Most Recent Position')
                                ->placeholder('e.g. Special Educator at XYZ'),
                        ]),

                    Section::make('Cover Letter & Introduction')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Textarea::make('cover_letter')
                                ->label('Applicant Statement / Cover Letter')
                                ->rows(5),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('CV / Resume Document')
                        ->icon(Heroicon::OutlinedPaperClip)
                        ->schema([
                            FileUpload::make('resume_path')
                                ->label('Resume Document (PDF/Word)')
                                ->disk('public')
                                ->directory('resumes')
                                ->visibility('public')
                                ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                                ->required(fn (string $operation): bool => $operation === 'create')
                                ->dehydrated(fn ($state): bool => filled($state)),
                        ]),

                    Section::make('Review & Status')
                        ->icon(Heroicon::OutlinedClock)
                        ->schema([
                            Select::make('status')
                                ->label('Hiring Status')
                                ->options(JobApplication::statusOptions())
                                ->default('pending')
                                ->required(),

                            Textarea::make('admin_notes')
                                ->label('HR Review Notes')
                                ->placeholder('Notes on qualifications, interview scheduling...')
                                ->rows(4),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
