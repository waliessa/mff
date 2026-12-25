<?php

namespace App\Filament\Resources\Downloads\Schemas;

use App\Models\Download;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class DownloadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Download Details')
                        ->description('Enter the document title and optional note, then upload a file or add a Google Drive link.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            TextInput::make('title')
                                ->label('Document Title')
                                ->placeholder('e.g. Student Admission Form 2026–2027')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('version')
                                ->label('Year / Version (Optional)')
                                ->placeholder('e.g. 2026–2027')
                                ->maxLength(50),

                            Textarea::make('description')
                                ->label('Short Note (Optional)')
                                ->placeholder('Brief note or instruction shown below the title...')
                                ->rows(2),
                        ]),

                    Section::make('File Upload or Google Drive Link')
                        ->description('Choose either direct file upload (up to 100 MB) or a Google Drive link.')
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->schema([
                            Radio::make('source_type')
                                ->label('Download Option')
                                ->options([
                                    'upload' => 'File Upload (up to 100 MB)',
                                    'drive' => 'Google Drive Link',
                                ])
                                ->default('upload')
                                ->inline()
                                ->inlineLabel(false)
                                ->live()
                                ->dehydrated(false)
                                ->afterStateHydrated(function (Radio $component, ?Download $record): void {
                                    if ($record && filled($record->external_url) && blank($record->file_path)) {
                                        $component->state('drive');
                                    } else {
                                        $component->state('upload');
                                    }
                                })
                                ->afterStateUpdated(function (?string $state, Set $set): void {
                                    if ($state === 'drive') {
                                        $set('file_path', null);
                                    } else {
                                        $set('external_url', null);
                                    }
                                }),

                            FileUpload::make('file_path')
                                ->label('Upload File')
                                ->disk('public')
                                ->directory('downloads')
                                ->visibility('public')
                                ->visible(fn (Get $get): bool => ($get('source_type') ?? 'upload') === 'upload')
                                ->dehydrated(fn ($state, Get $get): bool => ($get('source_type') ?? 'upload') === 'drive' ? true : filled($state))
                                ->required(fn (string $operation, Get $get, ?Download $record): bool => ($get('source_type') ?? 'upload') === 'upload' && ($operation === 'create' || blank($record?->file_path)))
                                ->acceptedFileTypes([
                                    'application/pdf',
                                    'application/msword',
                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                    'application/vnd.ms-excel',
                                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                    'image/jpeg',
                                    'image/png',
                                    'application/zip',
                                ])
                                ->maxSize(102400)
                                ->downloadable()
                                ->openable()
                                ->helperText('PDF, Word, Excel, ZIP, PNG/JPG (up to 100 MB).'),

                            TextInput::make('external_url')
                                ->label('Google Drive Link')
                                ->placeholder('https://drive.google.com/file/d/.../view?usp=sharing')
                                ->url()
                                ->maxLength(1000)
                                ->visible(fn (Get $get): bool => $get('source_type') === 'drive')
                                ->required(fn (Get $get): bool => $get('source_type') === 'drive')
                                ->helperText('Paste a public Google Drive share link ("Anyone with the link can view").'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Settings')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            Toggle::make('is_active')
                                ->label('Published & Visible')
                                ->default(true),

                            Toggle::make('is_featured')
                                ->label('Pin / Highlight')
                                ->default(false),

                            TextInput::make('sort_order')
                                ->label('Display Order')
                                ->numeric()
                                ->default(0)
                                ->minValue(0)
                                ->helperText('Lower numbers appear first.'),

                            TextInput::make('slug')
                                ->label('URL Slug (Auto)')
                                ->placeholder('auto-generated-from-title')
                                ->unique(Download::class, 'slug', ignoreRecord: true)
                                ->maxLength(255),

                            TextInput::make('download_count')
                                ->label('Total Downloads')
                                ->numeric()
                                ->default(0)
                                ->disabled()
                                ->dehydrated(false)
                                ->visibleOn('edit'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
