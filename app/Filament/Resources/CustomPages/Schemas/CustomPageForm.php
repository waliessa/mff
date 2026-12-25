<?php

namespace App\Filament\Resources\CustomPages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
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

class CustomPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Page Information & Template')
                        ->description('Core title, URL slug, and layout template selection.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            TextInput::make('title')
                                ->label('Page Title')
                                ->placeholder('e.g. Admissions & Inclusive Enrollment Guidelines')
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
                                        ->placeholder('e.g. admissions-guidelines')
                                        ->required()
                                        ->maxLength(255)
                                        ->unique(ignoreRecord: true),

                                    Select::make('template')
                                        ->label('Page Template')
                                        ->options([
                                            'full-page' => 'Full Page Template (Centered / Wide)',
                                            'left-sidebar' => 'Left Sidebar Template (Sidebar on Left)',
                                            'right-sidebar' => 'Right Sidebar Template (Sidebar on Right)',
                                        ])
                                        ->default('full-page')
                                        ->required()
                                        ->live()
                                        ->native(false),
                                ]),

                            TextInput::make('subtitle')
                                ->label('Page Subtitle / Tagline')
                                ->placeholder('Brief descriptive summary shown in hero banner')
                                ->maxLength(500),
                        ]),

                    Section::make('Main Content')
                        ->description('Primary rich text narrative, headings, images, tables, and lists.')
                        ->icon(Heroicon::OutlinedPencilSquare)
                        ->schema([
                            RichEditor::make('content')
                                ->label('Page Body')
                                ->placeholder('Write your comprehensive page content here...')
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
                                ->fileAttachmentsDirectory('pages/content')
                                ->fileAttachmentsVisibility('public')
                                ->customTextColors()
                                ->resizableImages()
                                ->stickyToolbar()
                                ->columnSpanFull()
                                ->helperText('Full rich editor enabled: headings (H1-H6), styling, colors, alignment, lists, quotes, tables, collapsible details, and media.'),
                        ]),

                    Section::make('Sidebar Content & Configuration')
                        ->description('Custom widgets and notes for left or right sidebar templates.')
                        ->icon(Heroicon::OutlinedBars3BottomLeft)
                        ->visible(fn (Get $get): bool => in_array($get('template'), ['left-sidebar', 'right-sidebar'], true))
                        ->schema([
                            RichEditor::make('sidebar_content')
                                ->label('Custom Sidebar Content')
                                ->placeholder('Add custom contact info, office hours, or highlighted notes...')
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
                                ->fileAttachmentsDirectory('pages/sidebar')
                                ->fileAttachmentsVisibility('public')
                                ->customTextColors()
                                ->resizableImages()
                                ->stickyToolbar()
                                ->columnSpanFull()
                                ->helperText('Full rich editor enabled for sidebar notes, formatted lists, links, tables, and media.'),

                            Select::make('sidebar_widgets')
                                ->label('Built-in Sidebar Widgets')
                                ->multiple()
                                ->options([
                                    'file_download' => 'File Download / Document Box',
                                    'contact_card' => 'Contact & Inquiries Card',
                                    'recent_updates' => 'Recent News & Events List',
                                    'quick_links' => 'Quick Help Links',
                                ])
                                ->default(['file_download', 'contact_card', 'recent_updates']),
                        ]),

                    Section::make('Append Components After Page')
                        ->description('Select existing homepage and site components to dynamically append beneath the page content.')
                        ->icon(Heroicon::OutlinedSquaresPlus)
                        ->schema([
                            Select::make('appended_components')
                                ->label('Select Components to Add')
                                ->multiple()
                                ->options([
                                    'impact_metrics' => 'Impact Metrics / Key Statistics Counters',
                                    'impact_stories' => 'Stories of Impact (Student & Caregiver Carousel)',
                                    'latest_updates' => 'Latest News & Events (3-Column Card Grid)',
                                    'programs_grid' => 'Educational & Inclusive Programs Grid',
                                    'partners_slider' => 'Institutional Partners & Supporters Slider',
                                    'newsletter' => 'Stay Updated (Newsletter Subscription Box)',
                                    'contact_form' => 'Contact Us Inquiry Form',
                                ])
                                ->helperText('Choose components from our library to display in order at the bottom of the page.')
                                ->native(false),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Media & Attachments')
                        ->description('Upload cover images, breadcrumbs, and downloadable files.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('image')
                                ->label('Featured Cover Image')
                                ->disk('public')
                                ->image()
                                ->directory('pages/covers')
                                ->imageEditor()
                                ->maxSize(5120)
                                ->helperText('Optional image shown above the article body.'),

                            FileUpload::make('breadcrumb_image')
                                ->label('Breadcrumb Banner Background')
                                ->disk('public')
                                ->image()
                                ->directory('pages/breadcrumbs')
                                ->imageEditor()
                                ->maxSize(5120)
                                ->helperText('Custom hero banner background image for this page.'),

                            FileUpload::make('file_attachment')
                                ->label('Downloadable File Attachment')
                                ->disk('public')
                                ->directory('pages/attachments')
                                ->acceptedFileTypes([
                                    'application/pdf',
                                    'application/msword',
                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                    'application/vnd.ms-excel',
                                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                    'application/zip',
                                ])
                                ->maxSize(20480)
                                ->helperText('Optional. Upload a PDF, Word document, or ZIP. If left empty, no download section will appear on the frontend.'),

                            TextInput::make('file_attachment_label')
                                ->label('Download Button Label')
                                ->placeholder('e.g. Download Prospectus (PDF)')
                                ->maxLength(255)
                                ->helperText('Optional custom text for the download button. Defaults to "Download Document".'),
                        ]),

                    Section::make('Publishing & SEO')
                        ->description('Control visibility and search engine metadata.')
                        ->icon(Heroicon::OutlinedGlobeAlt)
                        ->schema([
                            Toggle::make('is_published')
                                ->label('Publish Page')
                                ->default(true)
                                ->helperText('Only published pages can be viewed publicly.'),

                            DateTimePicker::make('published_at')
                                ->label('Publish Date & Time')
                                ->default(now()),

                            TextInput::make('sort_order')
                                ->label('Display Sort Order')
                                ->numeric()
                                ->default(0),

                            TextInput::make('meta_title')
                                ->label('SEO Meta Title')
                                ->placeholder('Leave blank to use page title')
                                ->maxLength(255),

                            Textarea::make('meta_description')
                                ->label('SEO Meta Description')
                                ->rows(3)
                                ->placeholder('Short description for search engines')
                                ->maxLength(300),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
