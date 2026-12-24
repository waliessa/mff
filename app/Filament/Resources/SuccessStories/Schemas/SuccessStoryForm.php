<?php

namespace App\Filament\Resources\SuccessStories\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class SuccessStoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Story Details & Narrative')
                        ->description('Configure the student/achiever details and story narrative.')
                        ->icon(Heroicon::OutlinedSparkles)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Student / Person Name')
                                        ->placeholder('e.g. Shehzada shadab Ali')
                                        ->required()
                                        ->maxLength(150)
                                        ->helperText('Displayed centered below the portrait photo.'),

                                    TextInput::make('title')
                                        ->label('Section / Story Headline')
                                        ->placeholder('e.g. Success Stories')
                                        ->default('Success Stories')
                                        ->required()
                                        ->maxLength(200),
                                ]),

                            RichEditor::make('description')
                                ->label('Story Description')
                                ->placeholder('e.g. Shehzada Shadab Ali, a beacon of academic excellence and leadership, passed SSC-II with an outstanding 94%, marking the beginning of a promising future filled with opportunities and achievements.')
                                ->required()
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
                                ->fileAttachmentsDirectory('success-stories/content')
                                ->fileAttachmentsVisibility('public')
                                ->customTextColors()
                                ->resizableImages()
                                ->stickyToolbar()
                                ->columnSpanFull()
                                ->helperText('Full rich editor enabled: headings (H1-H6), styling, colors, alignment, lists, quotes, tables, collapsible details, and media.'),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('achievement')
                                        ->label('Key Milestone / Achievement (Optional)')
                                        ->placeholder('e.g. Passed SSC-II with 94%')
                                        ->maxLength(150),

                                    ColorPicker::make('accent_color')
                                        ->label('Offset Backdrop Color')
                                        ->default('#F59E0B')
                                        ->helperText('Color of the offset decorative card behind the photo.'),
                                ]),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Portrait Photo')
                        ->description('The student/achiever photo.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('image')
                                ->label('Portrait Photograph')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('success-stories')
                                ->visibility('public')
                                ->maxSize(3072)
                                ->helperText('Clear portrait photo with good lighting (PNG, JPG, WebP up to 3MB).'),
                        ]),

                    Section::make('Display Options')
                        ->description('Manage display visibility.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers appear first.'),

                            Toggle::make('is_featured')
                                ->label('Featured Story')
                                ->default(true)
                                ->helperText('Showcase in top highlights.'),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true)
                                ->helperText('Toggle public visibility.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
