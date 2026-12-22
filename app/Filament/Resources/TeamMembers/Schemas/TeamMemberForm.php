<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Basic Profile Information')
                        ->description('Core member identification, designation, and team category.')
                        ->icon(Heroicon::OutlinedUser)
                        ->schema([
                            TextInput::make('name')
                                ->label('Full Name & Honorific')
                                ->placeholder('e.g. Dr. Zeba Asisali Rasmussen')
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
                                        ->label('Profile URL Slug')
                                        ->placeholder('e.g. dr-zeba-asisali-rasmussen')
                                        ->required()
                                        ->maxLength(255)
                                        ->unique(ignoreRecord: true),

                                    TextInput::make('designation')
                                        ->label('Primary Designation / Title')
                                        ->placeholder('e.g. Chairperson, Director, Patron')
                                        ->required()
                                        ->maxLength(255),
                                ]),

                            Select::make('teamCategories')
                                ->label('Category')
                                ->relationship(
                                    name: 'teamCategories',
                                    titleAttribute: 'name',
                                    modifyQueryUsing: fn (Builder $query): Builder => $query->ordered(),
                                )
                                ->multiple()
                                ->preload()
                                ->searchable()
                                ->required()
                                ->native(false)
                                ->helperText('Select one or more team categories where this member should appear.')
                                ->createOptionForm([
                                    TextInput::make('name')
                                        ->label('Category Name')
                                        ->required()
                                        ->maxLength(120),

                                    Textarea::make('description')
                                        ->label('Description / Subtitle')
                                        ->rows(2)
                                        ->maxLength(500),
                                ]),
                        ]),

                    Section::make('Profile Biography & Summary')
                        ->description('Text shown on team card and the member\'s profile page.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Textarea::make('summary')
                                ->label('Card Short Summary')
                                ->placeholder('1–2 concise sentences displayed on the team grid card...')
                                ->rows(3)
                                ->maxLength(500)
                                ->helperText('Shown directly on the team member card and profile page summary.'),

                            RichEditor::make('bio')
                                ->label('Full Profile Biography (Profile Page)')
                                ->placeholder('Comprehensive background, career narrative, contributions to MFF, and educational philosophy...')
                                ->toolbarButtons([
                                    'bold',
                                    'italic',
                                    'underline',
                                    'h2',
                                    'h3',
                                    'bulletList',
                                    'orderedList',
                                    'blockquote',
                                    'link',
                                    'undo',
                                    'redo',
                                ]),
                        ]),

                    Section::make('Credentials, Qualifications & Expertise')
                        ->description('Academic degrees, certifications, and clinical/pedagogical areas.')
                        ->icon(Heroicon::OutlinedAcademicCap)
                        ->schema([
                            TextInput::make('qualifications')
                                ->label('Academic Degrees & Credentials')
                                ->placeholder('e.g. MD, Pediatrics, Harvard Medical School Fellow')
                                ->maxLength(255),

                            TagsInput::make('expertise_areas')
                                ->label('Areas of Expertise & Focus')
                                ->placeholder('Type an area and press Enter (e.g. Early Childhood Pedagogy, Speech Therapy)')
                                ->suggestions([
                                    'Early Childhood Pedagogy',
                                    'Inclusive Classrooms',
                                    'Pediatrics & Child Health',
                                    'Speech & Occupational Therapy',
                                    'Community Mobilization',
                                    'Non-profit Governance',
                                    'Financial Stewardship',
                                    'Mental Health & Psychology',
                                ]),

                            TagsInput::make('achievements')
                                ->label('Key Milestones & Achievements')
                                ->placeholder('Type a highlight and press Enter')
                                ->helperText('Notable highlights shown on the profile page.'),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Profile Photo')
                        ->description('Portrait image shown on cards and the member\'s profile page.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('photo')
                                ->label('Member Photo')
                                ->disk('public')
                                ->image()
                                ->directory('team/photos')
                                ->imageEditor()
                                ->imageEditorAspectRatios([
                                    null,
                                    '1:1',
                                    '4:3',
                                    '4:5',
                                ])
                                ->maxSize(5120)
                                ->helperText('Recommended size: 600 × 600 px (square) or 600 × 450 px (4:3). Keep head and shoulders centered near the top. Max file size: 5MB.'),
                        ]),

                    Section::make('Contact & Social Profiles')
                        ->description('Official contact points and networking handles.')
                        ->icon(Heroicon::OutlinedLink)
                        ->schema([
                            TextInput::make('email')
                                ->label('Email Address')
                                ->email()
                                ->placeholder('e.g. member@mehnazfatima.org')
                                ->maxLength(255),

                            TextInput::make('phone')
                                ->label('Office / Phone Number')
                                ->tel()
                                ->telRegex('/^[+]?[0-9\s().\/-]+(?:\s*(?:ext|x|ext\.)\s*[0-9]+)?$/i')
                                ->placeholder('e.g. +92 (5811) 455-200')
                                ->maxLength(50),

                            TextInput::make('linkedin_url')
                                ->label('LinkedIn Profile URL')
                                ->url()
                                ->placeholder('https://linkedin.com/in/...'),

                            TextInput::make('twitter_url')
                                ->label('Twitter / X Profile URL')
                                ->url()
                                ->placeholder('https://twitter.com/...'),

                            TextInput::make('website_url')
                                ->label('Personal / Portfolio Website')
                                ->url()
                                ->placeholder('https://...'),
                        ]),

                    Section::make('Visibility & Order')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Display Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers display first within their category.'),

                            Toggle::make('is_active')
                                ->label('Published / Active')
                                ->default(true)
                                ->helperText('Toggle visibility on the public website.'),

                            Toggle::make('is_featured')
                                ->label('Featured Leader')
                                ->default(false)
                                ->helperText('Highlighted with special badge.'),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
