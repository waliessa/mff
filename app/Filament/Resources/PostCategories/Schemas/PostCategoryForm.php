<?php

namespace App\Filament\Resources\PostCategories\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class PostCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Category Details')
                        ->description('Basic information and summary for this post category.')
                        ->icon(Heroicon::OutlinedFolder)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('title')
                                        ->label('Category Title')
                                        ->placeholder('e.g. Inclusive Education')
                                        ->required()
                                        ->maxLength(255)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (string $operation, ?string $state, callable $set): void {
                                            if ($operation === 'create' && filled($state)) {
                                                $set('slug', Str::slug($state));
                                            }
                                        }),

                                    TextInput::make('slug')
                                        ->label('URL Slug')
                                        ->placeholder('e.g. inclusive-education')
                                        ->required()
                                        ->maxLength(255)
                                        ->unique(ignoreRecord: true),
                                ]),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('subtitle')
                                        ->label('Subtitle / Tagline (Optional)')
                                        ->placeholder('Brief category subtitle...')
                                        ->maxLength(255),

                                    DatePicker::make('date')
                                        ->label('Date (Optional)')
                                        ->native(false)
                                        ->nullable()
                                        ->helperText('Optional reference or launch date.'),
                                ]),

                            Textarea::make('description')
                                ->label('Description')
                                ->placeholder('Describe this post category in detail...')
                                ->rows(4)
                                ->maxLength(1000)
                                ->helperText('Detailed overview of topics covered in this category.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Category Media')
                        ->description('Featured and breadcrumb banner photos.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('image')
                                ->label('Category Cover Photo')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('posts/categories')
                                ->visibility('public')
                                ->maxSize(5120)
                                ->helperText('Thumbnail or card cover image.'),

                            FileUpload::make('breadcrumb_image')
                                ->label('Breadcrumb Banner Background Photo')
                                ->image()
                                ->imageEditor()
                                ->imageEditorAspectRatios([
                                    '21:9',
                                    '16:9',
                                    null,
                                ])
                                ->disk('public')
                                ->directory('posts/categories/breadcrumbs')
                                ->visibility('public')
                                ->maxSize(20480)
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Panoramic banner photo (21:9 or 16:9 recommended) rendered as the hero breadcrumb background.</span>')),
                        ]),

                    Section::make('Display Settings')
                        ->description('Control sorting and active visibility.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers appear first.'),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true)
                                ->helperText('Toggle public availability of this category.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
