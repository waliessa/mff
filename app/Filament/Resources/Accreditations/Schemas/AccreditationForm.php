<?php

namespace App\Filament\Resources\Accreditations\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class AccreditationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Accreditation Authority & Title')
                        ->description('Name and credentials of the certifying or regulatory body.')
                        ->icon(Heroicon::OutlinedShieldCheck)
                        ->schema([
                            TextInput::make('title')
                                ->label('Full Title / Header')
                                ->placeholder('e.g. Registered with Securities & Exchange Commission of Pakistan (SECP)')
                                ->required()
                                ->maxLength(255)
                                ->columnSpanFull(),

                            TextInput::make('acronym')
                                ->label('Short Acronym')
                                ->placeholder('e.g. SECP, PCP, EAD, PMA, PFIE, AKU-EB')
                                ->maxLength(50),

                            TextInput::make('badge')
                                ->label('Badge Tagline')
                                ->placeholder('e.g. Section 42 Non-Profit, PCP Governance Certified')
                                ->maxLength(100),

                            TextInput::make('website_url')
                                ->label('Official Website URL (Optional)')
                                ->placeholder('https://www.example.gov.pk')
                                ->url()
                                ->maxLength(255)
                                ->columnSpanFull(),
                        ])
                        ->columns(2),

                    Section::make('Accreditation Scope & Description')
                        ->description('Summary of accreditation standards, audits, or legal mandates.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Textarea::make('description')
                                ->label('Description')
                                ->placeholder('Details regarding this registration, certification or affiliation...')
                                ->rows(4)
                                ->required()
                                ->columnSpanFull(),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Emblem / Logo')
                        ->description('Upload official emblem or logo.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('logo')
                                ->label('Authority Logo')
                                ->disk('public')
                                ->directory('accreditations/logos')
                                ->image()
                                ->imageEditor()
                                ->helperText('Recommended: PNG or SVG with transparent background.'),
                        ]),

                    Section::make('Display & Ordering')
                        ->description('Manage display visibility and ordering.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
