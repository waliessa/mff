<?php

namespace App\Filament\Resources\LatestInsights\Pages;

use App\Filament\Resources\LatestInsights\LatestInsightResource;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class ListLatestInsights extends ListRecords
{
    protected static string $resource = LatestInsightResource::class;

    public function getSubheading(): ?Htmlable
    {
        $settings = SiteSetting::current();
        $title = e($settings->insights_title ?: 'Latest Insights');
        $patron = e($settings->insights_patron_title ?: 'Message from the Patron');

        return new HtmlString(
            '<div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 text-xs text-slate-500 dark:text-slate-400 mt-1">'
            .'<span class="font-semibold text-slate-700 dark:text-slate-200">Section: <em>'.$title.'</em></span>'
            .'<span class="hidden sm:inline">&bull;</span>'
            .'<span>Featured: <strong>'.$patron.'</strong></span>'
            .'</div>'
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('configure_section')
                ->label('Section & Patron Settings')
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('gray')
                ->modalHeading('Configure Latest Insights & Patron Message')
                ->modalDescription('Manage the section header, the Patron video and story, and the gallery action button.')
                ->modalWidth(Width::FiveExtraLarge)
                ->fillForm(function (): array {
                    $setting = SiteSetting::current();

                    return [
                        'insights_title' => $setting->insights_title ?? 'Latest Insights',
                        'insights_subtitle' => $setting->insights_subtitle ?? 'There are many ways to support our mission and make a meaningful impact in the lives of children in Gilgit-Baltistan. Join us in creating change.',
                        'insights_patron_title' => $setting->insights_patron_title ?? 'Message from the Patron',
                        'insights_patron_body' => $setting->insights_patron_body ?? '<p>As a young boy growing up in a small village in Pakistan, there were few schools to meet my educational needs so my mother started a Montessori School. My mother was also passionate about providing good learning opportunities for students with special needs because her younger sister has Down Syndrome so she started two more schools to meet this need. To accomplish her goals, she needed to spread awareness about the need for adequate education for young children and for children with disabilities. As a result of her efforts, I became interested in how an individual can successfully spread awareness about a cause he or she is passionate about.</p>',
                        'insights_patron_full_text' => $setting->insights_patron_full_text ?? '',
                        'insights_patron_video_url' => $setting->insights_patron_video_url ?? 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
                        'insights_patron_video_poster' => $setting->insights_patron_video_poster ?? null,
                        'insights_patron_channel_name' => $setting->insights_patron_channel_name ?? 'Mehnaz Fatima Educational Welfare Organization',
                        'insights_gallery_button_label' => $setting->insights_gallery_button_label ?? 'View Gallery',
                        'insights_gallery_button_url' => $setting->insights_gallery_button_url ?? 'https://www.youtube.com',
                        'video_gallery_hero_bg_image' => $setting->video_gallery_hero_bg_image ?? null,
                    ];
                })
                ->form([
                    Section::make('Video Gallery Breadcrumb & Header Banner')
                        ->description('Configure the background image displayed in the breadcrumb header banner on the public Video Gallery page.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            FileUpload::make('video_gallery_hero_bg_image')
                                ->label('Breadcrumb Banner Background Photo')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('insights/banners')
                                ->visibility('public')
                                ->maxSize(10240)
                                ->helperText('Landscape photo (16:9 or 21:9). Displayed behind the Video Gallery breadcrumb and headline.'),
                        ]),
                    Section::make('Section Header')
                        ->schema([
                            TextInput::make('insights_title')
                                ->label('Section Title')
                                ->default('Latest Insights')
                                ->required()
                                ->maxLength(150),
                            Textarea::make('insights_subtitle')
                                ->label('Section Subtitle')
                                ->rows(2)
                                ->maxLength(500),
                        ]),

                    Section::make('Message from the Patron')
                        ->schema([
                            TextInput::make('insights_patron_title')
                                ->label('Patron Headline')
                                ->default('Message from the Patron')
                                ->required()
                                ->maxLength(150),
                            RichEditor::make('insights_patron_body')
                                ->label('Patron Excerpt (Shown on Homepage)')
                                ->helperText('The narrative paragraph displayed next to the featured video player.')
                                ->toolbarButtons([
                                    ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                                    ['h2', 'h3'],
                                    ['alignStart', 'alignCenter', 'alignEnd', 'alignJustify'],
                                    ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                                    ['table', 'attachFiles', 'horizontalRule', 'highlight', 'small', 'lead', 'clearFormatting'],
                                    ['undo', 'redo'],
                                ])
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('insights/attachments')
                                ->required(),
                            RichEditor::make('insights_patron_full_text')
                                ->label('Full Story / Modal Content')
                                ->helperText('Full rich text narrative displayed inside the large "Read more" modal on the homepage. Leave blank to fallback to excerpt.')
                                ->toolbarButtons([
                                    ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                                    ['h1', 'h2', 'h3', 'paragraph'],
                                    ['alignStart', 'alignCenter', 'alignEnd', 'alignJustify'],
                                    ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                                    ['table', 'attachFiles', 'horizontalRule', 'highlight', 'small', 'lead', 'clearFormatting'],
                                    ['undo', 'redo'],
                                ])
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('insights/attachments'),
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('insights_patron_video_url')
                                        ->label('Patron Video / Embed URL')
                                        ->placeholder('https://www.youtube.com/watch?v=...')
                                        ->helperText('YouTube watch or embed URL.'),
                                    TextInput::make('insights_patron_channel_name')
                                        ->label('Brand / Channel Badge')
                                        ->default('Mehnaz Fatima Educational Welfare Organization'),
                                ]),
                            FileUpload::make('insights_patron_video_poster')
                                ->label('Video Poster Image')
                                ->disk('public')
                                ->directory('insights/posters')
                                ->image()
                                ->helperText('Thumbnail shown before clicking play. If left empty, default poster is used.'),
                        ]),

                    Section::make('Gallery CTA Button')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('insights_gallery_button_label')
                                        ->label('Button Label')
                                        ->default('View Gallery')
                                        ->required(),
                                    TextInput::make('insights_gallery_button_url')
                                        ->label('Button URL')
                                        ->default('https://www.youtube.com')
                                        ->required(),
                                ]),
                        ]),
                ])
                ->action(function (array $data): void {
                    $setting = SiteSetting::first();
                    if (! $setting) {
                        $setting = new SiteSetting;
                    }

                    $setting->insights_title = $data['insights_title'];
                    $setting->insights_subtitle = $data['insights_subtitle'];
                    $setting->insights_patron_title = $data['insights_patron_title'];
                    $setting->insights_patron_body = $data['insights_patron_body'];
                    $setting->insights_patron_full_text = $data['insights_patron_full_text'];
                    $setting->insights_patron_video_url = $data['insights_patron_video_url'];
                    if (isset($data['insights_patron_video_poster'])) {
                        $setting->insights_patron_video_poster = $data['insights_patron_video_poster'];
                    }
                    if (array_key_exists('video_gallery_hero_bg_image', $data)) {
                        $setting->video_gallery_hero_bg_image = $data['video_gallery_hero_bg_image'];
                    }
                    $setting->insights_patron_channel_name = $data['insights_patron_channel_name'];
                    $setting->insights_gallery_button_label = $data['insights_gallery_button_label'];
                    $setting->insights_gallery_button_url = $data['insights_gallery_button_url'];
                    $setting->save();

                    Notification::make()
                        ->title('Latest Insights section updated')
                        ->body('Section header, patron story, and gallery button were successfully saved.')
                        ->success()
                        ->send();
                }),
            CreateAction::make()
                ->label('New Insight Video'),
        ];
    }
}
