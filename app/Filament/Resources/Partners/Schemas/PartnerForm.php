<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Partner / Supporter Information')
                        ->description('Core details about the partner organization or sponsor.')
                        ->icon(Heroicon::OutlinedBuildingOffice2)
                        ->schema([
                            TextInput::make('name')
                                ->label('Partner / Organization Name')
                                ->placeholder('e.g. HABA, Canéva, IDruide')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('website_url')
                                ->label('Website URL (Optional)')
                                ->placeholder('https://www.example.com')
                                ->url()
                                ->maxLength(255)
                                ->helperText('Optional official website link displayed on the partner card and inside the detail modal (opens in a new tab).'),

                            RichEditor::make('description')
                                ->label('Description / Partnership Details')
                                ->placeholder('Write full details about this partner, collaboration highlights, joint initiatives, and impact...')
                                ->toolbarButtons([
                                    ['undo', 'redo'],
                                    ['paragraph', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
                                    ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript'],
                                    ['textColor', 'highlight', 'small', 'lead', 'code', 'clearFormatting'],
                                    ['alignStart', 'alignCenter', 'alignEnd', 'alignJustify'],
                                    ['bulletList', 'orderedList'],
                                    ['blockquote', 'codeBlock', 'horizontalRule', 'details'],
                                    ['link', 'attachFiles', 'table', 'grid'],
                                ])
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('partners/content')
                                ->fileAttachmentsVisibility('public')
                                ->customTextColors()
                                ->resizableImages()
                                ->stickyToolbar()
                                ->columnSpanFull()
                                ->helperText('Full rich editor enabled: headings (H1-H6), styling, colors, alignment, lists, quotes, tables, grids, collapsible details, and resizable media. Shown inside the partner detail modal on the website.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Partner Logo')
                        ->description('Clean transparent SVG or PNG.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('logo')
                                ->label('Logo Image')
                                ->disk('public')
                                ->directory('partners/logos')
                                ->image()
                                ->imageEditor()
                                ->helperText('Recommended: SVG, PNG, or WebP with transparent or white background.'),
                        ]),

                    Section::make('Display Settings')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Display Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers appear first in the slider.'),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true)
                                ->helperText('Toggle visibility in the Partners slider.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
