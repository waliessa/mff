<?php

namespace App\Filament\Resources\GalleryImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class GalleryImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Photograph')
                        ->description('Upload high-resolution photo for the campus gallery.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('image')
                                ->label('Photograph')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('gallery')
                                ->visibility('public')
                                ->required()
                                ->helperText('High-resolution JPG, PNG or WEBP photos recommended.'),
                        ]),

                    Section::make('Optional Details')
                        ->description('Optional title, caption, or accessibility alt text.')
                        ->icon(Heroicon::OutlinedInformationCircle)
                        ->collapsed()
                        ->schema([
                            TextInput::make('title')
                                ->label('Title (Optional)')
                                ->placeholder('Leave blank to use category only')
                                ->maxLength(255),

                            Textarea::make('caption')
                                ->label('Caption / Story Context (Optional)')
                                ->placeholder('Brief context or description for lightbox...')
                                ->rows(3)
                                ->maxLength(1000),

                            TextInput::make('alt_text')
                                ->label('Alt Text (Accessibility)')
                                ->placeholder('e.g. Student engaging in speech therapy session')
                                ->maxLength(255),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Category & Status')
                        ->icon(Heroicon::OutlinedFolder)
                        ->schema([
                            Select::make('gallery_category_id')
                                ->label('Category / Album')
                                ->relationship('category', 'name')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->placeholder('Select category...')
                                ->createOptionForm([
                                    TextInput::make('name')
                                        ->label('Category Name')
                                        ->required()
                                        ->maxLength(100),
                                    Textarea::make('description')
                                        ->label('Description')
                                        ->rows(2)
                                        ->maxLength(255),
                                ]),

                            Toggle::make('is_active')
                                ->label('Active / Visible')
                                ->default(true),

                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
