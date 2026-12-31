<?php

namespace App\Filament\Pages;

use App\Models\TrainingSetting;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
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
class ManageTrainingPage extends Page
{
    use HasPageShield;
    use InteractsWithFormActions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartLine;

    protected static string|UnitEnum|null $navigationGroup = 'Trainings Section';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Training Page Settings';

    protected static ?string $title = 'Trainings & Professional Development Settings';

    protected static ?string $slug = 'training-page-settings';

    protected string $view = 'filament.pages.manage-training-page';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = TrainingSetting::current();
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
                Tabs::make('TrainingPageSections')
                    ->tabs([
                        Tab::make('Hero & Intro')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                Section::make('Hero Banner & Breadcrumb')
                                    ->description('Configure the public /trainings hero banner, breadcrumb label, and background image.')
                                    ->icon(Heroicon::OutlinedPhoto)
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Trainings Page Publicly Active')
                                            ->default(true)
                                            ->helperText('Disable to temporarily hide the public /trainings page.')
                                            ->columnSpanFull(),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('hero_kicker')
                                                    ->label('Hero Badge / Kicker')
                                                    ->placeholder('Capacity Building & Growth')
                                                    ->maxLength(150),

                                                TextInput::make('hero_breadcrumb_label')
                                                    ->label('Breadcrumb Label')
                                                    ->placeholder('Trainings & Professional Development')
                                                    ->maxLength(150),
                                            ]),

                                        TextInput::make('hero_title')
                                            ->label('Hero Title')
                                            ->placeholder('Trainings & Professional Development')
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpanFull(),

                                        Textarea::make('hero_subtitle')
                                            ->label('Hero Subtitle')
                                            ->rows(2)
                                            ->maxLength(500)
                                            ->columnSpanFull(),

                                        FileUpload::make('breadcrumb_image')
                                            ->label('Breadcrumb / Hero Background Image')
                                            ->disk('public')
                                            ->directory('trainings/hero')
                                            ->image()
                                            ->imageEditor()
                                            ->imageEditorAspectRatios(['21:9', '16:9', null])
                                            ->maxSize(10240)
                                            ->helperText('Optional panoramic banner photo (recommended 1920 × 500 px). Default fallback: public/images/default-breadcrum.jpg')
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Introduction Narrative & Highlights')
                                    ->description('Opening philosophy section at the top of the Trainings page.')
                                    ->icon(Heroicon::OutlinedSparkles)
                                    ->schema([
                                        Toggle::make('intro_is_active')
                                            ->label('Show Introduction Section')
                                            ->default(true),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('intro_kicker')
                                                    ->label('Section Kicker')
                                                    ->placeholder('CONTINUOUS LEARNING'),

                                                TextInput::make('intro_title')
                                                    ->label('Section Heading')
                                                    ->placeholder('Learning Is Not Only For Children'),
                                            ]),

                                        Textarea::make('intro_description')
                                            ->label('Introductory Paragraph')
                                            ->rows(4)
                                            ->columnSpanFull(),

