<?php

namespace App\Filament\Resources\AchievementAwards\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class AchievementAwardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Achievement & Award Information')
                        ->description('Core details regarding the award, honor, or milestone.')
                        ->icon(Heroicon::OutlinedTrophy)
                        ->schema([
                            TextInput::make('title')
                                ->label('Title / Honor Name')
                                ->placeholder('e.g. YES Youth Exchange & Study Program in USA')
                                ->required()
                                ->maxLength(200)
                                ->helperText('Main title displayed for this achievement or award.'),

                            RichEditor::make('description')
                                ->label('Description')
                                ->placeholder('Describe the accomplishment, context, and significance of this milestone...')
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
                                ->fileAttachmentsDirectory('achievements/content')
                                ->fileAttachmentsVisibility('public')
                                ->customTextColors()
                                ->resizableImages()
                                ->stickyToolbar()
                                ->columnSpanFull()
                                ->helperText('Full rich editor enabled: headings (H1-H6), styling, colors, alignment, lists, quotes, tables, collapsible details, and media.'),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('category')
                                        ->label('Category / Tag (Optional)')
                                        ->placeholder('e.g. Exchange Program, Academic, Sports, Ceremony')
                                        ->maxLength(100),

                                    DatePicker::make('date')
                                        ->label('Date of Achievement (Optional)')
                                        ->nullable()
                                        ->helperText('Optional. Leave empty if unspecific or ongoing.'),
                                ]),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Photograph / Image')
                        ->description('Visual proof or event photograph.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('image')
                                ->label('Photo / Certificate Image')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('achievements')
                                ->visibility('public')
                                ->maxSize(3072)
                                ->helperText('Event or award photo (PNG, JPG, WebP up to 3MB).'),
                        ]),

                    Section::make('Display & Ordering')
                        ->description('Control frontend gallery visibility.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers appear first.'),

                            Toggle::make('is_featured')
                                ->label('Featured Achievement')
                                ->default(true)
                                ->helperText('Highlight in featured award showcases.'),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true)
                                ->helperText('Toggle public visibility in the awards gallery.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
