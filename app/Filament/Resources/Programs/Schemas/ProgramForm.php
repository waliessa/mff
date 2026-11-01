<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Program Overview')
                        ->description('Primary title, URL slug, and summary description.')
                        ->icon(Heroicon::OutlinedAcademicCap)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('title')
                                        ->label('Program Title')
                                        ->placeholder('e.g. Montessori & Early Childhood Education')
                                        ->required()
                                        ->maxLength(255)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (string $operation, ?string $state, callable $set): void {
                                            if ($operation === 'create' && filled($state)) {
                                                $set('slug', Str::slug($state));
                                            }
                                        }),

                                    TextInput::make('slug')
                                        ->label('URL Slug')
                                        ->placeholder('e.g. montessori-early-childhood')
                                        ->required()
                                        ->maxLength(255)
                                        ->unique(ignoreRecord: true)
                                        ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">URL identifier for the program.</span>')),
                                ]),

                            Textarea::make('summary')
                                ->label('Tagline / Summary')
                                ->placeholder('Building strong foundations through the Montessori Method nurturing curiosity, independence, and lifelong learning from the earliest years.')
                                ->rows(3)
                                ->maxLength(600),

                            Grid::make(3)
                                ->schema([
                                    Select::make('icon')
                                        ->label('Card Icon')
                                        ->options([
                                            'montessori' => '👶 Montessori & Early Childhood',
                                            'pbl' => '📖 Middle School (PBL)',
                                            'inclusive' => '♿ Rehabilitation & Inclusive',
                                            'sports' => '🏃 Physical Health & Sports',
                                            'hrd' => '👥 Teacher & HR Development',
                                            'heroicon-o-academic-cap' => '🎓 Academic Cap',
                                            'heroicon-o-heart' => '❤️ Heart & Care',
                                        ])
                                        ->default('montessori')
                                        ->searchable(),

                                    TextInput::make('badge')
                                        ->label('Tagline Badge')
                                        ->placeholder('e.g. Early Childhood')
                                        ->maxLength(60),

                                    Select::make('color')
                                        ->label('Accent Color')
                                        ->options([
                                            'orange' => 'MFF Orange (#EF7F2E)',
                                            'green' => 'MFF Green (#2AAC59)',
                                        ])
                                        ->default('orange')
                                        ->required(),
                                ]),

                            FileUpload::make('image')
                                ->label('Card Thumbnail / Cover Photo')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('programs/covers')
                                ->visibility('public')
                                ->maxSize(20480)
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Card photo shown on the homepage and program listings.</span>')),
                        ]),

                    Section::make('Breadcrumb Banner')
                        ->description('Hero banner at the top of the program page with breadcrumb navigation.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            Toggle::make('show_breadcrumb_banner')
                                ->label('Enable Breadcrumb Banner')
                                ->default(true)
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">When enabled, renders a rich hero banner with breadcrumbs, title, and background photo. When disabled, displays a minimal breadcrumb bar.</span>')),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('breadcrumb_banner_title')
                                        ->label('Banner Headline (Optional)')
                                        ->placeholder('Leave blank to use Program Title')
                                        ->maxLength(255),

                                    TextInput::make('breadcrumb_banner_subtitle')
                                        ->label('Banner Subtitle / Tagline (Optional)')
                                        ->placeholder('Leave blank to use Program Summary')
                                        ->maxLength(255),
                                ]),

                            FileUpload::make('breadcrumb_banner_image')
                                ->label('Breadcrumb Banner Background Photo')
                                ->image()
                                ->imageEditor()
                                ->imageEditorAspectRatios([
                                    '21:9',
                                    '16:9',
                                    null,
                                ])
                                ->disk('public')
                                ->directory('programs/breadcrumb-banners')
                                ->visibility('public')
                                ->maxSize(20480)
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Wide panoramic photo (21:9 or 16:9 recommended). Falls back to category/cover photo if left empty.</span>')),

                            Select::make('breadcrumb_banner_overlay')
                                ->label('Banner Overlay & Readability')
                                ->options([
                                    'dark' => 'Dark High-Contrast Overlay (Best readability for bright photos)',
                                    'brand' => 'MFF Brand Dual-Tone Overlay (Deep Emerald & Navy gradient with warm accent)',
                                    'subtle' => 'Subtle Tint (Allows photographic background to shine through)',
                                    'minimal' => 'Flat Dark Charcoal (Clean minimalist background)',
                                ])
                                ->default('dark')
                                ->required()
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Controls photo contrast for maximum text clarity.</span>')),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Category & Status')
                        ->description('Link to category and manage visibility.')
                        ->icon(Heroicon::OutlinedAdjustmentsVertical)
                        ->schema([
                            Select::make('program_category_id')
                                ->relationship('category', 'name')
                                ->label('Program Category')
                                ->preload()
                                ->searchable()
                                ->required(),

                            Toggle::make('is_active')
                                ->label('Active & Published')
                                ->default(true),

                            Toggle::make('is_featured')
                                ->label('Featured on Homepage')
                                ->default(true),

                            TextInput::make('sort_order')
                                ->label('Display Order')
                                ->numeric()
                                ->default(0)
                                ->required()
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Ascending order (0, 1, 2...).</span>')),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
