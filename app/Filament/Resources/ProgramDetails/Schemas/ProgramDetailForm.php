<?php

namespace App\Filament\Resources\ProgramDetails\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;

class ProgramDetailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Program Content Block')
                        ->description('Select the target program and provide the headline & curriculum content.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Select::make('program_id')
                                ->relationship('program', 'title')
                                ->label('Select Program')
                                ->placeholder('Choose which program this content belongs to...')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Programs can have multiple modular detail blocks.</span>')),

                            TextInput::make('title')
                                ->label('Section Title')
                                ->placeholder('e.g. What is early childhood education or Physical Education Program')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('subtitle')
                                ->label('Subtitle / Tagline (Optional)')
                                ->placeholder('e.g. We offer different activities and sports:')
                                ->maxLength(255),

                            RichEditor::make('content')
                                ->label('Detailed Content')
                                ->toolbarButtons([
                                    ['undo', 'redo'],
                                    ['paragraph', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
                                    ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript'],
                                    ['textColor', 'highlight', 'small', 'lead', 'code', 'clearFormatting'],
                                    ['alignStart', 'alignCenter', 'alignEnd', 'alignJustify'],
                                    ['bulletList', 'orderedList'],
                                    ['blockquote', 'codeBlock', 'horizontalRule', 'details'],
                                    ['link', 'attachFiles', 'table', 'grid'],
                                ])
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('programs/details/content')
                                ->fileAttachmentsVisibility('public')
                                ->customTextColors()
                                ->resizableImages()
                                ->stickyToolbar()
                                ->placeholder('Write detailed curriculum descriptions, bullet points, tables, headings, and key program highlights...')
                                ->required()
                                ->columnSpanFull()
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Full rich editor enabled: headings (H1-H6), styling, colors, alignment, lists, quotes, tables, collapsible details, and media.</span>')),
                        ]),

                    Section::make('Collapsible Description Tabs')
                        ->description('Add repeatable description items rendered as collapsible tabs inside this program detail section.')
                        ->icon(Heroicon::OutlinedQueueList)
                        ->schema([
                            Repeater::make('description_items')
                                ->label('Description Tabs')
                                ->schema([
                                    TextInput::make('title')
                                        ->label('Tab Title')
                                        ->placeholder('e.g. Overview, Objectives, Eligibility')
                                        ->required()
                                        ->maxLength(255)
                                        ->columnSpanFull(),

                                    RichEditor::make('content')
                                        ->label('Description Content')
                                        ->toolbarButtons([
                                            ['undo', 'redo'],
                                            ['paragraph', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
                                            ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript'],
                                            ['textColor', 'highlight', 'small', 'lead', 'code', 'clearFormatting'],
                                            ['alignStart', 'alignCenter', 'alignEnd', 'alignJustify'],
                                            ['bulletList', 'orderedList'],
                                            ['blockquote', 'codeBlock', 'horizontalRule', 'details'],
                                            ['link', 'attachFiles', 'table', 'grid'],
                                        ])
                                        ->fileAttachmentsDisk('public')
                                        ->fileAttachmentsDirectory('programs/details/descriptions')
                                        ->fileAttachmentsVisibility('public')
                                        ->customTextColors()
                                        ->resizableImages()
                                        ->stickyToolbar()
                                        ->placeholder('Write detailed description content for this collapsible tab...')
                                        ->required()
                                        ->columnSpanFull(),
                                ])
                                ->defaultItems(0)
                                ->collapsible()
                                ->collapsed()
                                ->reorderable()
                                ->itemLabel(fn (array $state): ?string => filled($state['title'] ?? null) ? $state['title'] : 'New Description Tab')
                                ->addActionLabel('Add Description Tab')
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Each item renders as a collapsible accordion tab on the frontend. All tabs start collapsed and only one tab stays open at a time.</span>')),
                        ]),

                    Section::make('Media & Multi-Image Layouts')
                        ->description('Upload single or multiple images and select how they are displayed.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            Select::make('layout_style')
                                ->label('Image Presentation Style')
                                ->options([
                                    'image_right' => 'Content Left + Single Image Right (Offset Yellow Card)',
                                    'image_left' => 'Single Image Left (Offset Yellow Card) + Content Right',
                                    'multi_image_grid' => 'Content Left + 2x2 Multi-Image Grid (Offset Yellow Card)',
                                    'multi_image_grid_left' => '2x2 Multi-Image Grid Left (Offset Yellow Card) + Content Right',
                                    'single_image' => 'Full-Width Showcase Image (Offset Yellow Card)',
                                    'content_only' => 'Content Only (No Media / Clean Typography)',
                                ])
                                ->default('image_right')
                                ->required(),

                            Grid::make(2)
                                ->schema([
                                    FileUpload::make('image')
                                        ->label('Single Featured Image')
                                        ->image()
                                        ->imageEditor()
                                        ->disk('public')
                                        ->directory('programs/details/single')
                                        ->visibility('public')
                                        ->maxSize(20480)
                                        ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Used for single image left/right layouts. Image size should not more then 1200px wide.</span>')),

                                    FileUpload::make('images')
                                        ->label('Multiple Images (2x2 Grid / Gallery)')
                                        ->image()
                                        ->multiple()
                                        ->imageEditor()
                                        ->reorderable()
                                        ->disk('public')
                                        ->directory('programs/details/gallery')
                                        ->visibility('public')
                                        ->maxSize(20480)
                                        ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Upload 2 to 4 photos for the left or right 2x2 multi-image grid styles.</span>')),
                                ]),
                        ]),

                    Section::make('Small Feature Badges with Icons')
                        ->description('Add colorful pill badges displayed beneath the image (e.g. Cognitive, Emotional, Social, Motor).')
                        ->icon(Heroicon::OutlinedTag)
                        ->schema([
                            Repeater::make('badges')
                                ->label('Badges List')
                                ->schema([
                                    Grid::make(3)
                                        ->schema([
                                            TextInput::make('label')
                                                ->label('Badge Label')
                                                ->placeholder('e.g. Cognitive')
                                                ->required(),

                                            Select::make('icon')
                                                ->label('Icon')
                                                ->options([
                                                    'brain' => '🧠 Cognitive / Brain',
                                                    'smile' => '😊 Emotional / Well-being',
                                                    'users' => '👥 Social / Interaction',
                                                    'runner' => '🏃 Motor / Physical Agility',
                                                    'heart' => '❤️ Empathy & Care',
                                                    'sparkles' => '✨ Creativity',
                                                    'book' => '📖 Literacy & Learning',
                                                ])
                                                ->default('brain')
                                                ->required(),

                                            Select::make('color')
                                                ->label('Badge Color')
                                                ->options([
                                                    '#5F7425' => 'Olive Green (#5F7425)',
                                                    '#CB76ED' => 'Lavender Purple (#CB76ED)',
                                                    '#DC5454' => 'Coral Red (#DC5454)',
                                                    '#0B858B' => 'Deep Teal (#0B858B)',
                                                    '#EF7F2E' => 'MFF Orange (#EF7F2E)',
                                                    '#2AAC59' => 'MFF Green (#2AAC59)',
                                                    '#3B82F6' => 'Sky Blue (#3B82F6)',
                                                ])
                                                ->default('#5F7425')
                                                ->required(),
                                        ]),
                                ])
                                ->defaultItems(0)
                                ->collapsible()
                                ->addActionLabel('Add New Badge'),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Ordering & Publishing')
                        ->description('Manage display position and activation.')
                        ->icon(Heroicon::OutlinedAdjustmentsVertical)
                        ->schema([
                            TextInput::make('display_order')
                                ->label('Display Order')
                                ->numeric()
                                ->default(1)
                                ->required()
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Order within the selected program (1, 2, 3...).</span>')),

                            Toggle::make('is_active')
                                ->label('Active & Visible')
                                ->default(true),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
