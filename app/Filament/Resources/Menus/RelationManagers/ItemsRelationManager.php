<?php

namespace App\Filament\Resources\Menus\RelationManagers;

use App\Models\MenuItem;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $recordTitleAttribute = 'title';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Navigation Label')
                            ->placeholder('e.g. Our Story & Mission')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('url')
                            ->label('Destination URL / Anchor')
                            ->placeholder('e.g. #about or /programs')
                            ->default('#')
                            ->required()
                            ->maxLength(255)
                            ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Supports anchors (#about), routes, or full URLs.</span>')),
                    ]),
                TextInput::make('description')
                    ->label('Dropdown Subtitle / Description')
                    ->placeholder('e.g. History and foundational values')
                    ->maxLength(255)
                    ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Optional subtitle displayed beneath the title in dropdown menus.</span>')),
                Grid::make(2)
                    ->schema([
                        Select::make('parent_id')
                            ->label('Dropdown Parent Item')
                            ->placeholder('None (Top-Level Item)')
                            ->options(function (RelationManager $livewire, ?MenuItem $record) {
                                return $livewire->getOwnerRecord()
                                    ->items()
                                    ->whereNull('parent_id')
                                    ->when($record, fn ($q) => $q->where('id', '!=', $record->id))
                                    ->pluck('title', 'id');
                            })
                            ->searchable()
                            ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Leave blank for top-level, or select parent to nest under.</span>')),
                        Select::make('target')
                            ->label('Open Link In')
                            ->options([
                                '_self' => 'Same Window (_self)',
                                '_blank' => 'New Tab (_blank)',
                            ])
                            ->default('_self')
                            ->required(),
                    ]),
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
                Grid::make(2)
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Visible on Website')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->label('Display Order')
                            ->numeric()
                            ->default(0)
                            ->required(),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::SemiBold)
                    ->description(fn (MenuItem $record): ?string => $record->description),
                TextColumn::make('parent.title')
                    ->label('Dropdown Parent')
                    ->badge()
                    ->color('gray')
                    ->placeholder('Top-level')
                    ->sortable(),
                TextColumn::make('url')
                    ->label('URL')
                    ->limit(28)
                    ->color('primary'),
                IconColumn::make('is_button')
                    ->label('CTA Button')
                    ->boolean()
                    ->alignCenter(),
                ToggleColumn::make('is_active')
                    ->label('Active')
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->reorderable('sort_order')
            ->filters([
                SelectFilter::make('parent_id')
                    ->label('Filter by Parent')
                    ->relationship('parent', 'title'),
                TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->boolean(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add Menu Item'),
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
