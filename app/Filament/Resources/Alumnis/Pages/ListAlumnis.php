<?php

namespace App\Filament\Resources\Alumnis\Pages;

use App\Filament\Resources\Alumnis\AlumniResource;
use App\Models\AlumniSetting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class ListAlumnis extends ListRecords
{
    protected static string $resource = AlumniResource::class;

    public function getSubheading(): ?Htmlable
    {
        $setting = AlumniSetting::current();
        $title = e($setting->hero_title ?: 'Alumni Stories & Milestones');
        $hasImage = filled($setting->breadcrumb_image) || filled($setting->hero_bg_image);
        $imageStatus = $hasImage ? '<span class="text-emerald-600 font-semibold">Custom Banner Uploaded</span>' : '<span class="text-amber-600 font-medium">Using Default Banner</span>';
        $turnstileStatus = $setting->turnstile_enabled ? '<span class="text-emerald-600 font-semibold">Turnstile Protected</span>' : '<span class="text-slate-400">Turnstile Off</span>';

        return new HtmlString(
            '<div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mt-1">'
            .'<span>Page Title: <strong class="text-slate-700 dark:text-slate-200">'.$title.'</strong></span>'
            .'<span>&bull;</span>'
            .'<span>Breadcrumb Hero: '.$imageStatus.'</span>'
            .'<span>&bull;</span>'
            .'<span>Spam Protection: '.$turnstileStatus.'</span>'
            .'</div>'
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('breadcrumb_settings')
                ->label('Page, Breadcrumb & Turnstile Settings')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('warning')
                ->modalHeading('Alumni Page, Breadcrumb & Registration Settings')
                ->modalDescription('Upload a custom hero/breadcrumb background image, configure Cloudflare Turnstile protection, and customize page texts.')
                ->modalSubmitActionLabel('Save All Settings')
                ->modalWidth('3xl')
                ->fillForm(function (): array {
                    $setting = AlumniSetting::current();

                    return [
                        'breadcrumb_image' => $setting->breadcrumb_image,
                        'registration_breadcrumb_image' => $setting->registration_breadcrumb_image,
                        'hero_title' => $setting->hero_title,
                        'hero_subtitle' => $setting->hero_subtitle,
                        'hero_breadcrumb_label' => $setting->hero_breadcrumb_label ?: 'Alumni',
                        'registration_page_title' => $setting->registration_page_title ?: 'Alumni Registration',
                        'registration_page_subtitle' => $setting->registration_page_subtitle ?: 'Join the Mehnaz Fatima Foundation Alumni Network. Reconnect with fellow graduates, mentor current students, and share your inspiring journey.',
                        'registration_title' => $setting->registration_title ?: 'Are You an MFF Alumnus?',
                        'registration_description' => $setting->registration_description ?: 'Stay connected with your alma mater, share your success story, mentor younger students, or collaborate with our regional initiatives.',
                        'registration_url' => $setting->registration_url ?: '/alumni/register',
                        'registration_button_text' => $setting->registration_button_text ?: 'Register as Alumnus',
                        'turnstile_enabled' => (bool) $setting->turnstile_enabled,
                        'turnstile_site_key' => $setting->turnstile_site_key,
                        'turnstile_secret_key' => $setting->turnstile_secret_key,
                        'is_active' => (bool) $setting->is_active,
                    ];
                })
                ->form([
                    Tabs::make('AlumniSettingsTabs')
                        ->tabs([
                            Tab::make('Breadcrumb & Hero Banner')
                                ->icon(Heroicon::OutlinedPhoto)
                                ->schema([
                                    FileUpload::make('breadcrumb_image')
                                        ->label('Breadcrumb / Hero Background Photo')
                                        ->image()
                                        ->imageEditor()
                                        ->disk('public')
                                        ->directory('settings')
                                        ->visibility('public')
                                        ->helperText('Upload a banner image to be displayed behind the breadcrumb at the top of the Alumni and Registration pages.')
                                        ->columnSpanFull(),

                                    TextInput::make('hero_title')
                                        ->label('Main Page Hero Title')
                                        ->required()
                                        ->maxLength(255)
                                        ->default('Alumni Stories & Milestones'),

                                    TextInput::make('hero_breadcrumb_label')
                                        ->label('Breadcrumb Text')
                                        ->required()
                                        ->maxLength(100)
                                        ->default('Alumni'),

                                    Textarea::make('hero_subtitle')
                                        ->label('Hero Subtitle / Description')
                                        ->rows(2)
                                        ->maxLength(500)
                                        ->columnSpanFull(),

                                    Toggle::make('is_active')
                                        ->label('Alumni Section Enabled Publicly')
                                        ->default(true),
                                ]),

                            Tab::make('Registration Page')
                                ->icon(Heroicon::OutlinedIdentification)
                                ->schema([
                                    FileUpload::make('registration_breadcrumb_image')
                                        ->label('Registration Page Breadcrumb Image (Optional)')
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
                                        ->maxSize(20480)
                                        ->helperText('Optional custom banner specifically for /alumni/register. Leave blank to reuse the main Alumni breadcrumb image.')
                                        ->columnSpanFull(),

                                    TextInput::make('registration_page_title')
                                        ->label('Registration Page Heading')
                                        ->required()
                                        ->default('Alumni Registration')
                                        ->maxLength(255),

                                    TextInput::make('registration_button_text')
                                        ->label('CTA Button Text')
                                        ->default('Register as Alumnus')
                                        ->maxLength(100),

                                    Textarea::make('registration_page_subtitle')
                                        ->label('Registration Page Subtitle')
                                        ->rows(2)
                                        ->maxLength(500)
                                        ->columnSpanFull(),

                                    TextInput::make('registration_title')
                                        ->label('Homepage / Directory Callout Title')
                                        ->default('Are You an MFF Alumnus?')
                                        ->maxLength(255),

                                    TextInput::make('registration_url')
                                        ->label('Registration Link URL')
                                        ->default('/alumni/register')
                                        ->helperText('Defaults to the dedicated registration page /alumni/register.')
                                        ->maxLength(255),

                                    Textarea::make('registration_description')
                                        ->label('Callout Description')
                                        ->rows(2)
                                        ->maxLength(500)
                                        ->columnSpanFull(),
                                ]),

                            Tab::make('Cloudflare Turnstile')
                                ->icon(Heroicon::OutlinedShieldCheck)
                                ->schema([
                                    Toggle::make('turnstile_enabled')
                                        ->label('Enable Cloudflare Turnstile on Alumni Registration Form')
                                        ->helperText('Protects the public alumni registration form from spam bots and automated abuse.')
                                        ->default(false),

                                    Section::make('Turnstile API Credentials')
                                        ->description('Leave blank to automatically inherit keys configured in Website Settings.')
                                        ->schema([
                                            TextInput::make('turnstile_site_key')
                                                ->label('Custom Site Key')
                                                ->placeholder('0x4AAAAAA...')
                                                ->maxLength(255),

                                            TextInput::make('turnstile_secret_key')
                                                ->label('Custom Secret Key')
                                                ->placeholder('0x4AAAAAA...')
                                                ->password()
                                                ->revealable()
                                                ->maxLength(255),
                                        ]),
                                ]),
                        ])->columnSpanFull(),
                ])
                ->action(function (array $data): void {
                    $setting = AlumniSetting::current();

                    foreach (['breadcrumb_image', 'registration_breadcrumb_image'] as $imageField) {
                        if (array_key_exists($imageField, $data) && is_array($data[$imageField])) {
                            $data[$imageField] = array_values($data[$imageField])[0] ?? null;
                        }
                    }

                    $setting->update($data);

                    Notification::make()
                        ->title('Settings Saved')
                        ->body('Alumni page, breadcrumb image, and Turnstile settings have been updated.')
                        ->success()
                        ->send();
                }),

            Action::make('view_public')
                ->label('View Alumni Page')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(url('/alumni'), shouldOpenInNewTab: true),

            Action::make('view_registration')
                ->label('View Registration Page')
                ->icon(Heroicon::OutlinedIdentification)
                ->color('gray')
                ->url(url('/alumni/register'), shouldOpenInNewTab: true),

            CreateAction::make()
                ->label('Add Alumni Story'),
        ];
    }
}
