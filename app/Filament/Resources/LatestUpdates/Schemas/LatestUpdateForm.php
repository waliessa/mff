<?php

namespace App\Filament\Resources\LatestUpdates\Schemas;

use App\Models\LatestUpdate;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class LatestUpdateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Article & Event Details')
                        ->description('Basic information displayed on the card and modal.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            TextInput::make('title')
                                ->label('Headline / Title')
                                ->placeholder('e.g. Product Achievement Alert')
                                ->required()
                                ->maxLength(255),

                            Grid::make(2)
                                ->schema([
                                    Select::make('category')
                                        ->label('Category / Tag')
                                        ->placeholder('Select or add a category')
                                        ->options(function (?LatestUpdate $record, ?string $state): array {
                                            $baseCategories = [
                                                'Achievement' => '🏆 Academic Achievement',
                                                'Student Care' => '🌱 Student Well-being',
                                                'Capacity Building' => '🎓 Capacity Building / Workshop',
                                                'Event' => '🎪 Community Event',
                                                'Milestone' => '⭐ Foundation Milestone',
                                                'Announcement' => '📢 Announcement',
                                            ];

                                            try {
                                                $fromDb = LatestUpdate::query()
                                                    ->whereNotNull('category')
                                                    ->where('category', '!=', '')
                                                    ->distinct()
                                                    ->pluck('category', 'category')
                                                    ->toArray();

                                                foreach ($fromDb as $cat => $val) {
                                                    if (! isset($baseCategories[$cat])) {
                                                        $baseCategories[$cat] = '🏷️ '.$cat;
                                                    }
                                                }
                                            } catch (\Throwable) {
                                                // Graceful fallback if database table not yet initialized
                                            }

                                            if (filled($state) && ! isset($baseCategories[$state])) {
                                                $baseCategories[$state] = '🏷️ '.$state;
                                            }

                                            if ($record && filled($record->category) && ! isset($baseCategories[$record->category])) {
                                                $baseCategories[$record->category] = '🏷️ '.$record->category;
                                            }

                                            return $baseCategories;
                                        })
                                        ->getOptionLabelUsing(function (?string $value): ?string {
                                            if (blank($value)) {
                                                return null;
                                            }

                                            $baseLabels = [
                                                'Achievement' => '🏆 Academic Achievement',
                                                'Student Care' => '🌱 Student Well-being',
                                                'Capacity Building' => '🎓 Capacity Building / Workshop',
                                                'Event' => '🎪 Community Event',
                                                'Milestone' => '⭐ Foundation Milestone',
                                                'Announcement' => '📢 Announcement',
                                            ];

                                            return $baseLabels[$value] ?? ('🏷️ '.$value);
                                        })
                                        ->searchable()
                                        ->createOptionForm([
                                            TextInput::make('name')
                                                ->label('New Category / Tag Name')
                                                ->placeholder('e.g. Science Fair, Sports, Health & Safety')
                                                ->required()
                                                ->maxLength(60),
                                        ])
                                        ->createOptionUsing(function (array $data): string {
                                            return trim($data['name']);
                                        })
                                        ->createOptionAction(function (Action $action) {
                                            return $action
                                                ->tooltip('Add new category / tag')
                                                ->modalHeading('Add New Category / Tag')
                                                ->modalSubmitActionLabel('Add Category');
                                        })
                                        ->default('Achievement')
                                        ->native(false),

                                    DatePicker::make('event_date')
                                        ->label('Date')
                                        ->default(now())
                                        ->native(false),
                                ]),

                            TextInput::make('location')
                                ->label('Location (Optional)')
                                ->placeholder('e.g. Gilgit, Gilgit-Baltistan')
                                ->maxLength(150),

                            Textarea::make('excerpt')
                                ->label('Card Excerpt (Shown on Homepage Card)')
                                ->placeholder('Short summary displayed on the card...')
                                ->rows(3)
                                ->required()
                                ->maxLength(500)
                                ->helperText('Displayed on the card beneath the headline on the homepage.'),

                            RichEditor::make('content')
                                ->label('Full Story (Article Content)')
                                ->placeholder('Write the full story, headings, formatted lists, tables, quotes, and embedded media...')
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
                                ->fileAttachmentsDirectory('updates/attachments')
                                ->fileAttachmentsVisibility('public')
                                ->customTextColors()
                                ->resizableImages()
                                ->stickyToolbar()
                                ->columnSpanFull()
                                ->helperText('Full rich editor enabled: headings (H1-H6), styling, colors, alignment, lists, quotes, tables, grids, collapsible details, and resizable media.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Featured Media')
                        ->description('Card image thumbnail and modal banner.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('image')
                                ->label('Cover / Featured Image')
                                ->disk('public')
                                ->directory('updates/images')
                                ->image()
                                ->imageEditor()
                                ->imageEditorMode(2)
                                ->helperText('Recommended aspect ratio 16:10 or 16:9.'),
                        ]),

                    Section::make('Settings & Visibility')
                        ->description('Display order and active status.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('button_label')
                                ->label('Card Button Label')
                                ->default('Read more')
                                ->required(),

                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers appear first on the homepage.'),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true)
                                ->helperText('Visible in the Latest Updates section on the homepage.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
