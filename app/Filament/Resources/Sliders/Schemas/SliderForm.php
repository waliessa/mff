<?php

namespace App\Filament\Resources\Sliders\Schemas;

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

class SliderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Slide Content')
                        ->description('Configure the main text, headline, and badge.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('badge')
                                        ->label('Badge / Tagline')
                                        ->placeholder('e.g. Empowering Every Child')
                                        ->maxLength(100)
                                        ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Pill badge displayed above headline.</span>')),
                                    Select::make('badge_icon')
                                        ->label('Badge Icon')
                                        ->searchable()
                                        ->options([
                                            'heroicon-o-heart' => '❤️ Heart (Empowerment / Care)',
                                            'heroicon-o-bolt' => '⚡ Bolt (Therapy / Action)',
                                            'heroicon-o-user-group' => '👥 User Group (Community / Outreach)',
                                            'heroicon-o-academic-cap' => '🎓 Academic Cap (Education & Schooling)',
                                            'heroicon-o-sparkles' => '✨ Sparkles (Inspiration & Hope)',
                                            'heroicon-o-star' => '⭐ Star (Excellence & Achievements)',
                                            'heroicon-o-hand-raised' => '✋ Hand Raised (Support & Volunteering)',
                                            'heroicon-o-globe-alt' => '🌐 Globe (Global / Regional Reach)',
                                            'heroicon-o-sun' => '☀️ Sun (Bright Future / Early Childhood)',
                                            'heroicon-o-light-bulb' => '💡 Light Bulb (Innovation & Ideas)',
                                            'heroicon-o-book-open' => '📖 Book Open (Learning & Literacy)',
                                            'heroicon-o-shield-check' => '🛡️ Shield Check (Safety & Protection)',
                                            'heroicon-o-gift' => '🎁 Gift (Donations & Charity)',
                                            'heroicon-o-building-library' => '🏛️ Building Library (Institutions / Trust)',
                                            'heroicon-o-face-smile' => '😊 Smile (Children & Well-being)',
                                            'heroicon-o-beaker' => '🧪 Beaker (Healthcare & Therapy)',
                                            'heroicon-o-check-circle' => '✅ Check Circle (Verified / Accredited)',
                                        ])
                                        ->default('heroicon-o-heart'),
                                ]),
                            TextInput::make('title')
                                ->label('Main Headline')
                                ->placeholder('e.g. Inclusive Education for Every Child in Gilgit-Baltistan')
                                ->required()
                                ->maxLength(255),
                            Textarea::make('description')
                                ->label('Description Text')
                                ->placeholder('Write a brief explanation or call to action...')
                                ->rows(4)
                                ->maxLength(1000),
                        ]),

                    Section::make('Call to Action Buttons')
                        ->description('Configure primary and secondary action buttons.')
                        ->icon(Heroicon::OutlinedCursorArrowRays)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('primary_button_label')
                                        ->label('Primary Button Label')
                                        ->placeholder('e.g. Donate Now')
                                        ->default('Donate Now')
                                        ->maxLength(60),
                                    TextInput::make('primary_button_url')
                                        ->label('Primary Button Link / Anchor')
                                        ->placeholder('e.g. #donate')
                                        ->default('#donate')
                                        ->maxLength(255)
                                        ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Anchor (e.g. #donate) or URL.</span>')),
                                    TextInput::make('secondary_button_label')
                                        ->label('Secondary Button Label')
                                        ->placeholder('e.g. Learn more about our program')
                                        ->default('Learn more about our program')
                                        ->maxLength(60),
                                    TextInput::make('secondary_button_url')
                                        ->label('Secondary Button Link / Anchor')
                                        ->placeholder('e.g. #programs')
                                        ->default('#programs')
                                        ->maxLength(255)
                                        ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Anchor (e.g. #programs) or URL.</span>')),
                                ]),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Slide Background Image')
                        ->description('Upload or change the background image.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('image')
                                ->label('Background Image')
                                ->image()
                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                ->automaticallyUpscaleImagesWhenResizing(false)
                                ->imageEditor()
                                ->imageEditorAspectRatioOptions([
                                    '12:5',
                                    '16:9',
                                    '21:9',
                                    null,
                                ])
                                ->imageEditorViewportWidth('1920')
                                ->imageEditorViewportHeight('800')
                                ->imageEditorMode(2)
                                ->imagePreviewHeight('220')
                                ->openable()
                                ->downloadable()
                                ->disk('public')
                                ->directory('sliders')
                                ->visibility('public')
                                ->maxSize(30720)
                                ->rules(['dimensions:min_width=1200,min_height=450'])
                                ->validationMessages([
                                    'dimensions' => 'Slider image resolution is too low and will appear blurry. Please upload an image at least 1200×450 px (recommended: 1920×800 px).',
                                ])
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-500 dark:text-gray-400 font-normal"><strong>Recommended:</strong> 1920 × 800 px (12:5 widescreen) or 2400 × 1000 px for Retina screens. <strong>Minimum:</strong> 1200 × 450 px. JPG/WebP (85–90% quality) uploaded at original sharpness.</span>')),
                            Select::make('overlay_style')
                                ->label('Image Overlay & Readability')
                                ->options([
                                    'subtle' => 'Subtle (Clearest image, soft edge gradient)',
                                    'medium' => 'Balanced (Standard readability & contrast)',
                                    'dark' => 'High Contrast (Darker gradient for bright photos)',
                                    'none' => 'No Overlay (Raw image clarity)',
                                ])
                                ->default('medium')
                                ->required()
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Controls image contrast for text legibility.</span>')),
                        ]),

                    Section::make('Publishing & Order')
                        ->description('Manage slide display status and sorting position.')
                        ->icon(Heroicon::OutlinedAdjustmentsVertical)
                        ->schema([
                            Toggle::make('is_active')
                                ->label('Active on Homepage')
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
