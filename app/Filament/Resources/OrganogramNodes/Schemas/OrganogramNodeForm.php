<?php

namespace App\Filament\Resources\OrganogramNodes\Schemas;

use App\Models\OrganogramNode;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class OrganogramNodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Node Information')
                        ->description('Configure organizational position, tier, and member details.')
                        ->icon(Heroicon::OutlinedUserGroup)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    Select::make('tier')
                                        ->label('Hierarchy Tier / Level')
                                        ->options(OrganogramNode::tierOptions())
                                        ->default(OrganogramNode::TIER_PATRONS)
                                        ->required()
                                        ->helperText('Determines row placement in the chart.'),

                                    TextInput::make('role')
                                        ->label('Role / Title')
                                        ->placeholder('e.g. Patron, Board of Director, CEO, HR, Academics')
                                        ->required()
                                        ->maxLength(150)
                                        ->helperText('Displayed as the top role label on the card.'),
                                ]),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Name / Member / Faculty')
                                        ->placeholder('e.g. Dr. Zeba Asisali Rasmussen or Academic staffs')
                                        ->maxLength(200)
                                        ->helperText('Primary name displayed in bold. Leave empty if role-only.'),

                                    TextInput::make('subtitle')
                                        ->label('Subtitle / Department Note (Optional)')
                                        ->placeholder('e.g. Admin Faculties or Inclusive Development')
                                        ->maxLength(255)
                                        ->helperText('Secondary detail or team indicator.'),
                                ]),

                            Select::make('parent_id')
                                ->label('Reports To / Parent Node (Optional)')
                                ->options(fn (?OrganogramNode $record) => OrganogramNode::query()
                                    ->when($record, fn ($query) => $query->where('id', '!=', $record->id))
                                    ->ordered()
                                    ->get()
                                    ->mapWithKeys(fn ($node) => [$node->id => "Tier {$node->tier}: {$node->role}".($node->name ? " ({$node->name})" : '')]))
                                ->searchable()
                                ->nullable()
                                ->helperText('Optional hierarchical relationship connection.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Profile Photograph')
                        ->description('Circular photo displayed on the card.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('avatar')
                                ->label('Photo / Avatar')
                                ->image()
                                ->disk('public')
                                ->directory('organogram')
                                ->visibility('public')
                                ->maxSize(2048)
                                ->helperText('Optional portrait photo (PNG, JPG, WebP up to 2MB).'),
                        ]),

                    Section::make('Display & Ordering')
                        ->description('Control horizontal order and public display.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Horizontal order from left to right.'),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true)
                                ->helperText('Toggle card visibility in the organogram chart.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
