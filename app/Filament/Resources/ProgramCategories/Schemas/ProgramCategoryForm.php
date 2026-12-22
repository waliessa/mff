<?php

namespace App\Filament\Resources\ProgramCategories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ProgramCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Category Information')
                    ->description('Organize educational and rehabilitation programs into top-level categories.')
                    ->icon(Heroicon::OutlinedFolder)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Category Name')
                                    ->placeholder('e.g. General Education')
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
                                    ->placeholder('e.g. general-education')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true),
                            ]),

                        Textarea::make('description')
                            ->label('Description')
                            ->placeholder('Brief overview of this department/category...')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),

                        Select::make('icon')
                            ->label('Category Icon')
                            ->options([
                                'education' => '🎓 Inclusive Education / Academic Cap',
                                'rehabilitation' => '♿ Rehabilitation & Inclusive Care',
                                'montessori' => '👶 Early Childhood & Montessori',
                                'pbl' => '📖 Middle School & Project Learning',
                                'heart' => '❤️ Compassion & Community Care',
                                'sports' => '🏃 Health, Sports & Physical Therapy',
                                'community' => '👥 Community Engagement & Support',
                            ])
                            ->default('education')
                            ->searchable()
                            ->columnSpanFull()
                            ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Featured icon displayed on the homepage category cards.</span>')),

                        FileUpload::make('banner_image')
                            ->label('Default Category Breadcrumb Banner Photo')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '21:9',
                                '16:9',
                                null,
                            ])
                            ->disk('public')
                            ->directory('categories/banners')
                            ->visibility('public')
                            ->maxSize(20480)
                            ->columnSpanFull()
                            ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Default wide banner photo applied to all programs in this category when they do not specify their own.</span>')),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('sort_order')
                                    ->label('Display Order')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),

                                Toggle::make('is_active')
                                    ->label('Active & Available')
                                    ->default(true),
                            ]),
                    ]),
            ]);
    }
}
