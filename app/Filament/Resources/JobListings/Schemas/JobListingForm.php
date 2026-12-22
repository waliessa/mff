<?php

namespace App\Filament\Resources\JobListings\Schemas;

use App\Models\JobListing;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class JobListingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Position Overview')
                        ->description('Core role details and categorization.')
                        ->icon(Heroicon::OutlinedBriefcase)
                        ->schema([
                            TextInput::make('title')
                                ->label('Job Title')
                                ->placeholder('e.g. Special Education Teacher')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (string $operation, $state, callable $set) {
                                    if ($operation === 'create' && filled($state)) {
                                        $set('slug', Str::slug($state));
                                    }
                                }),

                            TextInput::make('slug')
                                ->label('URL Slug')
                                ->required()
                                ->unique(JobListing::class, 'slug', ignoreRecord: true)
                                ->maxLength(255),

                            Grid::make(2)
                                ->schema([
                                    Select::make('department')
                                        ->label('Department / Wing')
                                        ->options(JobListing::departmentOptions())
                                        ->required()
                                        ->searchable(),

                                    Select::make('employment_type')
                                        ->label('Employment Type')
                                        ->options(JobListing::employmentTypeOptions())
                                        ->default('Full-time')
                                        ->required(),
                                ]),

                            Grid::make(3)
                                ->schema([
                                    TextInput::make('location')
                                        ->label('Job Location')
                                        ->default('Gilgit, Gilgit-Baltistan')
                                        ->required(),

                                    TextInput::make('experience_level')
                                        ->label('Experience Required')
                                        ->placeholder('e.g. 2-3 Years')
                                        ->default('1-2 Years')
                                        ->required(),

                                    TextInput::make('positions_count')
                                        ->label('No. of Positions')
                                        ->numeric()
                                        ->default(1)
                                        ->minValue(1),
                                ]),

                            TextInput::make('salary_range')
                                ->label('Salary / Compensation')
                                ->placeholder('e.g. Market Competitive or PKR 75,000 - 90,000')
                                ->maxLength(150),
                        ]),

                    Section::make('Job Description & Responsibilities')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            RichEditor::make('description')
                                ->label('Detailed Job Description / Role Summary')
                                ->required()
                                ->columnSpanFull(),

                            RichEditor::make('responsibilities')
                                ->label('Key Responsibilities / Duties')
                                ->columnSpanFull(),

                            RichEditor::make('requirements')
                                ->label('Qualifications & Requirements')
                                ->columnSpanFull(),

                            Textarea::make('benefits')
                                ->label('Benefits & Institutional Perks')
                                ->placeholder('e.g. Medical coverage, professional training, provident fund...')
                                ->rows(3)
                                ->columnSpanFull(),

                            Textarea::make('how_to_apply')
                                ->label('How to Apply Instructions')
                                ->placeholder('Email CV to hro@mff.org.pk or apply online...')
                                ->rows(3)
                                ->columnSpanFull(),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Posting Dates & Archive Settings')
                        ->description('Deadlines and automatic archive behavior.')
                        ->icon(Heroicon::OutlinedCalendar)
                        ->schema([
                            DatePicker::make('posted_date')
                                ->label('Date Posted')
                                ->default(now())
                                ->required(),

                            DatePicker::make('closing_date')
                                ->label('Closing Date / Application Deadline')
                                ->default(now()->addDays(20))
                                ->required()
                                ->helperText('After this date, the job will be marked as Closed/Archived.'),

                            Select::make('status')
                                ->label('Listing Status')
                                ->options(JobListing::statusOptions())
                                ->default('open')
                                ->required()
                                ->helperText('Set to "Archived" or "Closed" to close applications immediately.'),

                            Toggle::make('auto_archive_on_close')
                                ->label('Auto-Archive After Closing Date')
                                ->helperText('Display in the public past vacancies archive once deadline passes.')
                                ->default(true),

                            Toggle::make('is_active')
                                ->label('Published on Website')
                                ->default(true),

                            Toggle::make('is_featured')
                                ->label('Featured Vacancy')
                                ->default(false),

                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0),
                        ]),

                    Section::make('Application Channels')
                        ->icon(Heroicon::OutlinedEnvelope)
                        ->schema([
                            TextInput::make('application_email')
                                ->label('HR Application Email')
                                ->email()
                                ->default('hro@mff.org.pk')
                                ->required(),

                            FileUpload::make('attachment_form_url')
                                ->label('Downloadable Job Form / TORs (PDF)')
                                ->disk('public')
                                ->directory('careers')
                                ->visibility('public')
                                ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                                ->helperText('Optional PDF job description or application form.'),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
