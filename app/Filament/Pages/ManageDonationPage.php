<?php

namespace App\Filament\Pages;

use App\Models\DonationAccount;
use App\Models\DonationSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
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
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageDonationPage extends Page
{
    use InteractsWithFormActions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = 'Donation Section';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Donation Page Settings';

    protected static ?string $title = 'Donation Page Settings';

    protected static ?string $slug = 'donation-page-settings';

    protected string $view = 'filament.pages.manage-donation-page';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = DonationSetting::current();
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
                Tabs::make('DonationPageTabs')
                    ->tabs([
                        // =========================================================================
                        // TAB 1: HERO & BREADCRUMB (Matches top banner on frontend)
                        // =========================================================================
                        Tab::make('Hero & Breadcrumb')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                Section::make('Hero Banner & Breadcrumb Header')
                                    ->description('Configure the top page banner, breadcrumb navigation, and background image.')
                                    ->icon(Heroicon::OutlinedPhoto)
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Donation Page Active')
                                            ->helperText('Enable or temporarily disable the public /donate page.')
                                            ->default(true),

                                        FileUpload::make('breadcrumb_image')
                                            ->label('Breadcrumb / Banner Background Image')
                                            ->helperText('Upload a high-resolution background image (e.g. 1920x600) displayed behind the top breadcrumb header.')
                                            ->disk('public')
                                            ->directory('donations/hero')
                                            ->image()
                                            ->imageEditor()
                                            ->columnSpanFull(),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('hero_breadcrumb_label')
                                                    ->label('Breadcrumb Label')
                                                    ->placeholder('Donate')
                                                    ->default('Donate')
                                                    ->helperText('Shown in navigation path: Home / Get Involved / [Label].'),

                                                TextInput::make('hero_title')
                                                    ->label('Hero Banner Title')
                                                    ->placeholder('Your Giving Makes a Difference.')
                                                    ->default('Your Giving Makes a Difference.')
                                                    ->required(),
                                            ]),

                                        Textarea::make('breadcrumb_detail_text')
                                            ->label('Breadcrumb Detail Text (Optional)')
                                            ->placeholder('e.g. Support inclusive education, special needs rehabilitation, and healthcare for children in Gilgit-Baltistan with Mehnaz Fatima Foundation.')
                                            ->helperText('Detailed subtitle or description displayed directly below the breadcrumb title in the top banner.')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // =========================================================================
                        // TAB 2: MAIN STORY & APPEAL (Matches top heading, narrative & right photo)
                        // =========================================================================
                        Tab::make('Main Story & Appeal')
                            ->icon(Heroicon::OutlinedSparkles)
                            ->schema([
                                Section::make('Mission Narrative & Need Estimate')
                                    ->description('Matches the primary heading and explanation text shown above the donation methods.')
                                    ->icon(Heroicon::OutlinedSparkles)
                                    ->schema([
                                        TextInput::make('intro_heading')
                                            ->label('Section Main Heading')
                                            ->placeholder('Your Giving Makes a Difference.')
                                            ->default('Your Giving Makes a Difference.')
                                            ->required()
                                            ->columnSpanFull(),

                                        Textarea::make('intro_description')
                                            ->label('Mission Narrative & Financial Need Estimate')
                                            ->placeholder('As we are a non-profit organization, all funds are used to improve the organization. We primarily collect funds for poor children, orphans and those with disabilities, in order to provide them with high quality education, rehabilitation services, and fee remission for those who are in need. We estimate our need for 2026-2027 to be 18 M PKR ($65,000) for our Rehabilitation Programme and 9 M PKR ($32,500) for those in need.')
                                            ->rows(5)
                                            ->columnSpanFull(),

                                        TextInput::make('kicker')
                                            ->label('Kicker / Category Tag (Optional)')
                                            ->placeholder('DONATIONS & SUPPORT')
                                            ->default('DONATIONS & SUPPORT'),
                                    ]),

                                Section::make('Featured Impact Photo (Right Column)')
                                    ->description('Upload the photo displayed on the right column of the donation page (Teacher and student with puzzle).')
                                    ->icon(Heroicon::OutlinedCamera)
                                    ->schema([
                                        FileUpload::make('impact_image')
                                            ->label('Right-Column Featured Photograph')
                                            ->helperText('Upload a high-quality photograph showcasing students and teachers (displays on the right of the bank card).')
                                            ->disk('public')
                                            ->directory('donations/impact')
                                            ->image()
                                            ->imageEditor()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // =========================================================================
                        // TAB 3: DONATIONS WITHIN PAKISTAN (Matches Left Column - Bank & QR Code)
                        // =========================================================================
                        Tab::make('Donations within Pakistan')
                            ->icon(Heroicon::OutlinedBuildingLibrary)
                            ->schema([
                                Section::make('Domestic Giving Overview')
                                    ->description('Header and instructions for donors giving from within Pakistan.')
                                    ->icon(Heroicon::OutlinedBuildingLibrary)
                                    ->schema([
                                        TextInput::make('pakistan_heading')
                                            ->label('Section Heading')
                                            ->placeholder('Donations within Pakistan')
                                            ->default('Donations within Pakistan')
                                            ->required(),

                                        Textarea::make('pakistan_description')
                                            ->label('Instructions Note')
                                            ->placeholder('For those in Pakistan, please use the bank information or QR code below to make contributions. You will need to go into your bank app first to scan the code.')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Scan to Donate QR Code (For PC Visitors)')
                                    ->description('Upload account QR code so desktop/PC visitors can scan it directly with their mobile banking apps.')
                                    ->icon(Heroicon::OutlinedQrCode)
                                    ->schema([
                                        FileUpload::make('qr_code_image')
                                            ->label('Account QR Code Image')
                                            ->helperText('Upload the QR Code image (e.g. Scan to Donate box). On PC screens, visitors will point their camera/banking app to scan and transfer instantly.')
                                            ->image()
                                            ->disk('public')
                                            ->directory('donations/qr-codes')
                                            ->imageEditor()
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('MFF Bank Details (Account Coordinates)')
                                    ->description('Account credentials displayed with 1-tap copy buttons on mobile.')
                                    ->icon(Heroicon::OutlinedIdentification)
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('bank_details_heading')
                                                    ->label('Details Heading')
                                                    ->placeholder('MFF Bank Details')
                                                    ->default('MFF Bank Details')
                                                    ->required(),

                                                TextInput::make('bank_name')
                                                    ->label('Bank / Institution Name')
                                                    ->placeholder('Soneri Bank Limited')
                                                    ->default('Soneri Bank Limited')
                                                    ->required(),
                                            ]),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('account_title')
                                                    ->label('Account Title')
                                                    ->placeholder('Mehnaz Fatima Foundation (MFF)')
                                                    ->default('Mehnaz Fatima Foundation (MFF)')
                                                    ->required(),

                                                TextInput::make('iban')
                                                    ->label('IBN No. (24 Characters)')
                                                    ->placeholder('PK79SONE0001020006717811')
                                                    ->default('PK79SONE0001020006717811'),
                                            ]),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('account_number')
                                                    ->label('Account No (Highlighted for Mobile 1-Tap Copy)')
                                                    ->placeholder('20006717811')
                                                    ->default('20006717811')
                                                    ->helperText('Prominently highlighted in orange with a 1-tap "Copy Number" button.')
                                                    ->required(),

                                                TextInput::make('swift_code')
                                                    ->label('Swift No. (SWIFT / BIC Code)')
                                                    ->placeholder('SONEPKKAGLH')
                                                    ->default('SONEPKKAGLH'),
                                            ]),
                                    ]),
                            ]),

                        // =========================================================================
                        // TAB 4: DONATIONS OUTSIDE OF PAKISTAN (Matches Left Column - International)
                        // =========================================================================
                        Tab::make('Donations outside of Pakistan')
                            ->icon(Heroicon::OutlinedGlobeAmericas)
                            ->schema([
                                Section::make('International Giving via Zauqi Trust')
                                    ->description('Options and link for overseas donors contributing outside Pakistan.')
                                    ->icon(Heroicon::OutlinedGlobeAmericas)
                                    ->schema([
                                        TextInput::make('international_heading')
                                            ->label('Section Heading')
                                            ->placeholder('Donations outside of Pakistan')
                                            ->default('Donations outside of Pakistan')
                                            ->required(),

                                        Textarea::make('international_description')
                                            ->label('Instructions Note')
                                            ->placeholder('For those outside Pakistan, donations may be made through the Zauqi Charitable and Educational Trust using the link below.')
                                            ->rows(2)
                                            ->columnSpanFull(),

                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('international_button_label')
                                                    ->label('Action Button Label')
                                                    ->placeholder('Donate via Zauqi Charitable and Educational Trust')
                                                    ->default('Donate via Zauqi Charitable and Educational Trust'),

                                                TextInput::make('international_url')
                                                    ->label('International Donation URL')
                                                    ->url()
                                                    ->placeholder('https://zauqitrust.networkforgood.com')
                                                    ->default('https://zauqitrust.networkforgood.com')
                                                    ->helperText('Donors can click to visit the trust page or tap Copy Link.'),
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
                ->label('Save Donation Settings')
                ->icon(Heroicon::OutlinedCheck)
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settings = DonationSetting::current();
        $settings->update($data);

        // Synchronize primary donation account if present so both backend resources are unified
        $primaryAccount = DonationAccount::where('is_recommended', true)->first() ?: DonationAccount::first();
        if ($primaryAccount) {
            $primaryAccount->update([
                'bank_name' => $data['bank_name'] ?? $primaryAccount->bank_name,
                'account_title' => $data['account_title'] ?? $primaryAccount->account_title,
                'account_number' => $data['account_number'] ?? $primaryAccount->account_number,
                'iban' => $data['iban'] ?? $primaryAccount->iban,
                'swift_code' => $data['swift_code'] ?? $primaryAccount->swift_code,
                'qr_code_image' => $data['qr_code_image'] ?? $primaryAccount->qr_code_image,
            ]);
        } else {
            DonationAccount::create([
                'bank_name' => $data['bank_name'] ?? 'Soneri Bank Limited',
                'account_title' => $data['account_title'] ?? 'Mehnaz Fatima Foundation (MFF)',
                'account_number' => $data['account_number'] ?? '20006717811',
                'iban' => $data['iban'] ?? 'PK79SONE0001020006717811',
                'swift_code' => $data['swift_code'] ?? 'SONEPKKAGLH',
                'qr_code_image' => $data['qr_code_image'] ?? null,
                'category' => 'local_bank',
                'is_recommended' => true,
                'is_active' => true,
            ]);
        }

        Notification::make()
            ->title('Donation page settings saved successfully')
            ->success()
            ->send();
    }
}
