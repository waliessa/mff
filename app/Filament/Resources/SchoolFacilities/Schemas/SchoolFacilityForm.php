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

                            FileUpload::make('image')
                                ->label('Facility Photograph')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('facilities')
                                ->visibility('public')
                                ->maxSize(4096)
                                ->helperText('High-resolution photo of this facility (JPG, PNG, WebP up to 4MB).'),
                        ]),

                    Section::make('Detailed Facility Description & Amenities')
                        ->description('Comprehensive description of equipment, accessibility adaptations, and services offered.')
                        ->icon(Heroicon::OutlinedPencilSquare)
                        ->schema([
                            RichEditor::make('description')
                                ->label('Facility Description & Features')
                                ->placeholder('Detail the specialized equipment, capacity, therapies, or educational resources available in this facility...')
                                ->toolbarButtons([
                                    'bold',
                                    'italic',
                                    'underline',
                                    'strike',
                                    'h2',
                                    'h3',
                                    'bulletList',
                                    'orderedList',
                                    'blockquote',
                                    'link',
                                    'undo',
                                    'redo',
                                ])
                                ->columnSpanFull()
                                ->helperText('Rich HTML content rendered directly on the public facilities page.'),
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
