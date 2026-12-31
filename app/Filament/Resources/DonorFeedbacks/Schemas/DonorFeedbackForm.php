<?php

namespace App\Filament\Resources\DonorFeedbacks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class DonorFeedbackForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Donor Note & Gift Details')
                    ->icon(Heroicon::OutlinedHeart)
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('donor_name')
                                    ->label('Donor Name')
                                    ->maxLength(150),

                                TextInput::make('donor_email')
                                    ->label('Email Address (Private)')
                                    ->email()
                                    ->maxLength(150),

                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('donation_amount')
                                            ->label('Amount')
                                            ->numeric(),

                                        Select::make('currency')
                                            ->label('Currency')
                                            ->options([
                                                'PKR' => 'PKR',
                                                'USD' => 'USD',
                                                'GBP' => 'GBP',
                                                'EUR' => 'EUR',
                                            ])
                                            ->default('PKR'),
                                    ]),
                            ]),

                        Textarea::make('note')
                            ->label('Note for the Donor Scroll')
                            ->rows(3)
                            ->maxLength(150)
                            ->required()
                            ->columnSpanFull(),

                        Grid::make(2)
                            ->schema([
                                Toggle::make('post_amount')
                                    ->label('Post donation amount publicly')
                                    ->default(true),

                                Toggle::make('post_name')
                                    ->label('Post donor name publicly')
                                    ->default(true),
                            ]),
                    ]),

                Section::make('Tribute / Dedication')
                    ->icon(Heroicon::OutlinedSparkles)
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Select::make('tribute_type')
                                    ->label('Honor or Remember')
                                    ->options([
                                        'honor' => 'Honor (In Honor of)',
                                        'remember' => 'Remember (In Memory of)',
                                    ])
                                    ->placeholder('None'),

                                TextInput::make('honoree_name')
                                    ->label('Whom to Recognize')
                                    ->maxLength(150),

                                TextInput::make('honoree_relationship')
                                    ->label('Relationship')
                                    ->maxLength(100),
                            ]),
                    ]),

                Section::make('Moderation & Administrative Notes')
                    ->icon(Heroicon::OutlinedClipboardDocumentCheck)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('is_approved')
                                    ->label('Approved for Public Donor Scroll')
                                    ->helperText('Turn on to display this note publicly on the /donate Donor Scroll.')
                                    ->default(false),

                                Toggle::make('is_read')
                                    ->label('Mark as Read')
                                    ->default(false),
                            ]),

                        Textarea::make('admin_notes')
                            ->label('Internal Admin Notes')
                            ->placeholder('Record acknowledgment or internal notes...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
