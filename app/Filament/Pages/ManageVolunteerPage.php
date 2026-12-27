<?php

namespace App\Filament\Pages;

use App\Models\VolunteerSetting;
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
class ManageVolunteerPage extends Page
{
    use InteractsWithFormActions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = 'Volunteer Section';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Volunteer Page Settings';

    protected static ?string $title = 'Volunteer Page Settings';

    protected static ?string $slug = 'volunteer-page-settings';

    protected string $view = 'filament.pages.manage-volunteer-page';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = VolunteerSetting::current();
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
                Tabs::make('VolunteerPageSections')
                    ->tabs([
                        Tab::make('Hero & Breadcrumb')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                Section::make('Hero Banner & Breadcrumb Header')
                                    ->description('Configure the main header, breadcrumb label, CTA button, and background image.')
                                    ->icon(Heroicon::OutlinedPhoto)
                                    ->schema([
                                        TextInput::make('hero_title')
                                            ->label('Banner Title')
                                            ->placeholder('Make a difference volunteer with us')
                                            ->default('Make a difference volunteer with us')
                                            ->required()
                                            ->columnSpanFull(),

                                        Textarea::make('hero_subtitle')
                                            ->label('Banner Subtitle')
                                            ->placeholder('Join our community of changemakers empowering children and families...')
                                            ->default('Join our community of changemakers empowering children and families in Gilgit-Baltistan through education and inclusive support.')
                                            ->rows(2)
                                            ->columnSpanFull(),

                                        Grid::make(3)
                                            ->schema([
                                                TextInput::make('hero_breadcrumb_label')
                                                    ->label('Breadcrumb Page Label')
                                                    ->placeholder('Volunteer')
                                                    ->default('Volunteer')
                                                    ->helperText('Shown in orange in Home / Get involved / Volunteer.'),

                                                TextInput::make('hero_button_label')
                                                    ->label('Hero Button Label')
                                                    ->placeholder('Become a volunteer')
                                                    ->default('Become a volunteer'),

                                                TextInput::make('hero_button_url')
                                                    ->label('Hero Button Link URL')
                                                    ->placeholder('#apply')
                                                    ->default('#apply'),
                                            ]),

                                        FileUpload::make('hero_bg_image')
                                            ->label('Breadcrumb & Hero Background Image')
                                            ->disk('public')
                                            ->directory('volunteer/hero')
                                            ->image()
                                            ->imageEditor()
                                            ->helperText('Photo behind the hero banner. Default fallback: images/volunteer/volunteer-hero-bg.jpg')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Why Volunteer')
                            ->icon(Heroicon::OutlinedSparkles)
                            ->schema([
                                Section::make('Section 1: Why Volunteer (Purpose & Impact)')
                                    ->description('Configure the main narrative text on the left and the 3 impact cards on the right.')
                                    ->icon(Heroicon::OutlinedSparkles)
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('why_kicker')
                                                    ->label('Section Kicker')
                                                    ->placeholder('PURPOSE & IMPACT')
                                                    ->default('PURPOSE & IMPACT'),

                                                TextInput::make('why_title')
                                                    ->label('Section Title')
                                                    ->placeholder('Why Volunteer (Purpose & Impact)')
                                                    ->default('Why Volunteer (Purpose & Impact)'),
                                            ]),

                                        Textarea::make('why_description')
                                            ->label('Narrative Paragraph')
                                            ->placeholder("At Mehnaz Fatima Foundation, volunteers help children with special needs...\n\nYour time can change lives one lesson, one smile at a time.")
                                            ->rows(4)
                                            ->columnSpanFull(),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('why_button_label')
                                                    ->label('Button Label')
                                                    ->default('Become a volunteer'),

                                                TextInput::make('why_button_url')
                                                    ->label('Button Link URL')
                                                    ->default('#apply'),
                                            ]),

                                        Repeater::make('why_points')
                                            ->label('Impact Cards (Right Column)')
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Card Title')
                                                    ->required(),
                                                Textarea::make('description')
                                                    ->label('Card Description')
                                                    ->rows(2)
                                                    ->required(),
                                                Select::make('color')
                                                    ->label('Accent Color')
                                                    ->options([
                                                        'orange' => 'Orange',
                                                        'green' => 'Green',
                                                    ])
                                                    ->default('orange'),
                                            ])
                                            ->columns(3)
                                            ->collapsible()
                                            ->columnSpanFull(),

