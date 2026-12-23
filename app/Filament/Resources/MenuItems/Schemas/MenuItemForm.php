<?php

namespace App\Filament\Resources\MenuItems\Schemas;

use App\Models\MenuItem;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;

class MenuItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Link & Content')
                        ->description('Configure display label, destination URL, and dropdown description.')
                        ->icon(Heroicon::OutlinedLink)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('title')
                                        ->label('Navigation Label')
                                        ->placeholder('e.g. About Us or Our Story & Mission')
                                        ->required()
                                        ->maxLength(100),
                                    TextInput::make('url')
                                        ->label('Destination URL / Anchor')
                                        ->placeholder('e.g. #about, /programs, or https://...')
                                        ->default('#')
                                        ->required()
                                        ->maxLength(255)
                                        ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Supports anchors (#about), routes, or full URLs.</span>')),
                                ]),
                            Select::make('icon')
                                ->label('Dropdown Item Icon (Optional)')
                                ->placeholder('Default Small Icon')
                                ->options(MenuItem::iconOptions())
                                ->searchable()
                                ->native(false)
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">A small icon is shown by default in dropdown menus. Pick a custom icon here if desired.</span>')),

                            Textarea::make('description')
                                ->label('Dropdown Subtitle / Description')
                                ->placeholder('e.g. History and foundational values')
                                ->rows(2)
                                ->maxLength(255)
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Optional subtitle displayed beneath the title in dropdown menus.</span>')),
                        ]),

                    Section::make('Call to Action (CTA) Styling')
                        ->description('Highlight this item as an eye-catching action button.')
                        ->icon(Heroicon::OutlinedCursorArrowRays)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    Toggle::make('is_button')
                                        ->label('Highlight as CTA Button')
                                        ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Renders as a styled action button (e.g. "Donate Now").</span>'))
                                        ->reactive(),
                                    Select::make('button_style')
                                        ->label('Button Color Theme')
                                        ->options([
                                            'primary' => '🟢 Emerald Green (Standard Donate)',
                                            'orange' => '🟠 MFF Orange Brand Accent',
                                            'outline' => '⚪ Minimal Outline',
                                        ])
                                        ->default('primary')
                                        ->visible(fn ($get) => $get('is_button')),
                                ]),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Menu & Hierarchy')
                        ->description('Placement within the site navigation.')
                        ->icon(Heroicon::OutlinedFolder)
                        ->schema([
                            Select::make('menu_id')
                                ->label('Parent Menu')
                                ->relationship('menu', 'name')
                                ->required()
                                ->searchable()
                                ->preload()
                                ->reactive(),
                            Select::make('parent_id')
                                ->label('Dropdown Parent Item')
                                ->placeholder('None (Top-Level Item)')
                                ->options(function ($get, ?MenuItem $record) {
                                    $menuId = $get('menu_id');

                                    return MenuItem::query()
                                        ->whereNull('parent_id')
                                        ->when($menuId, fn ($q) => $q->where('menu_id', $menuId))
                                        ->when($record, fn ($q) => $q->where('id', '!=', $record->id))
                                        ->pluck('title', 'id');
                                })
                                ->searchable()
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Leave empty for top-level, or select parent to nest under.</span>')),
                        ]),

                    Section::make('Display & Visibility')
                        ->description('Link target and display settings.')
                        ->icon(Heroicon::OutlinedAdjustmentsVertical)
                        ->schema([
                            Select::make('target')
                                ->label('Open Link In')
                                ->options([
                                    '_self' => 'Same Window (_self)',
                                    '_blank' => 'New Tab (_blank)',
                                ])
                                ->default('_self')
                                ->required(),
                            Toggle::make('is_active')
                                ->label('Visible on Website')
                                ->default(true),
                            TextInput::make('sort_order')
                                ->label('Display Order')
                                ->numeric()
                                ->default(0)
                                ->required(),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
