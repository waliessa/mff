<?php

namespace App\Filament\Resources\Menus\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Menu Configuration')
                        ->description('Define the administrative name and optional announcement/notice.')
                        ->icon(Heroicon::OutlinedBars3)
                        ->schema([
                            TextInput::make('name')
                                ->label('Menu Name')
                                ->placeholder('e.g. Main Navigation, Top Utility Bar, Footer Programs')
                                ->required()
                                ->maxLength(100),
                            Textarea::make('description')
                                ->label('Announcement / Notice / Description')
                                ->placeholder('e.g. Admissions & ECD Enrollment Open for Academic Session 2026–2027')
                                ->rows(3)
                                ->maxLength(500)
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">For Topbar: Text displayed on the left with pulse beacon.</span>')),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Publishing & Placement')
                        ->description('Theme location key and visibility.')
                        ->icon(Heroicon::OutlinedAdjustmentsVertical)
                        ->schema([
                            TextInput::make('location')
                                ->label('Theme Location Key')
                                ->placeholder('e.g. main, topbar, footer_programs')
                                ->datalist([
                                    'main',
                                    'topbar',
                                    'footer_programs',
                                    'footer_about',
                                    'footer_legal',
                                ])
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Frontend location key (e.g. main, topbar, footer_programs).</span>')),
                            Toggle::make('is_active')
                                ->label('Active on Website')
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
