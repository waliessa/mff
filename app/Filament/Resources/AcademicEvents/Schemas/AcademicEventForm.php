<?php

namespace App\Filament\Resources\AcademicEvents\Schemas;

use App\Models\AcademicEvent;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class AcademicEventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Event Overview & Details')
                        ->description('Core title, category type, and description.')
                        ->icon(Heroicon::OutlinedCalendarDays)
                        ->schema([
                            TextInput::make('title')
                                ->label('Event Title')
                                ->placeholder('e.g. First Term Final Examinations 2026')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (string $operation, ?string $state, callable $set): void {
                                    if ($operation === 'create' && filled($state)) {
                                        $set('slug', Str::slug($state));
                                    }
                                }),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('slug')
                                        ->label('URL Slug')
                                        ->placeholder('e.g. first-term-final-examinations-2026')
                                        ->required()
                                        ->maxLength(255)
                                        ->unique(ignoreRecord: true),

                                    Select::make('category')
                                        ->label('Event Category')
                                        ->options(AcademicEvent::categories())
                                        ->default(AcademicEvent::CATEGORY_ACADEMIC)
                                        ->required()
                                        ->native(false),
                                ]),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('badge_label')
                                        ->label('Badge / Pill Tag')
                                        ->placeholder('e.g. Public Holiday, Term Exam, Gala')
                                        ->maxLength(50)
                                        ->helperText('Short label shown on calendar cards.'),

                                    TextInput::make('target_audience')
                                        ->label('Target Audience')
                                        ->placeholder('e.g. All Students, ECD & Primary, Parents')
                                        ->maxLength(100),
                                ]),

                            TextInput::make('location')
                                ->label('Location / Venue (Optional)')
                                ->placeholder('e.g. Main Auditorium, School Sports Grounds, Online')
                                ->maxLength(255),

                            Textarea::make('description')
                                ->label('Detailed Description / Instructions')
                                ->placeholder('Add event notes, parent guidelines, dress code, or schedule details...')
                                ->rows(4),
                        ]),

                    Section::make('Date, Schedule & Timing')
                        ->description('Specify single day, date span, and optional timing.')
                        ->icon(Heroicon::OutlinedClock)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    DatePicker::make('start_date')
                                        ->label('Start Date')
                                        ->required()
                                        ->native(false)
                                        ->displayFormat('d M Y'),

                                    DatePicker::make('end_date')
                                        ->label('End Date (Optional)')
                                        ->native(false)
                                        ->displayFormat('d M Y')
                                        ->helperText('Leave empty for single-day events or select the concluding date for multi-day spans.'),
                                ]),

                            Toggle::make('is_all_day')
                                ->label('All Day Event')
                                ->default(true)
                                ->live()
                                ->helperText('Disable to specify exact start and end times.'),

                            Grid::make(2)
                                ->schema([
                                    TimePicker::make('start_time')
                                        ->label('Start Time')
                                        ->native(false)
                                        ->visible(fn (callable $get) => ! $get('is_all_day')),

                                    TimePicker::make('end_time')
                                        ->label('End Time')
                                        ->native(false)
                                        ->visible(fn (callable $get) => ! $get('is_all_day')),
                                ]),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Calendar Marking')
                        ->description('Configure calendar marker & milestone highlight.')
                        ->icon(Heroicon::OutlinedBookmark)
                        ->schema([
                            Toggle::make('is_highlighted')
                                ->label('Mark as Major Milestone')
                                ->default(false)
                                ->helperText('Featured with prominent badge marking on the monthly calendar grid and Term Summary.'),

                            ColorPicker::make('color')
                                ->label('Custom Color Marker')
                                ->helperText('Leave blank to use the category theme color automatically.'),
                        ]),

                    Section::make('Document Attachment')
                        ->description('Optional syllabus, date sheet, or circular.')
                        ->icon(Heroicon::OutlinedPaperClip)
                        ->schema([
                            FileUpload::make('attachment_path')
                                ->label('Downloadable File / Circular')
                                ->disk('public')
                                ->directory('academic-calendar')
                                ->acceptedFileTypes([
                                    'application/pdf',
                                    'application/msword',
                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                    'image/jpeg',
                                    'image/png',
                                ])
                                ->maxSize(15360)
                                ->downloadable()
                                ->openable()
                                ->helperText('Upload circular PDF or date sheet (up to 15MB).'),
                        ]),

                    Section::make('Publishing & Order')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->schema([
                            Toggle::make('is_active')
                                ->label('Active on Public Calendar')
                                ->default(true),

                            TextInput::make('sort_order')
                                ->label('Sort Priority')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers display first for events on the same day.'),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
