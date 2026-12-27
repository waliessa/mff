<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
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
class ManageAboutPage extends Page
{
    use InteractsWithFormActions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInformationCircle;

    protected static string|UnitEnum|null $navigationGroup = 'About Page';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'About Page Settings';

    protected static ?string $title = 'About Page Settings';

    protected static ?string $slug = 'about-page';

    protected string $view = 'filament.pages.manage-about-page';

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
                Tabs::make('AboutPageSections')
                    ->tabs([
                        Tab::make('Hero & Breadcrumb')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                Section::make('Hero Banner & Breadcrumb')
                                    ->description('Configure the main header, breadcrumb label, and background image.')
                                    ->icon(Heroicon::OutlinedPhoto)
                                    ->schema([
                                        TextInput::make('about_hero_title')
                                            ->label('Banner Title')
                                            ->placeholder('Shaping the Future of Young Minds')
                                            ->columnSpanFull(),

                                        Textarea::make('about_hero_subtitle')
                                            ->label('Banner Subtitle')
                                            ->placeholder('Nurturing inclusive education, therapeutic rehabilitation...')
                                            ->rows(2)
                                            ->columnSpanFull(),

                                        TextInput::make('about_hero_breadcrumb_label')
                                            ->label('Breadcrumb Current Page Label')
                                            ->placeholder('Introduction')
                                            ->helperText('Shown in orange next to Home.'),

                                        FileUpload::make('about_hero_bg_image')
                                            ->label('Breadcrumb & Hero Background Image')
                                            ->disk('public')
                                            ->directory('about/hero')
                                            ->image()
                                            ->imageEditor()
                                            ->helperText('Dark or ambient photo. Default fallback: images/about/about-hero-bg.png')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('Introduction')
                            ->icon(Heroicon::OutlinedUserGroup)
                            ->schema([
                                Section::make('Section 1: Introduction')
                                    ->description('Configure the overview headline, narrative paragraphs, stat badges, and featured classroom image.')
                                    ->icon(Heroicon::OutlinedUserGroup)
                                    ->schema([
                                        TextInput::make('about_intro_kicker')
                                            ->label('Section Kicker')
                                            ->placeholder('INTRODUCTION'),

                                        TextInput::make('about_intro_title')
                                            ->label('Section Title')
                                            ->placeholder('About Mehnaz Fatima Foundation (MFF)'),

                                        Textarea::make('about_intro_paragraph_1')
                                            ->label('First Narrative Paragraph')
                                            ->placeholder('Mehnaz Fatima Foundation (MFF) is a not-for-profit organization...')
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        Textarea::make('about_intro_paragraph_2')
                                            ->label('Second Narrative Paragraph')
                                            ->placeholder('Since 1998, MFF has worked tirelessly...')
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        Grid::make(3)
                                            ->schema([
                                                Grid::make(1)
                                                    ->schema([
                                                        TextInput::make('about_intro_badge_1_value')
                                                            ->label('Stat 1 Headline')
                                                            ->placeholder('Over 25 years'),
                                                        TextInput::make('about_intro_badge_1_label')
                                                            ->label('Stat 1 Subtitle')
                                                            ->placeholder('of continuous impact'),
                                                    ]),

                                                Grid::make(1)
                                                    ->schema([
                                                        TextInput::make('about_intro_badge_2_value')
                                                            ->label('Stat 2 Headline')
                                                            ->placeholder('750+ Educated'),
                                                        TextInput::make('about_intro_badge_2_label')
                                                            ->label('Stat 2 Subtitle')
                                                            ->placeholder('students empowered'),
                                                    ]),

                                                Grid::make(1)
                                                    ->schema([
                                                        TextInput::make('about_intro_badge_3_value')
                                                            ->label('Stat 3 Headline')
                                                            ->placeholder('State-of-the-Art'),
                                                        TextInput::make('about_intro_badge_3_label')
                                                            ->label('Stat 3 Subtitle')
                                                            ->placeholder('Rehabilitation Centre'),
                                                    ]),
                                            ]),

                                        FileUpload::make('about_intro_image')
                                            ->label('Featured Classroom / Student Image')
                                            ->disk('public')
                                            ->directory('about/intro')
                                            ->image()
                                            ->imageEditor()
                                            ->helperText('Default fallback: images/about/about-intro-classroom.png'),

                                        TextInput::make('about_intro_image_badge')
                                            ->label('Floating Image Badge')
                                            ->placeholder('Registered Non-Profit • SECP Sec. 42'),

                                        Toggle::make('about_intro_is_active')
                                            ->label('Show Introduction Section on About Page')
                                            ->default(true)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('Our Story / Journey')
                            ->icon(Heroicon::OutlinedSparkles)
                            ->schema([
                                Section::make('Section 2: Our Story / Journey')
                                    ->description('Configure the journey headline, historical photo, and milestone era cards.')
                                    ->icon(Heroicon::OutlinedSparkles)
                                    ->schema([
                                        TextInput::make('about_story_kicker')
                                            ->label('Section Kicker')
                                            ->placeholder('OUR STORY / JOURNEY'),

                                        TextInput::make('about_story_title')
                                            ->label('Section Title')
                                            ->placeholder('From a Small Montessori to a Regional Movement'),

                                        FileUpload::make('about_story_image')
                                            ->label('Historical Framed Image')
                                            ->disk('public')
                                            ->directory('about/story')
                                            ->image()
                                            ->imageEditor()
                                            ->helperText('Default fallback: images/about/about-story-history.png'),

                                        TextInput::make('about_story_image_badge')
                                            ->label('Floating Image Badge')
                                            ->placeholder('Est. 1998 • Gilgit, Gilgit-Baltistan'),

                                        Repeater::make('about_story_milestones')
                                            ->label('Journey Milestones List')
                                            ->schema([
                                                TextInput::make('era')
                                                    ->label('Era / Year')
                                                    ->placeholder('e.g. 1998, 2000s, 2010–17, 2017, Today')
                                                    ->required(),

                                                TextInput::make('bold_text')
                                                    ->label('Bold Heading')
                                                    ->placeholder('e.g. Founded as Mehnaz Fatima Educational & Welfare Organization (MFEWO)')
                                                    ->required(),

                                                Textarea::make('description')
                                                    ->label('Description')
                                                    ->placeholder('— launched the first Montessori-based Early Childhood Development (ECD) program in Gilgit.')
                                                    ->rows(2)
                                                    ->required(),

                                                Select::make('color')
                                                    ->label('Badge Accent Color')
                                                    ->options([
                                                        'orange' => 'Orange',
                                                        'green' => 'Green',
                                                    ])
                                                    ->default('orange'),
                                            ])
                                            ->columns(2)
                                            ->collapsible()
                                            ->columnSpanFull(),

                                        Toggle::make('about_story_is_active')
                                            ->label('Show Our Story / Journey Section on About Page')
                                            ->default(true)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('Section Headings & Visibility')
                            ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                            ->schema([
                                Section::make("History Timeline Section (OUR HISTORY / Here's our story)")
                                    ->description('Configure titles and visibility for the milestone history interactive stepper.')
                                    ->icon(Heroicon::OutlinedClock)
                                    ->schema([
                                        TextInput::make('about_history_kicker')
                                            ->label('Section Kicker')
                                            ->placeholder('OUR HISTORY'),
                                        TextInput::make('about_history_title')
                                            ->label('Section Headline')
                                            ->placeholder("Here's our story"),
                                        Textarea::make('about_history_subtitle')
                                            ->label('Section Subtitle')
                                            ->placeholder('Interactive journey from modest beginnings...')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Toggle::make('about_history_is_active')
                                            ->label('Show Interactive History Stepper on About Page')
                                            ->default(true),
                                        Placeholder::make('history_milestones_link')
                                            ->label('Manage Milestones')
                                            ->content(new HtmlString('<div class="flex items-center justify-between p-3 rounded-xl border border-orange-500/20 bg-orange-500/10 text-orange-800 dark:text-orange-300 text-xs sm:text-sm"><span>Create, edit, and reorder milestone cards for the interactive timeline:</span><a href="/cms_admin_access/history-milestones" class="inline-flex items-center px-3 py-1.5 rounded-lg font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] transition">Manage Milestones &rarr;</a></div>'))
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),

                                Section::make('Vision, Mission & Core Values Section')
                                    ->description('Configure titles and visibility for the Vision, Mission, and Core Values cards.')
                                    ->icon(Heroicon::OutlinedHeart)
                                    ->schema([
                                        TextInput::make('about_values_kicker')
                                            ->label('Section Kicker')
                                            ->placeholder('Vision, Mission & Core Value'),
                                        TextInput::make('about_values_title')
                                            ->label('Section Headline')
                                            ->placeholder('Guiding Principles Behind Every Smile'),
                                        Textarea::make('about_values_subtitle')
                                            ->label('Section Subtitle')
                                            ->placeholder('Rooted in equity, dignity, and sustainable transformation...')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Toggle::make('about_values_is_active')
                                            ->label('Show Vision, Mission & Values Section on About Page')
                                            ->default(true),
                                        Placeholder::make('about_pillars_link')
                                            ->label('Manage Pillars')
                                            ->content(new HtmlString('<div class="flex items-center justify-between p-3 rounded-xl border border-emerald-500/20 bg-emerald-500/10 text-emerald-800 dark:text-emerald-300 text-xs sm:text-sm"><span>Create, edit, and reorder Vision, Mission, and Core Values cards:</span><a href="/cms_admin_access/about-pillars" class="inline-flex items-center px-3 py-1.5 rounded-lg font-bold text-white bg-[#2AAC59] hover:bg-[#23924b] transition">Manage Pillars &rarr;</a></div>'))
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),

                                Section::make('Achievements & Accreditations Section')
                                    ->description('Configure titles and visibility for official affiliations and accreditation badges.')
                                    ->icon(Heroicon::OutlinedShieldCheck)
                                    ->schema([
                                        TextInput::make('about_accreditations_kicker')
                                            ->label('Section Kicker')
                                            ->placeholder('OUR ACHIEVEMENTS & ACCREDITATIONS'),
                                        TextInput::make('about_accreditations_title')
                                            ->label('Section Headline')
                                            ->placeholder('Our Achievements & Accreditations'),
                                        Textarea::make('about_accreditations_subtitle')
                                            ->label('Section Subtitle')
                                            ->placeholder('Mehnaz Fatima Foundation is rigorously accredited and endorsed...')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Toggle::make('about_accreditations_is_active')
                                            ->label('Show Accreditations Section on About Page')
                                            ->default(true),
                                        Placeholder::make('accreditations_link')
                                            ->label('Manage Accreditations')
                                            ->content(new HtmlString('<div class="flex items-center justify-between p-3 rounded-xl border border-slate-500/20 bg-slate-500/10 text-slate-800 dark:text-slate-300 text-xs sm:text-sm"><span>Create, edit, and reorder official accreditations (SECP, PCP, EAD, PMA, etc.):</span><a href="/cms_admin_access/accreditations" class="inline-flex items-center px-3 py-1.5 rounded-lg font-bold text-white bg-slate-800 hover:bg-slate-700 transition">Manage Accreditations &rarr;</a></div>'))
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),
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
                ->label('Save About Page Settings')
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
            ->title('About page settings saved successfully')
            ->success()
            ->send();
    }
}
