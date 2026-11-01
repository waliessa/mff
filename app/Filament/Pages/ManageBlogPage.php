<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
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
class ManageBlogPage extends Page
{
    use InteractsWithFormActions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Posts';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Blog Page Settings';

    protected static ?string $title = 'Blog & Articles Page Settings';

    protected static ?string $slug = 'blog-page-settings';

    protected string $view = 'filament.pages.manage-blog-page';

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
                Section::make('Hero & Breadcrumb Banner')
                    ->description('Customize the Blogs & Articles hero title, subtitle, and breadcrumb banner background photo.')
                    ->icon(Heroicon::OutlinedPhoto)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('blog_hero_title')
                                    ->label('Hero Title')
                                    ->placeholder('e.g. Our Blogs & Articles')
                                    ->default('Our Blogs & Articles')
                                    ->maxLength(150),

                                FileUpload::make('blog_hero_bg_image')
                                    ->label('Breadcrumb / Hero Background Photo')
                                    ->image()
                                    ->imageEditor()
                                    ->imageEditorAspectRatios([
                                        '21:9',
                                        '16:9',
                                        null,
                                    ])
                                    ->disk('public')
                                    ->directory('settings')
                                    ->visibility('public')
                                    ->maxSize(10240)
                                    ->helperText(new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">Upload custom panoramic banner photo (21:9 or 16:9 recommended, up to 10MB).</span>')),
                            ]),

                        Textarea::make('blog_hero_subtitle')
                            ->label('Narrative Subtitle')
                            ->placeholder('e.g. Discover inspiring stories, expert insights, and awareness articles...')
                            ->default('Discover inspiring stories, expert insights, and awareness articles that highlight our mission to empower children with special needs and promote inclusive education across communities.')
                            ->rows(3)
                            ->helperText('Displayed beneath the title in the breadcrumb hero banner.'),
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
                ->label('Save Blog Settings')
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
            ->title('Blog page settings saved successfully')
            ->success()
            ->send();
    }
}
