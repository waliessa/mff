<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageSettings extends Page
{
    use InteractsWithFormActions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Website Settings';

    protected static ?string $title = 'Manage Settings';

    protected static ?string $slug = 'settings';

    protected string $view = 'filament.pages.manage-settings';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::current();
        $this->form->fill($settings->attributesToArray());
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->operation('edit')
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Settings')
                    ->tabs([
                        Tab::make('General')
                            ->icon(Heroicon::OutlinedGlobeAlt)
                            ->schema([
                                Section::make('School & Foundation Identity')
                                    ->description('Configure the administrative school name and subtitle.')
                                    ->icon(Heroicon::OutlinedAcademicCap)
                                    ->schema([
                                        TextInput::make('school_name')
                                            ->label('Name of School / Foundation')
                                            ->placeholder('e.g. Mehnaz Fatima Foundation')
                                            ->required()
                                            ->maxLength(150),
                                        TextInput::make('school_tagline')
                                            ->label('Tagline / Subtitle')
                                            ->placeholder('e.g. Quality Education • Inclusive Rehabilitation')
                                            ->maxLength(255),
                                    ])
                                    ->columns(2),

                                Section::make('Branding & Logos')
                                    ->description('Upload website logos and define descriptive alt tags for SEO & accessibility.')
                                    ->icon(Heroicon::OutlinedPhoto)
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                FileUpload::make('logo')
                                                    ->label('Main Website Logo')
                                                    ->image()
                                                    ->disk('public')
                                                    ->directory('settings')
                                                    ->visibility('public')
                                                    ->maxSize(2048)
                                                    ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Header logo (PNG, JPG, SVG, WebP up to 2MB).</span>')),
                                                TextInput::make('logo_alt')
                                                    ->label('Main Logo Alt Text')
                                                    ->placeholder('e.g. Mehnaz Fatima Foundation Logo')
                                                    ->maxLength(150)
                                                    ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Screen reader and image alt text.</span>')),
                                            ]),

                                        Grid::make(2)
                                            ->schema([
                                                FileUpload::make('footer_logo')
                                                    ->label('Footer Logo (Optional)')
                                                    ->image()
                                                    ->disk('public')
                                                    ->directory('settings')
                                                    ->visibility('public')
                                                    ->maxSize(2048)
                                                    ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Optional distinct logo for footer (defaults to main logo).</span>')),
                                                TextInput::make('footer_logo_alt')
                                                    ->label('Footer Logo Alt Text')
                                                    ->placeholder('e.g. Mehnaz Fatima Foundation Footer Logo')
                                                    ->maxLength(150)
                                                    ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Screen reader and image alt text for footer.</span>')),
                                            ]),

                                        Grid::make(2)
                                            ->schema([
                                                FileUpload::make('favicon')
                                                    ->label('Browser Favicon')
                                                    ->image()
                                                    ->acceptedFileTypes(['image/x-icon', 'image/vnd.microsoft.icon', 'image/png', 'image/svg+xml', 'image/jpeg', 'image/webp'])
                                                    ->disk('public')
                                                    ->directory('settings')
                                                    ->visibility('public')
                                                    ->maxSize(1024)
                                                    ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Browser tab favicon icon (ICO, PNG, SVG up to 1MB).</span>')),
                                            ]),
                                    ]),
                            ]),

                        Tab::make('Theme Options')
                            ->icon(Heroicon::OutlinedSparkles)
                            ->schema([
                                Section::make('Breadcrumb & Page Header Banners')
                                    ->description('Upload custom background photos for breadcrumb hero banners on public pages.')
                                    ->icon(Heroicon::OutlinedPhoto)
                                    ->collapsible()
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                FileUpload::make('video_gallery_hero_bg_image')
                                                    ->label('Video Gallery Breadcrumb Image')
                                                    ->image()
                                                    ->imageEditor()
                                                    ->disk('public')
                                                    ->directory('banners/video-gallery')
                                                    ->visibility('public')
                                                    ->maxSize(10240)
                                                    ->helperText('Background image for /video-gallery breadcrumb banner.'),

                                                FileUpload::make('gallery_hero_bg_image')
                                                    ->label('Photo Gallery Breadcrumb Image')
                                                    ->image()
                                                    ->imageEditor()
                                                    ->disk('public')
                                                    ->directory('banners/photo-gallery')
                                                    ->visibility('public')
                                                    ->maxSize(10240)
                                                    ->helperText('Background image for /gallery breadcrumb banner.'),
                                            ]),
                                    ]),

                                Section::make('Statistics Section (Under Hero Slider)')
                                    ->description('Configure the statistics counter cards displayed directly beneath the homepage hero slider.')
                                    ->icon(Heroicon::OutlinedChartBarSquare)
                                    ->schema([
                                        Toggle::make('stats_section_is_active')
                                            ->label('Enable Statistics Section Under Slider')
                                            ->helperText('Toggle to display or hide the statistics section on the homepage.')
                                            ->default(true),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('stats_section_kicker')
                                                    ->label('Section Subtitle / Kicker')
                                                    ->placeholder('e.g. Statistics')
                                                    ->default('Statistics'),

                                                TextInput::make('stats_section_title')
                                                    ->label('Section Title')
                                                    ->placeholder('e.g. Some Statistics About MFF')
                                                    ->default('Some Statistics About MFF'),
                                            ]),

                                        Textarea::make('stats_section_description')
                                            ->label('Section Description (Optional)')
                                            ->placeholder('Optional short subtitle text displayed under the section title...')
                                            ->rows(2),

                                        Repeater::make('stats')
                                            ->label('Statistics Cards')
                                            ->addActionLabel('Add Statistic Card')
                                            ->reorderableWithButtons()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => ($state['label'] ?? null) ? ($state['value'] ?? '').' — '.($state['label'] ?? '') : 'New Statistic Card')
                                            ->schema([
                                                Grid::make(3)
                                                    ->schema([
                                                        TextInput::make('value')
                                                            ->label('Counter Value')
                                                            ->placeholder('e.g. 30 +, 900 +, 40+, 700+')
                                                            ->required()
                                                            ->helperText('Number animates starting from 0 on website load.'),

                                                        TextInput::make('label')
                                                            ->label('Card Label / Title')
                                                            ->placeholder('e.g. Classrooms, Alumni, Teachers, Students')
                                                            ->required(),

                                                        Select::make('icon')
                                                            ->label('Card Icon')
                                                            ->options([
                                                                'building' => 'Building / Classrooms (School)',
                                                                'graduation-cap' => 'Graduation Cap / Alumni',
                                                                'teachers' => 'Teachers / Educators Group',
                                                                'students' => 'Students / Youth (Two People)',
                                                                'book-open' => 'Open Book (Education)',
                                                                'academic-cap' => 'Academic Cap',
                                                                'award' => 'Award / Medal',
                                                                'heart' => 'Heart / Special Needs Care',
                                                                'users' => 'Users / Community Group',
                                                                'globe' => 'Globe / Regional Outreach',
                                                                'trophy' => 'Trophy / Excellence',
                                                                'smile' => 'Happy Smiles / Wellbeing',
                                                            ])
                                                            ->searchable()
                                                            ->default('building')
                                                            ->required(),
                                                    ]),

                                                Grid::make(3)
                                                    ->schema([
                                                        ColorPicker::make('icon_color')
                                                            ->label('Icon Color')
                                                            ->default('#EF7F2E')
                                                            ->helperText('Color of the icon inside the circular badge.'),

                                                        ColorPicker::make('card_theme_color')
                                                            ->label('Card Theme / Accent Color')
                                                            ->default('#EF7F2E')
                                                            ->helperText('Card accent color for circle background tint and hover border.'),

                                                        ColorPicker::make('card_bg_color')
                                                            ->label('Card Background Color')
                                                            ->default('#ffffff')
                                                            ->helperText('Card background color (defaults to white).'),
                                                    ]),

                                                Toggle::make('is_active')
                                                    ->label('Active on Website')
                                                    ->default(true),
                                            ])
                                            ->defaultItems(4),
                                    ]),
                            ]),

                        Tab::make('Contact')
                            ->icon(Heroicon::OutlinedPhone)
                            ->schema([
                                Section::make('Contact Details & Location')
                                    ->description('Direct communication lines and headquarters information.')
                                    ->icon(Heroicon::OutlinedPhone)
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('phone')
                                                    ->label('Phone Number(s)')
                                                    ->placeholder('e.g. +92-5811 454966, +92-5811 459892')
                                                    ->helperText('Multiple numbers can be separated by commas or newlines.')
                                                    ->maxLength(150),
                                                TextInput::make('email')
                                                    ->label('Email Address(es)')
                                                    ->placeholder('e.g. ceo@mff.org.pk, hro@mff.org.pk')
                                                    ->helperText('Multiple emails can be separated by commas or newlines.')
                                                    ->maxLength(150),
                                            ]),
                                        Textarea::make('address')
                                            ->label('Address')
                                            ->placeholder('e.g. Mehnaz Fatima Foundation Complex, Near Serena Hotel, Jutial, Gilgit, Pakistan')
                                            ->rows(3),
                                        TextInput::make('office_hours')
                                            ->label('Office Hours')
                                            ->placeholder('e.g. Mon – Fri 8:00 AM – 3:00 PM')
                                            ->maxLength(100),
                                        Textarea::make('map_embed_code')
                                            ->label('Map Embed Code')
                                            ->placeholder('<iframe src="https://www.google.com/maps/embed?..." width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>')
                                            ->rows(4)
                                            ->helperText('Paste the full <iframe> embed code from Google Maps.'),
                                    ]),
                            ]),

                        Tab::make('Social')
                            ->icon(Heroicon::OutlinedShare)
                            ->schema([
                                Section::make('Social Media Profiles')
                                    ->description('Configure external social media links displayed on the website.')
                                    ->icon(Heroicon::OutlinedShare)
                                    ->schema([
                                        Repeater::make('social_links')
                                            ->label('Social Media Profiles & Links')
                                            ->addActionLabel('Add Social Profile')
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => ($state['label'] ?? null) ? $state['label'].' ('.($state['platform'] ?? 'link').')' : null)
                                            ->schema([
                                                Select::make('platform')
                                                    ->label('Platform')
                                                    ->options([
                                                        'facebook' => 'Facebook',
                                                        'instagram' => 'Instagram',
                                                        'linkedin' => 'LinkedIn',
                                                        'youtube' => 'YouTube',
                                                        'twitter' => 'X (formerly Twitter)',
                                                        'whatsapp' => 'WhatsApp',
                                                        'tiktok' => 'TikTok',
                                                        'other' => 'Other / Custom',
                                                    ])
                                                    ->required()
                                                    ->default('facebook'),
                                                TextInput::make('label')
                                                    ->label('Label / Title')
                                                    ->placeholder('e.g. Facebook')
                                                    ->required(),
                                                TextInput::make('url')
                                                    ->label('URL')
                                                    ->placeholder('https://...')
                                                    ->url()
                                                    ->required(),
                                                Toggle::make('is_active')
                                                    ->label('Active on Website')
                                                    ->default(true),
                                            ])
                                            ->columns(4),
                                    ]),
                            ]),

                        Tab::make('Integrations')
                            ->icon(Heroicon::OutlinedPuzzlePiece)
                            ->schema([
                                Section::make('Cloudflare Turnstile')
                                    ->description('Bot prevention and verification for Admin Login (/cms_admin_access/login) and all public forms (Contact, Newsletter, Volunteer, Alumni Registration, Careers & Custom Pages). Automatically skipped on local development.')
                                    ->icon(Heroicon::OutlinedShieldCheck)
                                    ->schema([
                                        Toggle::make('turnstile_enabled')
                                            ->label('Enable Cloudflare Turnstile (Live Site)')
                                            ->helperText('Applies globally to all public forms on your live domain. Automatically skipped on local (APP_ENV=local, localhost, *.test).'),
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('turnstile_site_key')
                                                    ->label('Turnstile Site Key')
                                                    ->placeholder('0x4AAAAAA...')
                                                    ->helperText('Public site key from Cloudflare Turnstile dashboard (make sure your live domain is added in Cloudflare Hostname Management).'),
                                                TextInput::make('turnstile_secret_key')
                                                    ->label('Turnstile Secret Key')
                                                    ->password()
                                                    ->revealable()
                                                    ->placeholder('0x4AAAAAA...')
                                                    ->helperText('Private secret key for server-side response verification.'),
                                            ]),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make($this->getFormActions())
                            ->alignment(Alignment::Start)
                            ->key('form-actions'),
                    ]),
            ]);
    }

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Settings')
                ->icon(Heroicon::OutlinedCheck)
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settings = SiteSetting::current();
        $settings->update($data);

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
