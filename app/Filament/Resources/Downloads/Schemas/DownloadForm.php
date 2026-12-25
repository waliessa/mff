<?php

namespace App\Filament\Resources\Downloads\Schemas;

use App\Models\Download;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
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
                    Section::make('Document / Form Information')
                        ->description('Specify the form title, category (admission, job, academic, etc.), and instructions.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            TextInput::make('title')
                                ->label('Title / Form Name')
                                ->placeholder('e.g. Student Admission Application Form 2026–2027')
                                ->required()
                                ->maxLength(255)
                                ->helperText('Name of the form as shown to website visitors.'),

                            Grid::make(2)
                                ->schema([
                                    Select::make('category')
                                        ->label('Category / Department')
                                        ->options(Download::categoryOptions())
                                        ->default(Download::CATEGORY_ADMISSION)
                                        ->required()
                                        ->searchable()
                                        ->createOptionUsing(fn (string $value) => $value)
                                        ->helperText('Select or type a category (e.g. Admission Form, Job Application Form).'),

                                    TextInput::make('version')
                                        ->label('Version / Academic Year')
                                        ->placeholder('e.g. 2026–2027, v2.1')
                                        ->maxLength(50)
                                        ->helperText('Academic session or version tag.'),
                                ]),

                            Textarea::make('description')
                                ->label('Instructions / Description')
                                ->placeholder('Add notes regarding eligibility, required attachments, submission deadlines, or contact email...')
                                ->rows(3)
                                ->helperText('Optional brief guidance displayed under the form title.'),

                            TextInput::make('slug')
                                ->label('URL Slug')
                                ->placeholder('auto-generated-if-empty')
                                ->unique(Download::class, 'slug', ignoreRecord: true)
                                ->maxLength(255)
                                ->helperText('Leave empty to auto-generate from the title.'),
                        ]),

                    Section::make('Document File or Google Drive Link')
                        ->description('Upload a file directly (up to 100 MB) or provide a Google Drive / external share link.')
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->schema([
                            Radio::make('source_type')
                                ->label('Document Source')
                                ->options([
                                    'upload' => 'Upload File (up to 100 MB)',
                                    'drive' => 'Google Drive / External Link',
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
                                ->label('Form / Document File')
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
                                ->helperText('Supported formats: PDF, Word (DOC, DOCX), Excel (XLS, XLSX), ZIP, PNG/JPG (up to 100 MB).'),

                            TextInput::make('external_url')
                                ->label('Google Drive / External Link')
                                ->placeholder('https://drive.google.com/file/d/.../view?usp=sharing')
                                ->url()
                                ->maxLength(1000)
                                ->visible(fn (Get $get): bool => $get('source_type') === 'drive')
                                ->required(fn (Get $get): bool => $get('source_type') === 'drive')
                                ->helperText('Paste a public Google Drive share link ("Anyone with the link can view") or direct document URL. Standard Google Drive file links automatically support both preview and direct download.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Publishing & Visibility')
                        ->description('Configure visibility and priority.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            Toggle::make('is_featured')
                                ->label('Spotlight / Featured')
                                ->helperText('Highlight this form in the top spotlight section on the downloads page.')
                                ->default(false),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->helperText('Enable or disable public visibility.')
                                ->default(true),

                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers appear higher in lists.'),

                            TextInput::make('download_count')
                                ->label('Downloads Count')
                                ->numeric()
                                ->default(0)
                                ->disabled()
                                ->dehydrated(false)
                                ->visibleOn('edit')
                                ->helperText('Automatically increments when visitors download this file.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
