<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Facades\Filament;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('User Details')
                        ->description('Personal identification and assigned roles.')
                        ->icon(Heroicon::OutlinedUser)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('name')
                                        ->label('Full Name'),
                                    TextEntry::make('email')
                                        ->label('Email address'),
                                ]),
                            TextEntry::make('roles.name')
                                ->badge()
                                ->label('Assigned Roles')
                                ->separator(', '),
                        ]),

                    Section::make('Activity & Timestamps')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('created_at')
                                        ->label('Created On')
                                        ->dateTime()
                                        ->placeholder('-'),
                                    TextEntry::make('updated_at')
                                        ->label('Last Updated')
                                        ->dateTime()
                                        ->placeholder('-'),
                                ]),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Profile Picture')
                        ->description('User avatar.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            ImageEntry::make('picture')
                                ->hiddenLabel()
                                ->circular()
                                ->alignCenter()
                                ->disk('public')
                                ->defaultImageUrl(fn (User $record): string => Filament::getUserAvatarUrl($record)),
                        ]),

                    Section::make('Account Status')
                        ->description('Access and verification state.')
                        ->icon(Heroicon::OutlinedShieldCheck)
                        ->schema([
                            IconEntry::make('is_active')
                                ->label('Active Status')
                                ->boolean(),
                            TextEntry::make('email_verified_at')
                                ->label('Email Verified At')
                                ->dateTime()
                                ->placeholder('Unverified'),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
