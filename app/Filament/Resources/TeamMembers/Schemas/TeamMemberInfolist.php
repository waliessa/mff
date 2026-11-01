<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeamMemberInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profile Information')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                ImageEntry::make('photo')
                                    ->label('Photo')
                                    ->circular()
                                    ->disk('public')
                                    ->defaultImageUrl(fn ($record) => $record->photo_url),

                                TextEntry::make('name')
                                    ->label('Name')
                                    ->weight('bold')
                                    ->size('lg'),

                                TextEntry::make('designation')
                                    ->label('Designation')
                                    ->badge()
                                    ->color('warning'),
                            ]),

                        Grid::make(3)
                            ->schema([
                                TextEntry::make('category_name')
                                    ->label('Primary Category')
                                    ->badge(),

                                TextEntry::make('department')
                                    ->label('Department')
                                    ->placeholder('—'),

                                IconEntry::make('is_active')
                                    ->label('Published Active')
                                    ->boolean(),
                            ]),
                    ]),

                Section::make('Biography & Summary')
                    ->schema([
                        TextEntry::make('summary')
                            ->label('Card Short Summary'),

                        TextEntry::make('bio')
                            ->label('Full Profile Biography')
                            ->html()
                            ->prose(),
                    ]),

                Section::make('Credentials & Social Links')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('qualifications')
                                    ->label('Qualifications')
                                    ->placeholder('—'),

                                TextEntry::make('email')
                                    ->label('Email')
                                    ->copyable()
                                    ->placeholder('—'),

                                TextEntry::make('phone')
                                    ->label('Phone')
                                    ->placeholder('—'),
                            ]),

                        Grid::make(3)
                            ->schema([
                                TextEntry::make('linkedin_url')
                                    ->label('LinkedIn')
                                    ->url(fn ($record) => $record->linkedin_url, true)
                                    ->placeholder('—'),

                                TextEntry::make('twitter_url')
                                    ->label('Twitter / X')
                                    ->url(fn ($record) => $record->twitter_url, true)
                                    ->placeholder('—'),

                                TextEntry::make('website_url')
                                    ->label('Website')
                                    ->url(fn ($record) => $record->website_url, true)
                                    ->placeholder('—'),
                            ]),
                    ]),
            ]);
    }
}
