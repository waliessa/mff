<?php

namespace App\Filament\Resources\Messages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class MessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Message Details')
                        ->description('Title, author designation, and portrait image displayed on the Messages page.')
                        ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                        ->schema([
                            TextInput::make('title')
                                ->label('Title')
                                ->placeholder('e.g. Message from the Patron')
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
                                    TextInput::make('head_name')
                                        ->label('Head Name')
                                        ->placeholder('e.g. Dr. Zeba Asisali Rasmussen')
                                        ->maxLength(255)
                                        ->helperText('Displayed with the designation at the end of the message.'),

                                    TextInput::make('designation')
                                        ->label('Designation')
                                        ->placeholder('e.g. Patron & Chairperson, Principal, Executive Director')
                                        ->required()
                                        ->maxLength(255),
                                ]),

                            TextInput::make('slug')
                                ->label('URL Slug')
                                ->placeholder('e.g. message-from-the-patron')
                                ->required()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true)
                                ->helperText('Used for section anchors and standalone message URLs.'),

                            FileUpload::make('image')
                                ->label('Image')
                                ->image()
                                ->imageEditor()
                                ->imageEditorAspectRatios([
                                    null,
                                    '4:5',
                                    '1:1',
                                    '4:3',
                                ])
                                ->disk('public')
                                ->directory('messages')
                                ->visibility('public')
                                ->maxSize(20480)
                                ->helperText('Portrait or featured photo shown alongside the message (recommended 4:5 or 1:1, max 20MB).'),
                        ]),

                    Section::make('Full Message Section')
                        ->description('Compose the complete leadership or institutional message with full rich formatting.')
                        ->icon(Heroicon::OutlinedPencilSquare)
                        ->schema([
                            RichEditor::make('message')
                                ->label('Full Message')
                                ->placeholder('Write the complete message here...')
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
                                ->fileAttachmentsDirectory('messages/content')
                                ->fileAttachmentsVisibility('public')
                                ->customTextColors()
                                ->resizableImages()
                                ->stickyToolbar()
                                ->columnSpanFull()
                                ->helperText('Full rich editor enabled: headings (H1-H6), styling, colors, alignment, lists, quotes, tables, collapsible details, and media.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Breadcrumb Banner Image')
                        ->description('Optional custom breadcrumb banner photo for this message detail page.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('breadcrumb_image')
                                ->label('Breadcrumb Image (Optional)')
                                ->image()
                                ->imageEditor()
                                ->imageEditorAspectRatios([
                                    '21:9',
                                    '16:9',
                                    null,
                                ])
                                ->disk('public')
                                ->directory('messages/breadcrumbs')
                                ->visibility('public')
                                ->maxSize(20480)
                                ->helperText('Wide panoramic banner (recommended 1920 × 500 px). Leave empty to use the default Messages breadcrumb image.'),
                        ]),

                    Section::make('Publishing & Display Settings')
                        ->description('Control visibility, highlight badge, and display order.')
                        ->icon(Heroicon::OutlinedCog6Tooth)
                        ->schema([
                            Toggle::make('is_active')
                                ->label('Published & Active')
                                ->default(true)
                                ->helperText('When enabled, this message appears on the public Messages page.'),

                            Toggle::make('is_featured')
                                ->label('Featured Message')
                                ->default(false)
                                ->helperText('Highlight this message with a featured badge.'),

                            TextInput::make('sort_order')
                                ->label('Display Order')
                                ->numeric()
                                ->default(0)
                                ->minValue(0)
                                ->helperText('Lower values display first (e.g. 0, 1, 2).'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
