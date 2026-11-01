<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contact Inquiry Details')
                    ->icon(Heroicon::OutlinedEnvelope)
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Sender Name')
                                    ->disabled(),

                                TextInput::make('email')
                                    ->label('Email Address')
                                    ->email()
                                    ->disabled(),

                                TextInput::make('phone')
                                    ->label('Phone Number')
                                    ->disabled(),
                            ]),

                        TextInput::make('subject')
                            ->label('Subject')
                            ->disabled(),

                        Textarea::make('message')
                            ->label('Message Content')
                            ->rows(6)
                            ->disabled(),
                    ]),

                Section::make('Inquiry Status & Administrative Notes')
                    ->icon(Heroicon::OutlinedClipboardDocumentCheck)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('status')
                                    ->label('Inquiry Status')
                                    ->options([
                                        'new' => 'New / Unread',
                                        'in_review' => 'In Review',
                                        'responded' => 'Responded',
                                        'closed' => 'Closed',
                                    ])
                                    ->default('new')
                                    ->required(),

                                Toggle::make('is_read')
                                    ->label('Mark as Read')
                                    ->default(false),
                            ]),

                        Textarea::make('admin_notes')
                            ->label('Internal Admin Notes')
                            ->placeholder('Record notes or follow-up details here...')
                            ->rows(3),
                    ]),
            ]);
    }
}
