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
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageThemeOptions extends Page
{
    use InteractsWithFormActions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Theme Options';

    protected static ?string $title = 'Theme Options';

    protected static ?string $slug = 'theme-options';

    protected string $view = 'filament.pages.manage-theme-options';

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
                ->label('Save Theme Options')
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
            ->title('Theme options saved successfully')
            ->success()
            ->send();
    }
}
