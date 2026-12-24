<?php

namespace App\Filament\Resources\ImpactStories\Schemas;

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

class ImpactStoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Story Narrative')
                        ->description('Configure the headline and inspiring quote for this impact story.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            TextInput::make('title')
                                ->label('Story Headline')
                                ->placeholder('e.g. Transforming Lives Through Education')
                                ->required()
                                ->maxLength(255),
                            RichEditor::make('quote')
                                ->label('Quote / Story Narrative')
                                ->placeholder('e.g. Thanks to the Mehnaz Fatima Foundation, my daughter Ayesha, who has special needs, now reads, writes, and participates confidently in class activities...')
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
                                ->fileAttachmentsDirectory('impact-stories/content')
                                ->fileAttachmentsVisibility('public')
                                ->customTextColors()
                                ->resizableImages()
                                ->stickyToolbar()
                                ->columnSpanFull()
                                ->helperText('Full rich editor enabled: headings (H1-H6), styling, colors, alignment, lists, quotes, tables, collapsible details, and media. Longer stories automatically open in a full-story modal.'),
                        ]),

                    Section::make('Author & Beneficiary')
                        ->description('Details of the individual sharing their story.')
                        ->icon(Heroicon::OutlinedUser)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('author_name')
                                        ->label('Author / Beneficiary Name')
                                        ->placeholder('e.g. Amina Fatima')
                                        ->required()
                                        ->maxLength(100),
                                    TextInput::make('author_role')
                                        ->label('Role / Title / Location')
                                        ->placeholder('e.g. Parent, Gilgit')
                                        ->maxLength(100),
                                ]),
                            FileUpload::make('author_avatar')
                                ->label('Author Portrait Photo')
                                ->disk('public')
                                ->directory('impact-stories/avatars')
                                ->image()
                                ->avatar()
                                ->imageEditor()
                                ->helperText('Square portrait photo displayed next to their name.'),
                        ]),

                    Section::make('Measurable Stat Mini-Cards')
                        ->description('The 2x2 grid of stat boxes displayed on the right side of this story.')
                        ->icon(Heroicon::OutlinedChartBar)
                        ->schema([
                            Repeater::make('stats')
                                ->label('Stat Mini-Cards')
                                ->addActionLabel('Add Stat Card')
                                ->collapsible()
                                ->reorderable()
                                ->maxItems(4)
                                ->itemLabel(fn (array $state): ?string => ($state['label'] ?? null) ? ($state['value'] ?? '').' - '.$state['label'] : null)
                                ->schema([
                                    Grid::make(3)
                                        ->schema([
                                            TextInput::make('value')
                                                ->label('Stat Value')
                                                ->placeholder('e.g. 100%, 85%')
                                                ->required(),
                                            TextInput::make('label')
                                                ->label('Stat Label')
                                                ->placeholder('e.g. Attendance Rate')
                                                ->required(),
                                            Select::make('color')
                                                ->label('Theme Tint')
                                                ->options([
                                                    'green' => '🟩 MFF Soft Green',
                                                    'teal' => '🩵 Soft Teal',
                                                    'orange' => '🟧 MFF Soft Orange',
                                                    'amber' => '🟨 Soft Amber',
                                                ])
                                                ->default('green')
                                                ->required(),
                                        ]),
                                ]),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Publishing & Order')
                        ->description('Visibility and ordering in the carousel.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Stories appear in ascending order (0, 1, 2...).')
                                ->required(),
                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true)
                                ->helperText('Toggle whether this story appears in the carousel on the homepage.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