                                        Toggle::make('why_is_active')
                                            ->label('Show Section on Volunteer Page')
                                            ->default(true),
                                    ]),
                            ]),

                        Tab::make('How It Works')
                            ->icon(Heroicon::OutlinedClock)
                            ->schema([
                                Section::make('Section 2: How It Works (Process Steps)')
                                    ->description('Configure the step-by-step pathway for new volunteers.')
                                    ->icon(Heroicon::OutlinedClock)
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('process_kicker')
                                                    ->label('Section Kicker')
                                                    ->placeholder('HOW IT WORKS')
                                                    ->default('HOW IT WORKS'),

                                                TextInput::make('process_title')
                                                    ->label('Section Headline')
                                                    ->placeholder('How It Works')
                                                    ->default('How It Works'),
                                            ]),

                                        Textarea::make('process_subtitle')
                                            ->label('Subtitle / Intro (Optional)')
                                            ->rows(2)
                                            ->columnSpanFull(),

                                        FileUpload::make('process_bg_image')
                                            ->label('Section Background Image (Optional)')
                                            ->disk('public')
                                            ->directory('volunteer/process')
                                            ->image()
                                            ->imageEditor()
                                            ->helperText('Optional background photo behind the How It Works section.')
                                            ->columnSpanFull(),

                                        Repeater::make('process_steps')
                                            ->label('Process Steps Timeline')
                                            ->schema([
                                                TextInput::make('step_number')
                                                    ->label('Step Badge')
                                                    ->placeholder('Step 1, Step 2, Step 3')
                                                    ->required(),
                                                TextInput::make('title')
                                                    ->label('Step Title')
                                                    ->placeholder('e.g. Fill the volunteer form')
                                                    ->required(),
                                                Textarea::make('description')
                                                    ->label('Step Description')
                                                    ->rows(2),
                                            ])
                                            ->columns(3)
                                            ->collapsible()
                                            ->columnSpanFull(),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('process_button_label')
                                                    ->label('Button Label')
                                                    ->default('Become a volunteer'),

                                                TextInput::make('process_button_url')
                                                    ->label('Button Link URL')
                                                    ->default('#apply'),
                                            ]),

                                        Toggle::make('process_is_active')
                                            ->label('Show How It Works Section on Volunteer Page')
                                            ->default(true),
                                    ]),
                            ]),

                        Tab::make('Volunteer Roles')
                            ->icon(Heroicon::OutlinedUserGroup)
                            ->schema([
                                Section::make('Section 3: Volunteer Roles / Areas')
                                    ->description('Section headline and direct link to manage individual roles cards.')
                                    ->icon(Heroicon::OutlinedUserGroup)
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('roles_kicker')
                                                    ->label('Section Kicker')
                                                    ->placeholder('ROLES & AREAS')
                                                    ->default('ROLES & AREAS'),

                                                TextInput::make('roles_title')
                                                    ->label('Section Headline')
                                                    ->placeholder('Volunteer Roles / Areas')
                                                    ->default('Volunteer Roles / Areas'),
                                            ]),

                                        Textarea::make('roles_subtitle')
                                            ->label('Section Subtitle')
                                            ->rows(2)
                                            ->columnSpanFull(),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('roles_button_label')
                                                    ->label('Button Label')
                                                    ->default('Become a volunteer'),

                                                TextInput::make('roles_button_url')
                                                    ->label('Button Link URL')
                                                    ->default('#apply'),
                                            ]),

                                        Placeholder::make('roles_management_link')
                                            ->label('Manage Role Cards')
                                            ->content(new HtmlString('<div class="flex items-center justify-between p-3.5 rounded-xl border border-orange-500/20 bg-orange-500/10 text-orange-800 dark:text-orange-300 text-xs sm:text-sm"><span>Create, edit, reorder, and customize individual roles (Classroom support, Rehabilitation Assistance, etc.):</span><a href="/cms_admin_access/volunteer-roles" class="inline-flex items-center px-3.5 py-1.5 rounded-lg font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] transition">Manage Volunteer Roles &rarr;</a></div>'))
                                            ->columnSpanFull(),

                                        Toggle::make('roles_is_active')
                                            ->label('Show Roles Grid on Volunteer Page')
                                            ->default(true),
                                    ]),
                            ]),

                        Tab::make('Requirements & Benefits')
                            ->icon(Heroicon::OutlinedShieldCheck)
                            ->schema([
                                Section::make('Section 4: Requirements & Benefits')
                                    ->description('Configure eligibility requirements and volunteer benefits cards.')
                                    ->icon(Heroicon::OutlinedShieldCheck)
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('req_kicker')
                                                    ->label('Section Kicker')
                                                    ->placeholder('REQUIREMENTS & BENEFITS')
                                                    ->default('REQUIREMENTS & BENEFITS'),

                                                TextInput::make('req_title')
                                                    ->label('Section Headline')
                                                    ->placeholder('Requirements & Benefits')
                                                    ->default('Requirements & Benefits'),
                                            ]),

                                        Grid::make(2)
                                            ->schema([
                                                Section::make('Left Card: Requirements')
                                                    ->schema([
                                                        TextInput::make('requirements_title')
                                                            ->label('Card Heading')
                                                            ->default('Requirements'),

                                                        Repeater::make('requirements_list')
                                                            ->label('Requirements Checklist Items')
                                                            ->simple(
                                                                TextInput::make('item')->required()
                                                            )
                                                            ->default([
                                                                'Interest in education or child development.',
                                                                'Willingness to work with children with special needs.',
                                                                'Minimum 4 hours per week (flexible).',
                                                            ]),
                                                    ]),

                                                Section::make('Right Card: Benefits')
                                                    ->schema([
                                                        TextInput::make('benefits_title')
                                                            ->label('Card Heading')
                                                            ->default('Benefits'),

                                                        Repeater::make('benefits_list')
                                                            ->label('Benefits Checklist Items')
                                                            ->simple(
                                                                TextInput::make('item')->required()
                                                            )
                                                            ->default([
                                                                'Certificate of participation.',
                                                                'Experience in inclusive education.',
                                                                'Chance to make meaningful impact.',
                                                            ]),
                                                    ]),
                                            ]),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('req_button_label')
                                                    ->label('Button Label')
                                                    ->default('Become a volunteer'),

                                                TextInput::make('req_button_url')
                                                    ->label('Button Link URL')
                                                    ->default('#apply'),
                                            ]),

                                        Toggle::make('req_is_active')
                                            ->label('Show Requirements & Benefits Section')
                                            ->default(true),
                                    ]),
                            ]),

                        Tab::make('Cloudflare Turnstile')
                            ->icon(Heroicon::OutlinedLockClosed)
                            ->schema([
                                Section::make('Bot & Spam Protection (Cloudflare Turnstile)')
                                    ->description('Protect the volunteer application modal & form from automated spam bots using Cloudflare Turnstile CAPTCHA.')
                                    ->icon(Heroicon::OutlinedLockClosed)
                                    ->schema([
                                        Toggle::make('turnstile_enabled')
                                            ->label('Enable Turnstile on Volunteer Application Form')
                                            ->helperText('When enabled, applicants must verify the Cloudflare security widget before submitting.')
                                            ->default(false),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('turnstile_site_key')
                                                    ->label('Custom Turnstile Site Key')
                                                    ->placeholder('0x4AAAAAA...')
                                                    ->helperText('Optional. Leave blank to automatically inherit the global key configured in Website Settings.'),

                                                TextInput::make('turnstile_secret_key')
                                                    ->label('Custom Turnstile Secret Key')
                                                    ->password()
                                                    ->revealable()
                                                    ->placeholder('0x4AAAAAA...')
                                                    ->helperText('Optional. Leave blank to automatically inherit the global secret configured in Website Settings.'),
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
                ->label('Save Volunteer Settings')
                ->icon(Heroicon::OutlinedCheck)
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settings = VolunteerSetting::current();
        $settings->update($data);

        Notification::make()
            ->title('Volunteer page settings saved successfully')
            ->success()
            ->send();
    }
}
