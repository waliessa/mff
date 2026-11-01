<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('User Details')
                        ->description('Personal identification, credentials, and access roles.')
                        ->icon(Heroicon::OutlinedUser)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('name')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('email')
                                        ->label('Email address')
                                        ->email()
                                        ->required()
                                        ->maxLength(255)
                                        ->unique(ignoreRecord: true),
                                ]),
                            TextInput::make('password')
                                ->password()
                                ->revealable()
                                ->dehydrated(fn (?string $state): bool => filled($state))
                                ->required(fn (string $operation): bool => $operation === 'create')
                                ->maxLength(255)
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Leave blank to keep existing password.</span>')),
                            Select::make('roles')
                                ->relationship('roles', 'name')
                                ->multiple()
                                ->preload()
                                ->searchable()
                                ->label('Assigned Roles')
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Assign panel access roles (e.g. Admin, Editor).</span>')),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Profile Picture')
                        ->description('Avatar displayed across the application.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('picture')
                                ->label('Profile Picture')
                                ->hiddenLabel()
                                ->avatar()
                                ->alignCenter()
                                ->image()
                                ->disk('public')
                                ->directory('users/avatars')
                                ->visibility('public')
                                ->maxSize(2048)
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Square photo up to 2MB.</span>')),
                        ]),

                    Section::make('Account Status')
                        ->description('Manage account activation and verification.')
                        ->icon(Heroicon::OutlinedShieldCheck)
                        ->schema([
                            Toggle::make('is_active')
                                ->label('Account Active')
                                ->default(true),
                            DateTimePicker::make('email_verified_at')
                                ->label('Email Verified At')
                                ->default(now()),
                        ]),
                ])->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
