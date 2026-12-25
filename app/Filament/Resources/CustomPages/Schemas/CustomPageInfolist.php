<?php

namespace App\Filament\Resources\CustomPages\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomPageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Page Overview')
                    ->schema([
                        TextEntry::make('title')
                            ->label('Title')
                            ->weight('bold')
                            ->size('lg'),

                        TextEntry::make('slug')
                            ->label('URL Slug')
                            ->prefix('/pages/'),

                        TextEntry::make('template')
                            ->label('Template')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'left-sidebar' => 'Left Sidebar',
                                'right-sidebar' => 'Right Sidebar',
                                'full-page' => 'Full Page',
                                default => ucfirst($state ?? ''),
                            }),

                        IconEntry::make('is_published')
                            ->label('Published')
                            ->boolean(),

                        TextEntry::make('subtitle')
                            ->label('Subtitle')
                            ->placeholder('None'),
                    ])->columns(2),

                Section::make('Content')
                    ->schema([
                        TextEntry::make('content')
                            ->html()
                            ->columnSpanFull(),
                    ]),

                Section::make('Custom Sidebar Content')
                    ->visible(fn ($record): bool => (bool) $record?->has_sidebar_content)
                    ->schema([
                        TextEntry::make('sidebar_content')
                            ->label('Sidebar Content')
                            ->html()
                            ->columnSpanFull(),
                    ]),

                Section::make('Appended Components')
                    ->schema([
                        TextEntry::make('appended_components')
                            ->badge()
                            ->placeholder('None selected'),
                    ]),

                Section::make('Media & Attachments')
                    ->schema([
                        ImageEntry::make('image')
                            ->label('Cover Image'),

                        ImageEntry::make('breadcrumb_image')
                            ->label('Breadcrumb Banner Image'),

                        TextEntry::make('file_attachment')
                            ->label('File Attachment')
                            ->placeholder('None'),
                    ])->columns(3),
            ]);
    }
}
