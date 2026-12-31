<?php

namespace App\Filament\Resources\Trainings\Schemas;

use App\Enums\TrainingSection;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class TrainingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Training Classification & Core Details')
                        ->description('Choose which section on the Trainings & Professional Development page this record belongs to.')
                        ->icon(Heroicon::OutlinedAcademicCap)
                        ->schema([
                            Select::make('section')
                                ->label('Training Section / Category')
                                ->options(TrainingSection::options())
                                ->default(TrainingSection::RecentMff->value)
                                ->required()
                                ->live()
                                ->native(false)
                                ->columnSpanFull(),

                            TextInput::make('title')
                                ->label(fn (Get $get): string => match (self::resolveSection($get('section'))) {
                                    TrainingSection::LongProgramme => 'Training Topic / Grade',
                                    TrainingSection::IsoiInternship => 'Teacher Name (Heading)',
                                    default => 'Session / Training Title',
                                })
                                ->placeholder(fn (Get $get): string => match (self::resolveSection($get('section'))) {
                                    TrainingSection::LongProgramme => 'e.g. Intellectual disability, Grade 3, Whole School Improvement Programme',
                                    TrainingSection::IsoiInternship => 'e.g. Ms. Jamila Akhter',
                                    default => 'e.g. Supporting Children with Speech and Hearing Challenges',
                                })
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (string $operation, ?string $state, callable $set, Get $get): void {
                                    if ($operation === 'create' && filled($state)) {
                                        $set('slug', Str::slug($state));
                                    }

                                    if (self::resolveSection($get('section')) === TrainingSection::IsoiInternship && blank($get('participant_name')) && filled($state)) {
                                        $set('participant_name', $state);
                                    }
                                })
                                ->columnSpanFull(),

                            TextInput::make('slug')
                                ->label('URL Slug')
                                ->placeholder('auto-generated-from-title')
                                ->required()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true)
                                ->helperText('Unique identifier for anchoring and direct references.')
                                ->columnSpanFull(),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('participant_name')
                                        ->label(fn (Get $get): string => self::resolveSection($get('section')) === TrainingSection::IsoiInternship ? 'Teacher Name' : 'Participant Name')
                                        ->placeholder('e.g. Ms. Fozia Khwaja or All staff')
                                        ->maxLength(255)
                                        ->required(fn (Get $get): bool => in_array(self::resolveSection($get('section')), [
                                            TrainingSection::LongProgramme,
                                            TrainingSection::IsoiInternship,
                                        ], true))
                                        ->visible(fn (Get $get): bool => in_array(self::resolveSection($get('section')), [
                                            TrainingSection::LongProgramme,
                                            TrainingSection::IsoiInternship,
                                        ], true)),

                                    TextInput::make('facilitator')
                                        ->label('Facilitator / Lead')
                                        ->placeholder('e.g. Miss Karishma, Speech Pathologist')
                                        ->maxLength(255)
                                        ->visible(fn (Get $get): bool => ! in_array(self::resolveSection($get('section')), [
                                            TrainingSection::LongProgramme,
                                            TrainingSection::IsoiInternship,
                                        ], true)),

                                    TextInput::make('partner_or_institute')
                                        ->label(fn (Get $get): string => self::resolveSection($get('section')) === TrainingSection::LongProgramme ? 'Institute' : 'Partner / Organization / Platform')
                                        ->placeholder(fn (Get $get): string => self::resolveSection($get('section')) === TrainingSection::LongProgramme ? 'e.g. Amin Maktab, Lahore / ISOI / PDCN' : 'e.g. AKU-EB, Pakistan Sign Language (PSL), Zoom')
                                        ->maxLength(255)
                                        ->required(fn (Get $get): bool => self::resolveSection($get('section')) === TrainingSection::LongProgramme),

                                    TextInput::make('period')
                                        ->label(fn (Get $get): string => match (self::resolveSection($get('section'))) {
                                            TrainingSection::LongProgramme => 'Year / Period',
                                            TrainingSection::IsoiInternship => 'Grade & Period Subtitle',
                                            default => 'Date / Duration (Optional)',
                                        })
                                        ->placeholder(fn (Get $get): string => match (self::resolveSection($get('section'))) {
                                            TrainingSection::LongProgramme => 'e.g. 2007-08, Aug 2009 to May 2010',
                                            TrainingSection::IsoiInternship => 'e.g. Grades 5A and 5B, 2007-08',
                                            default => 'e.g. Two-day visit, March 2026',
                                        })
                                        ->required(fn (Get $get): bool => self::resolveSection($get('section')) === TrainingSection::LongProgramme)
                                        ->maxLength(255),

                                    TextInput::make('audience')
                                        ->label('Target Audience / Participants')
                                        ->placeholder('e.g. For Primary and Middle Section teachers')
                                        ->maxLength(255)
                                        ->visible(fn (Get $get): bool => ! in_array(self::resolveSection($get('section')), [
                                            TrainingSection::LongProgramme,
                                            TrainingSection::IsoiInternship,
                                        ], true)),

                                    TextInput::make('remarks')
                                        ->label('Remarks / Additional Notes')
                                        ->placeholder('e.g. Also 3 months at MFM, One-year training')
                                        ->maxLength(255)
                                        ->visible(fn (Get $get): bool => self::resolveSection($get('section')) === TrainingSection::LongProgramme),

                                    TextInput::make('external_url')
                                        ->label('Session / Recording / Resource Link (Optional)')
                                        ->url()
                                        ->placeholder('https://...')
                                        ->maxLength(500)
                                        ->visible(fn (Get $get): bool => in_array(self::resolveSection($get('section')), [
                                            TrainingSection::OnlineSession,
                                            TrainingSection::RecentPartner,
                                            TrainingSection::RecentMff,
                                        ], true)),
                                ]),
                        ]),

                    Section::make('Content, Takeaways & Narrative')
                        ->description('Add bullet highlights (key learnings/takeaways) and/or a rich narrative description.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Repeater::make('highlights')
                                ->label(fn (Get $get): string => self::resolveSection($get('section')) === TrainingSection::IsoiInternship ? 'Teacher Experience Takeaways (Bullet Points)' : 'Key Highlights / Learning Outcomes (Optional)')
                                ->simple(
                                    Textarea::make('point')
                                        ->rows(2)
                                        ->required()
                                        ->placeholder('Enter a concise takeaway or highlight...')
                                )
                                ->defaultItems(0)
                                ->addActionLabel('Add Bullet Point')
                                ->reorderableWithButtons()
                                ->columnSpanFull()
                                ->visible(fn (Get $get): bool => self::resolveSection($get('section')) !== TrainingSection::LongProgramme),

                            RichEditor::make('description')
                                ->label('Description / Session Overview')
                                ->placeholder('Describe the training objectives, activities, and outcomes...')
                                ->toolbarButtons([
                                    ['undo', 'redo'],
                                    ['paragraph', 'h2', 'h3', 'h4'],
                                    ['bold', 'italic', 'underline', 'strike'],
                                    ['bulletList', 'orderedList', 'blockquote'],
                                    ['link', 'clearFormatting'],
                                ])
                                ->columnSpanFull()
                                ->visible(fn (Get $get): bool => self::resolveSection($get('section')) !== TrainingSection::LongProgramme),
                        ])
                        ->visible(fn (Get $get): bool => self::resolveSection($get('section')) !== TrainingSection::LongProgramme),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Featured Photo (Optional)')
                        ->description('Optional session photograph displayed on training cards.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('image')
                                ->label('Training / Workshop Photo')
                                ->image()
                                ->imageEditor()
                                ->imageEditorAspectRatios([
                                    '16:9',
                                    '4:3',
                                    null,
                                ])
                                ->disk('public')
                                ->directory('trainings')
                                ->visibility('public')
                                ->maxSize(10240)
                                ->helperText('Optional photo (JPG, PNG, WebP up to 10MB).'),
                        ])
                        ->visible(fn (Get $get): bool => self::resolveSection($get('section')) !== TrainingSection::LongProgramme),

                    Section::make('Publishing & Ordering')
                        ->description('Control public visibility, featured highlight, and sort order.')
                        ->icon(Heroicon::OutlinedCog6Tooth)
                        ->schema([
                            Toggle::make('is_active')
                                ->label('Published & Active')
                                ->default(true)
                                ->helperText('Visible on the public Trainings & Professional Development page.'),

                            Toggle::make('is_featured')
                                ->label('Featured Highlight')
                                ->default(false)
                                ->helperText('Display with a highlighted MFF accent badge.'),

                            TextInput::make('sort_order')
                                ->label('Display Order')
                                ->numeric()
                                ->default(0)
                                ->minValue(0)
                                ->helperText('Lower numbers appear first within each section.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }

    protected static function resolveSection(mixed $value): ?TrainingSection
    {
        if ($value instanceof TrainingSection) {
            return $value;
        }

        if (is_string($value)) {
            return TrainingSection::tryFrom($value);
        }

        return null;
    }
}
