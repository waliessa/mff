<?php

namespace App\Filament\Resources\Downloads\Schemas;

use App\Models\Download;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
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

                    Section::make('Upload Document File (Required)')
                        ->description('Upload the downloadable document or printable form file.')
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->schema([
                            FileUpload::make('file_path')
                                ->label('Form / Document File')
                                ->disk('public')
                                ->directory('downloads')
                                ->visibility('public')
                                ->dehydrated(fn ($state): bool => filled($state))
                                ->required(fn (string $operation): bool => $operation === 'create') // Required when creating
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
                                ->maxSize(30720)
                                ->downloadable()
                                ->openable()
                                ->helperText('Supported formats: PDF, Word (DOC, DOCX), Excel (XLS, XLSX), ZIP, PNG/JPG (up to 30 MB).'),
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
