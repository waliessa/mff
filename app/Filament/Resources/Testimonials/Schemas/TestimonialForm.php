<?php

namespace App\Filament\Resources\Testimonials\Schemas;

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

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Testimonial Content & Author')
                        ->description('The quote and personal information of the person providing the testimonial.')
                        ->icon(Heroicon::OutlinedChatBubbleBottomCenterText)
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Author / Parent Name')
                                        ->placeholder('e.g. Mrs. Sara Khan')
                                        ->required()
                                        ->maxLength(150),

                                    TextInput::make('role')
                                        ->label('Role / Relationship / Designation')
                                        ->placeholder('e.g. Parent of Grade 5 Student')
                                        ->maxLength(150),
                                ]),

                            RichEditor::make('content')
                                ->label('Testimonial Quote')
                                ->placeholder('e.g. Mehnaz Fatima School has transformed my child’s learning experience. The teachers truly understand each student’s strengths and challenges, and they go the extra mile to support them...')
                                ->required()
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
                                ->fileAttachmentsDirectory('testimonials/content')
                                ->fileAttachmentsVisibility('public')
                                ->customTextColors()
                                ->resizableImages()
                                ->stickyToolbar()
                                ->columnSpanFull()
                                ->helperText('Full rich editor enabled: headings (H1-H6), styling, colors, alignment, lists, quotes, tables, collapsible details, and media. Longer quotes automatically show a "Read full testimonial" dialog.'),

                            Select::make('rating')
                                ->label('Star Rating')
                                ->options([
                                    5 => '5 Stars (★★★★★)',
                                    4 => '4 Stars (★★★★☆)',
                                    3 => '3 Stars (★★★☆☆)',
                                    2 => '2 Stars (★★☆☆☆)',
                                    1 => '1 Star (★☆☆☆☆)',
                                ])
                                ->default(5)
                                ->native(false)
                                ->required(),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 2]),

                Group::make([
                    Section::make('Author Portrait')
                        ->description('Profile picture or avatar image.')
                        ->icon(Heroicon::OutlinedUserCircle)
                        ->schema([
                            FileUpload::make('avatar')
                                ->label('Profile Photo')
                                ->image()
                                ->avatar()
                                ->imageEditor()
                                ->circleCropper()
                                ->disk('public')
                                ->directory('testimonials')
                                ->visibility('public')
                                ->maxSize(5120)
                                ->helperText('Square or circular portrait photo (PNG, JPG, WebP up to 5MB).'),
                        ]),

                    Section::make('Display & Ordering')
                        ->description('Control visibility on public pages.')
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->schema([
                            TextInput::make('sort_order')
                                ->label('Sort Order')
                                ->numeric()
                                ->default(0)
                                ->minValue(0)
                                ->helperText('Lower numbers appear first.'),

                            Toggle::make('is_featured')
                                ->label('Featured Testimonial')
                                ->default(false)
                                ->helperText('Highlight in prominent testimonial showcases.'),

                            Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true)
                                ->helperText('Enable or disable display across the site.'),
                        ]),
                ])
                    ->columnSpan(['default' => 1, 'lg' => 1]),
            ]);
    }
}
