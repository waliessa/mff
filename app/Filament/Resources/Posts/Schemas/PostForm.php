<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\PostCategory;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Post Details & Content')
                        ->description('Core headline, categorization, and full article narrative.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            TextInput::make('title')
                                ->label('Post Title / Headline')
                                ->placeholder('e.g. Creating Multi-Sensory Classrooms for Diverse Learners')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (string $operation, ?string $state, callable $set): void {
                                    if ($operation === 'create' && filled($state)) {
                                        $set('slug', Str::slug($state));
                                    }
                                }),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('slug')
                                        ->label('URL Slug')
                                        ->placeholder('e.g. creating-multi-sensory-classrooms')
                                        ->required()
                                        ->maxLength(255)
                                        ->unique(ignoreRecord: true),

                                    Select::make('post_category_id')
                                        ->label('Post Category')
                                        ->relationship('category', 'title')
                                        ->searchable()
                                        ->preload()
                                        ->placeholder('Select a category')
                                        ->createOptionForm([
                                            TextInput::make('title')
                                                ->label('Category Title')
                                                ->required()
                                                ->maxLength(255),
                                            TextInput::make('subtitle')
                                                ->label('Subtitle')
                                                ->maxLength(255),
                                        ])
                                        ->createOptionUsing(function (array $data): int {
                                            $cat = PostCategory::create([
                                                'title' => $data['title'],
                                                'slug' => Str::slug($data['title']),
                                                'subtitle' => $data['subtitle'] ?? null,
                                                'is_active' => true,
                                            ]);

                                            return $cat->id;
                                        })
                                        ->createOptionAction(function (Action $action) {
                                            return $action
                                                ->tooltip('Add new category')
                                                ->modalHeading('Create Post Category')
                                                ->modalSubmitActionLabel('Create');
                                        }),
                                ]),

                            Grid::make(2)
                                ->schema([
                                    TextInput::make('subtitle')
                                        ->label('Subtitle / Tagline (Optional)')
                                        ->placeholder('Brief summary or secondary headline...')
                                        ->maxLength(255),

                                    DatePicker::make('date')
                                        ->label('Date')
                                        ->default(now())
                                        ->native(false)
                                        ->helperText('Publication or event date.'),
                                ]),

                            RichEditor::make('description')
                                ->label('Description / Full Post Story')
                                ->placeholder('Write the complete post content, narrative, or update details...')
                                ->toolbarButtons([
                                    ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                                    ['h1', 'h2', 'h3', 'paragraph'],
                                    ['alignStart', 'alignCenter', 'alignEnd', 'alignJustify'],
                                    ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                                    ['table', 'attachFiles', 'horizontalRule', 'highlight', 'small', 'lead', 'clearFormatting'],
                                    ['undo', 'redo'],
                                ])
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('posts/attachments')
                                ->helperText('Rich text story editor with full formatting and embedded media.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Post Imagery')
                        ->description('Featured thumbnail and hero breadcrumb banner.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('image')
                                ->label('Featured Cover Image')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('posts/covers')
                                ->visibility('public')
                                ->maxSize(5120)
                                ->helperText('Main article and card cover thumbnail.'),

                            FileUpload::make('breadcrumb_image')
                                ->label('Breadcrumb Banner Background Photo')
                                ->image()
                                ->imageEditor()
                                ->imageEditorAspectRatios([
                                    '21:9',
                                    '16:9',
                                    null,
                                ])
                                ->disk('public')
                                ->directory('posts/breadcrumbs')
                                ->visibility('public')
                                ->maxSize(20480)
                                ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Custom wide panoramic photo (21:9 or 16:9) for the hero breadcrumb header. If left empty, falls back to category breadcrumb banner.</span>')),
                        ]),

                    Section::make('Visibility & Sorting')
                        ->description('Control front-end placement and visibility.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->helperText('Lower numbers appear first.'),

                            Toggle::make('is_featured')
                                ->label('Featured Post')
                                ->default(false)
                                ->helperText('Show in featured carousels or top spotlights.'),

                            Toggle::make('is_active')
                                ->label('Published & Active')
                                ->default(true)
                                ->helperText('Toggle public visibility of this post.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
