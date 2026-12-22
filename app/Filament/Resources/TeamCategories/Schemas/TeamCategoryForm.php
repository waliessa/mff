<?php

namespace App\Filament\Resources\TeamCategories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class TeamCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Team Category Details')
                    ->description('Organize team members into display categories on the Our Team page.')
                    ->icon(Heroicon::OutlinedTag)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Category Name')
                                    ->placeholder('e.g. Patrons, Board Members, Academic Faculty')
                                    ->required()
                                    ->maxLength(120)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (string $operation, ?string $state, callable $set): void {
                                        if ($operation === 'create' && filled($state)) {
                                            $set('slug', Str::slug($state));
                                        }
                                    }),

                                TextInput::make('slug')
                                    ->label('URL Slug')
                                    ->placeholder('e.g. board-members')
                                    ->required()
                                    ->maxLength(120)
                                    ->unique(ignoreRecord: true),
                            ]),

                        Textarea::make('description')
                            ->label('Description / Subtitle')
                            ->placeholder('Short subtitle shown beneath the category heading on the Team page...')
                            ->rows(3)
                            ->maxLength(500),

                        Grid::make(2)
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Active / Visible')
                                    ->default(true),

                                TextInput::make('sort_order')
                                    ->label('Sort Order')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('Lower numbers display first on the Team page.'),
                            ]),
                    ]),
            ]);
    }
}
