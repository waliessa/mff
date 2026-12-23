<?php

namespace App\Filament\Resources\OrganogramNodes\Schemas;

use App\Models\OrganogramNode;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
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
                        ->description('Configure organizational position, tier, parent branch, and heading details.')
                        ->icon(Heroicon::OutlinedUserGroup)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    Select::make('tier')
                                        ->label('Hierarchy Tier / Level')
                                        ->options(OrganogramNode::tierOptions())
                                        ->default(OrganogramNode::TIER_PATRONS)
                                        ->required()
                                        ->native(false)
                                        ->helperText('Determines level placement in the organogram chart.'),

                                    TextInput::make('role')
                                        ->label('Box Heading / Role / Title')
                                        ->placeholder('e.g. Board of Directors, CEO, Principal, Senior Section - Head: Ms. Ruby Bano')
                                        ->required()
                                        ->maxLength(150)
                                        ->helperText('Displayed in the header bar of the organogram card.'),
                                ]),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Person Name (Single-Person Card)')
                                        ->placeholder('e.g. Ms. Tahira Sher, Mr. Rustam Khan, Ms. Nadia Bashir')
                                        ->maxLength(200)
                                        ->helperText('Use for individual leader cards. Leave empty when using the Members List below.'),

                                    TextInput::make('subtitle')
                                        ->label('Subtitle / Note (Optional)')
                                        ->placeholder('e.g. Middle Section Head & MSP Project Coordinator')
                                        ->maxLength(255)
                                        ->helperText('Optional italic note shown above the members list.'),
                                ]),

                            Select::make('parent_id')
                                ->label('Reports To / Parent Branch (Optional)')
                                ->options(fn (?OrganogramNode $record) => OrganogramNode::query()
                                    ->when($record, fn ($query) => $query->where('id', '!=', $record->id))
                                    ->ordered()
                                    ->get()
                                    ->mapWithKeys(fn ($node) => [$node->id => "Tier {$node->tier}: {$node->role}".($node->name ? " ({$node->name})" : '')]))
                                ->searchable()
                                ->nullable()
                                ->native(false)
                                ->helperText('Connects Tier 5/6 section boxes directly under their parent Director / Principal / Coordinator.'),
                        ]),

                    Section::make('Department / Team Members List (Optional)')
                        ->description('Add multiple people inside this box (e.g. Board of Directors, Patrons, Administration & Finance, Support Staff, School Sections, Rehabilitation Team).')
                        ->icon(Heroicon::OutlinedUsers)
                        ->schema([
                            Repeater::make('members')
                                ->label('Members')
                                ->schema([
                                    Grid::make(2)
                                        ->schema([
                                            TextInput::make('name')
                                                ->label('Member Name')
                                                ->placeholder('e.g. Mr. Sohail Akash')
                                                ->required()
                                                ->maxLength(150),

                                            TextInput::make('role')
                                                ->label('Role / Position (Optional)')
                                                ->placeholder('e.g. Senior Admin Officer')
                                                ->maxLength(150),
                                        ]),
                                ])
                                ->addActionLabel('Add Member')
                                ->reorderable()
                                ->collapsible()
                                ->defaultItems(0)
                                ->itemLabel(fn (array $state): ?string => trim(($state['name'] ?? '').(! empty($state['role']) ? ' — '.$state['role'] : '')) ?: null),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Profile Photograph (Optional)')
                        ->description('Optional circular photo for individual leader cards.')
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
