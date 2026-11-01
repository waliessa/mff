<?php

namespace App\Filament\Resources\AnnualReports\Schemas;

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

class AnnualReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Report Information')
                        ->description('Core annual report details, period, and summary.')
                        ->icon(Heroicon::OutlinedDocumentChartBar)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('year')
                                        ->label('Year / Period')
                                        ->placeholder('e.g. 2025 or 2024–2025')
                                        ->required()
                                        ->maxLength(20)
                                        ->helperText('Report fiscal or calendar year.'),

                                    Select::make('category')
                                        ->label('Category / Type')
                                        ->options([
                                            'Annual Report' => 'Annual Report',
                                            'Governance Framework' => 'Governance Framework',
                                            'Financial Audit' => 'Financial Audit',
                                            'Impact Assessment' => 'Impact Assessment',
                                            'Policy Document' => 'Policy Document',
                                        ])
                                        ->default('Annual Report')
                                        ->required(),
                                ]),

                            TextInput::make('title')
                                ->label('Report Card / Highlights')
                                ->placeholder('e.g. Investment in technology and digital transformation')
                                ->required()
                                ->maxLength(255)
                                ->helperText('Main title or key achievements highlighted on the report table.'),

                            Textarea::make('description')
                                ->label('Extended Description (Optional)')
                                ->placeholder('Add brief context, executive summary or remarks...')
                                ->rows(4)
                                ->helperText('Optional narrative context.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Document & File')
                        ->description('Upload PDF file or provide link.')
                        ->icon(Heroicon::OutlinedPaperClip)
                        ->schema([
                            FileUpload::make('file')
                                ->label('Report Document (PDF)')
                                ->disk('public')
                                ->directory('annual-reports')
                                ->visibility('public')
                                ->acceptedFileTypes([
                                    'application/pdf',
                                    'application/msword',
                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                ])
                                ->maxSize(20480)
                                ->helperText('Attach PDF or Word document (up to 20MB).'),

                            TextInput::make('external_url')
                                ->label('External Document URL')
                                ->placeholder('https://...')
                                ->url()
                                ->maxLength(500)
                                ->helperText('Optional link if hosted on Google Drive or external viewer.'),
                        ]),

                    Section::make('Display & Ordering')
                        ->description('Control frontend table visibility.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Secondary sort order within the same year.'),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true)
                                ->helperText('Show or hide in the public reports table.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
