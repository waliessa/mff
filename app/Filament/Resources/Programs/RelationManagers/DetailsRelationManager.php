<?php

namespace App\Filament\Resources\Programs\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class DetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'details';

    protected static ?string $title = 'Program Modules & Details';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Module / Detail Title')
                    ->placeholder('e.g. Physical Education Program')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                TextInput::make('subtitle')
                    ->label('Subtitle / Tagline (Optional)')
                    ->placeholder('e.g. We offer different activities and sports:')
                    ->maxLength(255)
                    ->columnSpanFull(),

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
                    ->placeholder('Explain curriculum description, activities, outcomes, and schedule...')
                    ->required()
                    ->columnSpanFull()
                    ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Full rich editor enabled: headings (H1-H6), styling, colors, alignment, lists, quotes, tables, collapsible details, and media.</span>')),

                Repeater::make('description_items')
                    ->label('Collapsible Description Tabs')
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
                    ->columnSpanFull()
                    ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Each item renders as a collapsible accordion tab on the frontend. All tabs start collapsed and only one tab stays open at a time.</span>')),

                Select::make('layout_style')
                    ->label('Image Presentation Style')
                    ->options([
                        'image_right' => 'Content Left + Single Image Right',
                        'image_left' => 'Single Image Left + Content Right',
                        'multi_image_grid' => 'Content Left + 2x2 Multi-Image Grid',
                        'single_image' => 'Full-Width Showcase Image',
                        'content_only' => 'Content Only (No Media)',
                    ])
                    ->default('image_right')
                    ->required(),

                FileUpload::make('image')
                    ->label('Featured Image')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('programs/details/single')
                    ->visibility('public')
                    ->maxSize(20480),

                Grid::make(2)
                    ->schema([
                        TextInput::make('display_order')
                            ->label('Display Order')
                            ->numeric()
                            ->default(1)
                            ->required(),

                        Toggle::make('is_active')
                            ->label('Active & Visible')
                            ->default(true),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->defaultSort('display_order', 'asc')
            ->columns([
                TextColumn::make('display_order')
                    ->label('#')
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('title')
                    ->label('Module Title')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn ($record): string => str(strip_tags((string) $record->content))->limit(70)->toString()),

                TextColumn::make('layout_style')
                    ->label('Layout')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'multi_image_grid' => 'info',
                        'image_left' => 'success',
                        default => 'gray',
                    }),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add Program Module / Detail'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
