<?php

namespace App\Filament\Pages;

use App\Filament\Resources\TeamCategories\TeamCategoryResource;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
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
use Illuminate\Support\HtmlString;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageTeamPage extends Page
{
    use InteractsWithFormActions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'About Page';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Our Team Page Settings';

    protected static ?string $title = 'Our Team Page Settings';

    protected static ?string $slug = 'team-page';

    protected string $view = 'filament.pages.manage-team-page';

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
                Section::make('Page Sections Visibility')
                    ->description('Control optional sections on the public Our Team page (/our-team). Team sections are driven dynamically by Team Categories.')
                    ->icon(Heroicon::OutlinedEye)
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 2])
                            ->schema([
                                Toggle::make('team_show_organogram')
                                    ->label('Display Organogram Structure Section')
                                    ->helperText('Enable or remove the interactive organizational structure chart on the team page.')
                                    ->default(true),

                                Toggle::make('team_show_annual_reports')
                                    ->label('Display Annual Reports / Governance Table')
                                    ->helperText('Enable or remove the downloadable annual reports and audit table on the team page.')
                                    ->default(true),
                            ]),

                        Placeholder::make('team_categories_link')
                            ->label('Team Categories')
                            ->content(fn (): HtmlString => new HtmlString(
                                '<div class="flex items-center justify-between gap-4 p-3 rounded-xl border border-orange-500/20 bg-orange-500/10 text-orange-800 dark:text-orange-300 text-xs sm:text-sm">'
                                .'<span>Create, edit, reorder, or toggle visibility of team categories and their section subtitles:</span>'
                                .'<a href="'.e(TeamCategoryResource::getUrl('index')).'" class="inline-flex items-center px-3 py-1.5 rounded-lg font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] transition shrink-0">Manage Team Categories &rarr;</a>'
                                .'</div>'
                            )),
                    ]),

                Section::make('Hero & Breadcrumb Banner')
                    ->description('Customize the Team page hero headline and breadcrumb background photo.')
                    ->icon(Heroicon::OutlinedPhoto)
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 2])
                            ->schema([
                                TextInput::make('team_hero_title')
                                    ->label('Page Banner Title')
                                    ->placeholder('e.g. Our team')
                                    ->default('Our team')
                                    ->maxLength(150),

                                FileUpload::make('team_hero_bg_image')
                                    ->label('Breadcrumb / Hero Background Photo')
                                    ->image()
                                    ->disk('public')
                                    ->directory('settings')
                                    ->visibility('public')
                                    ->maxSize(3072)
                                    ->helperText('Recommended size: 1920 × 500 px or 1920 × 600 px (landscape banner, up to 3MB).'),
                            ]),

                        Grid::make(['default' => 1, 'md' => 2])
                            ->schema([
                                TextInput::make('team_hero_subtitle')
                                    ->label('Intro Section Headline')
                                    ->placeholder('e.g. The People Behind MFF')
                                    ->default('The People Behind MFF'),

                                Textarea::make('team_hero_description')
                                    ->label('Intro Narrative Text')
                                    ->placeholder('e.g. Our dedicated team of educators, therapists, and professionals drives...')
                                    ->rows(3),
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
                ->label('Save Team Page Settings')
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
            ->title('Our Team page settings saved successfully')
            ->success()
            ->send();
    }
}