                                        Repeater::make('intro_highlights')
                                            ->label('Key Stat Callouts')
                                            ->schema([
                                                TextInput::make('value')
                                                    ->label('Headline / Metric')
                                                    ->placeholder('e.g. 22+ Staff')
                                                    ->required(),
                                                TextInput::make('label')
                                                    ->label('Subtitle / Context')
                                                    ->placeholder('e.g. Trained down-country by 2007')
                                                    ->required(),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithButtons()
                                            ->collapsible()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Recent & Online')
                            ->icon(Heroicon::OutlinedPresentationChartLine)
                            ->schema([
                                Section::make('Section 1: Recent Sessions at MFF')
                                    ->description('Configure headings for on-campus sessions (Led by MFF Team & With Guest Experts and Partners).')
                                    ->icon(Heroicon::OutlinedUserGroup)
                                    ->schema([
                                        Toggle::make('recent_section_is_active')
                                            ->label('Show Recent Sessions Section')
                                            ->default(true),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('recent_section_kicker')
                                                    ->label('Section Kicker')
                                                    ->placeholder('01 • ON CAMPUS & PARTNERSHIPS'),

                                                TextInput::make('recent_section_title')
                                                    ->label('Section Title')
                                                    ->placeholder('Recent Sessions at MFF'),
                                            ]),

                                        Textarea::make('recent_section_subtitle')
                                            ->label('Section Subtitle')
                                            ->rows(2)
                                            ->columnSpanFull(),

                                        Placeholder::make('manage_trainings_link')
                                            ->label('Manage Individual Sessions & Programmes')
                                            ->content(new HtmlString('<div class="flex items-center justify-between gap-3 p-3.5 rounded-xl border border-orange-500/20 bg-orange-500/10 text-orange-800 dark:text-orange-300 text-xs sm:text-sm"><span>Add, edit, and reorder Recent Sessions, Long Programmes, ISOI Internships, and Online Trainings:</span><a href="/cms_admin_access/trainings" class="inline-flex items-center px-3.5 py-1.5 rounded-lg font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] transition shrink-0">Manage Trainings &rarr;</a></div>'))
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Section 5: Online Trainings & Sessions')
                                    ->description('Configure the Online Trainings & Sessions heading and fallback notice when no sessions are published yet.')
                                    ->icon(Heroicon::OutlinedGlobeAlt)
                                    ->schema([
                                        Toggle::make('online_section_is_active')
                                            ->label('Show Online Trainings Section')
                                            ->default(true),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('online_section_kicker')
                                                    ->label('Section Kicker')
                                                    ->placeholder('05 • VIRTUAL LEARNING'),

                                                TextInput::make('online_section_title')
                                                    ->label('Section Title')
                                                    ->placeholder('Online Trainings & Sessions'),
                                            ]),

                                        Textarea::make('online_section_subtitle')
                                            ->label('Section Subtitle')
                                            ->rows(2)
                                            ->columnSpanFull(),

                                        TextInput::make('online_empty_message')
                                            ->label('Empty State Message (When No Online Sessions Added Yet)')
                                            ->placeholder('Details to be added.')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Outside Gilgit & ISOI')
                            ->icon(Heroicon::OutlinedBuildingLibrary)
                            ->schema([
                                Section::make('Section 2: Training Outside Gilgit (Past Years)')
                                    ->description('Historical narrative, summary bullet highlights, and heading for the 9–12 month long training programmes table.')
                                    ->icon(Heroicon::OutlinedBuildingLibrary)
                                    ->schema([
                                        Toggle::make('outside_section_is_active')
                                            ->label('Show Training Outside Gilgit Section')
                                            ->default(true),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('outside_section_kicker')
                                                    ->label('Section Kicker')
                                                    ->placeholder('02 • NATIONAL INSTITUTIONS'),

                                                TextInput::make('outside_section_title')
                                                    ->label('Section Title')
                                                    ->placeholder('Training Outside Gilgit (Past Years)'),
                                            ]),

                                        Textarea::make('outside_section_description')
                                            ->label('Historical Narrative')
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        Repeater::make('outside_highlights')
                                            ->label('Summary Breakdown Highlights')
                                            ->schema([
                                                TextInput::make('label')
                                                    ->label('Category / Institution')
                                                    ->placeholder('e.g. Montessori, Aga Khan University')
                                                    ->required(),
                                                TextInput::make('details')
                                                    ->label('Details / Count')
                                                    ->placeholder('e.g. Long courses (8) and short courses (5)')
                                                    ->required(),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithButtons()
                                            ->collapsible()
                                            ->columnSpanFull(),

                                        TextInput::make('long_programmes_title')
                                            ->label('Long Training Programmes Table Heading')
                                            ->placeholder('Long training programmes (usually 9 to 12 months)')
                                            ->columnSpanFull(),
                                    ]),

                                Section::make("Section 3: Teachers' Experiences: Internships at ISOI")
                                    ->description('Section heading and introduction for teacher internship stories at the International School of Islamabad.')
                                    ->icon(Heroicon::OutlinedAcademicCap)
                                    ->schema([
                                        Toggle::make('internships_section_is_active')
                                            ->label('Show ISOI Internships Section')
                                            ->default(true),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('internships_section_kicker')
                                                    ->label('Section Kicker')
                                                    ->placeholder('03 • TEACHER INTERNSHIPS'),

                                                TextInput::make('internships_section_title')
                                                    ->label('Section Title')
                                                    ->placeholder("Teachers' Experiences: Internships at ISOI"),
                                            ]),

                                        Textarea::make('internships_section_description')
                                            ->label('Section Introduction')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Early Gilgit Workshops')
                            ->icon(Heroicon::OutlinedClock)
                            ->schema([
                                Section::make('Section 4: Early Training and Workshops in Gilgit')
                                    ->description('Early foundational training highlights and the Montessori Methodology workshops led by MFM staff.')
                                    ->icon(Heroicon::OutlinedClock)
                                    ->schema([
                                        Toggle::make('early_section_is_active')
                                            ->label('Show Early Training & Workshops Section')
                                            ->default(true),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('early_section_kicker')
                                                    ->label('Section Kicker')
                                                    ->placeholder('04 • LOCAL FOUNDATIONS'),

                                                TextInput::make('early_section_title')
                                                    ->label('Section Title')
                                                    ->placeholder('Early Training and Workshops in Gilgit'),
                                            ]),

                                        Repeater::make('early_highlights')
                                            ->label('Early Local Training Milestones')
                                            ->schema([
                                                Textarea::make('text')
                                                    ->label('Milestone Details')
                                                    ->rows(2)
                                                    ->required(),
                                            ])
                                            ->reorderableWithButtons()
                                            ->collapsible()
                                            ->columnSpanFull(),

                                        TextInput::make('mfm_workshops_title')
                                            ->label('MFM Staff Workshops Heading')
                                            ->placeholder('Workshops by MFM staff for teachers and mothers: Montessori Methodology')
                                            ->columnSpanFull(),

                                        Textarea::make('mfm_workshops_facilitators')
                                            ->label('Facilitators (Both Batches)')
                                            ->rows(2)
                                            ->columnSpanFull(),

                                        Repeater::make('mfm_workshops_batches')
                                            ->label('Workshop Batches & Attendees')
                                            ->schema([
                                                TextInput::make('period')
                                                    ->label('Batch Period')
                                                    ->placeholder('e.g. March to June 2009')
                                                    ->required(),
                                                Textarea::make('attendees')
                                                    ->label('Attended By')
                                                    ->rows(2)
                                                    ->required(),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithButtons()
                                            ->collapsible()
                                            ->columnSpanFull(),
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
                ->label('Save Training Page Settings')
                ->icon(Heroicon::OutlinedCheck)
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        if (array_key_exists('breadcrumb_image', $data) && is_array($data['breadcrumb_image'])) {
            $data['breadcrumb_image'] = array_values($data['breadcrumb_image'])[0] ?? null;
        }

        $settings = TrainingSetting::current();
        $settings->update($data);

        Notification::make()
            ->title('Training page settings saved successfully')
            ->success()
            ->send();
    }
}
