<?php

namespace App\Filament\Resources\SchoolFacilities\Schemas;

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

class SchoolFacilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Facility Overview')
                        ->description('Core facility title, category, and visual photograph.')
                        ->icon(Heroicon::OutlinedBuildingOffice2)
                        ->schema([
                            TextInput::make('title')
                                ->label('Facility Title / Name')
                                ->placeholder('e.g. Sensory & Physical Rehabilitation Gymnasium')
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
                                        ->placeholder('e.g. sensory-physical-gymnasium')
                                        ->required()
                                        ->maxLength(255)
                                        ->unique(ignoreRecord: true)
                                        ->helperText('Used for anchors and URLs.'),

                                    TextInput::make('category')
                                        ->label('Category / Department (Optional)')
                                        ->placeholder('e.g. Special Needs & Therapy, Academic, Science')
                                        ->maxLength(100),
                                ]),

                            Grid::make(2)
                                ->schema([
                                    FileUpload::make('image')
                                        ->label('Featured Facility Photograph')
                                        ->image()
                                        ->imageEditor()
                                        ->disk('public')
                                        ->directory('facilities')
                                        ->visibility('public')
                                        ->maxSize(20480)
                                        ->helperText('Main cover photo shown on facility listings and as the primary showcase image.'),

                                    FileUpload::make('images')
                                        ->label('Additional Gallery Images')
                                        ->image()
                                        ->multiple()
                                        ->reorderable()
                                        ->imageEditor()
                                        ->disk('public')
                                        ->directory('facilities/gallery')
                                        ->visibility('public')
                                        ->maxSize(20480)
                                        ->helperText('Upload multiple photos to display in the facility gallery grid with click-to-zoom.'),
                                ]),
                        ]),

                    Section::make('Detailed Facility Description & Amenities')
                        ->description('Comprehensive description of equipment, accessibility adaptations, and services offered.')
                        ->icon(Heroicon::OutlinedPencilSquare)
                        ->schema([
                            RichEditor::make('description')
                                ->label('Facility Description & Features')
                                ->placeholder('Detail the specialized equipment, capacity, therapies, or educational resources available in this facility...')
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
                                ->fileAttachmentsDirectory('facilities/content')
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
                    Section::make('Publishing & Display Settings')
                        ->description('Visibility and sorting configuration.')
                        ->icon(Heroicon::OutlinedCog6Tooth)
                        ->schema([
                            Toggle::make('is_active')
                                ->label('Published & Active')
                                ->default(true)
                                ->helperText('When enabled, this facility appears on the live website.'),

                            Toggle::make('is_featured')
                                ->label('Featured Facility')
                                ->default(false)
                                ->helperText('Highlight this facility with priority status.'),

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
