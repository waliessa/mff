<?php

namespace App\Filament\Resources\JobListings\Pages;

use App\Filament\Resources\JobListings\JobListingResource;
use App\Models\CareerSetting;
use App\Models\JobListing;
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

class ListJobListings extends ListRecords
{
    protected static string $resource = JobListingResource::class;

    public function getSubheading(): ?Htmlable
    {
        $setting = CareerSetting::current();
        $openCount = JobListing::open()->count();
        $closedCount = JobListing::closedOrArchived()->count();
        $archiveStatus = $setting->show_archived_jobs
            ? '<span class="text-emerald-600 font-semibold">Public Archive Active</span>'
            : '<span class="text-slate-400">Public Archive Hidden</span>';

        return new HtmlString(
            '<div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mt-1">'
            .'<span>Open Vacancies: <strong class="text-emerald-600 font-bold">'.$openCount.'</strong></span>'
            .'<span>&bull;</span>'
            .'<span>Archived/Closed: <strong class="text-slate-700 dark:text-slate-200">'.$closedCount.'</strong></span>'
            .'<span>&bull;</span>'
            .'<span>Archive Display: '.$archiveStatus.'</span>'
            .'</div>'
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('career_settings')
                ->label('Career Page & Archive Settings')
                ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                ->color('warning')
                ->modalHeading('Careers Page, Breadcrumb & Archive Settings')
                ->modalDescription('Upload hero banner, configure post-closing date archive options, and manage spam verification.')
                ->modalSubmitActionLabel('Save Career Settings')
                ->modalWidth('3xl')
                ->fillForm(function (): array {
                    $setting = CareerSetting::current();

                    return [
                        'breadcrumb_image' => $setting->breadcrumb_image,
                        'hero_title' => $setting->hero_title,
                        'hero_subtitle' => $setting->hero_subtitle,
                        'hero_breadcrumb_label' => $setting->hero_breadcrumb_label ?: 'Careers',
                        'hr_email' => $setting->hr_email,
                        'hr_phone' => $setting->hr_phone,
                        'general_instructions' => $setting->general_instructions,
                        'show_archived_jobs' => (bool) $setting->show_archived_jobs,
                        'auto_archive_expired' => (bool) $setting->auto_archive_expired,
                        'turnstile_enabled' => (bool) $setting->turnstile_enabled,
                        'turnstile_site_key' => $setting->turnstile_site_key,
                        'turnstile_secret_key' => $setting->turnstile_secret_key,
                        'is_active' => (bool) $setting->is_active,
                    ];
                })
                ->form([
                    Tabs::make('CareerSettingsTabs')
                        ->tabs([
                            Tab::make('Hero & Breadcrumb')
                                ->icon(Heroicon::OutlinedPhoto)
                                ->schema([
                                    FileUpload::make('breadcrumb_image')
                                        ->label('Breadcrumb / Hero Background Photo')
                                        ->image()
                                        ->imageEditor()
                                        ->disk('public')
                                        ->directory('settings')
                                        ->visibility('public')
                                        ->helperText('Upload a banner image to be displayed at the top of the Careers page behind the breadcrumb.')
                                        ->columnSpanFull(),

                                    TextInput::make('hero_title')
                                        ->label('Hero Page Title')
                                        ->required()
                                        ->maxLength(255)
                                        ->default('Careers & Vacancies at MFF'),

                                    TextInput::make('hero_breadcrumb_label')
                                        ->label('Breadcrumb Text')
                                        ->required()
                                        ->maxLength(100)
                                        ->default('Careers'),

                                    Textarea::make('hero_subtitle')
                                        ->label('Hero Subtitle / Description')
                                        ->rows(2)
                                        ->maxLength(500)
                                        ->columnSpanFull(),

                                    Toggle::make('is_active')
                                        ->label('Careers Section Enabled Publicly')
                                        ->default(true),
                                ]),

                            Tab::make('Archive & HR Guidelines')
                                ->icon(Heroicon::OutlinedArchiveBox)
                                ->schema([
                                    Toggle::make('show_archived_jobs')
                                        ->label('Show Archived / Closed Jobs on Website')
                                        ->helperText('Allows visitors to browse past opportunities after their closing date has passed.')
                                        ->default(true),

                                    Toggle::make('auto_archive_expired')
                                        ->label('Auto-Archive Jobs After Closing Date')
                                        ->helperText('Automatically move listings to the archive tab once the application deadline has expired.')
                                        ->default(true),

                                    TextInput::make('hr_email')
                                        ->label('HR Department Email')
                                        ->email()
                                        ->default('hro@mff.org.pk'),

                                    TextInput::make('hr_phone')
                                        ->label('HR Office Phone')
                                        ->default('+92-5811 454966'),

                                    Textarea::make('general_instructions')
                                        ->label('General Application Guidelines')
                                        ->placeholder('Instructions displayed across all vacancies...')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                ]),

                            Tab::make('Cloudflare Turnstile')
                                ->icon(Heroicon::OutlinedShieldCheck)
                                ->schema([
                                    Toggle::make('turnstile_enabled')
                                        ->label('Enable Turnstile on Online Job Application Form')
                                        ->helperText('Protects the job application form against automated resume spam.')
                                        ->default(false),

                                    Section::make('Turnstile Credentials')
                                        ->description('Leave blank to use site-wide credentials.')
                                        ->schema([
                                            TextInput::make('turnstile_site_key')
                                                ->label('Custom Site Key')
                                                ->placeholder('0x4AAAAAA...'),

                                            TextInput::make('turnstile_secret_key')
                                                ->label('Custom Secret Key')
                                                ->placeholder('0x4AAAAAA...')
                                                ->password()
                                                ->revealable(),
                                        ]),
                                ]),
                        ])->columnSpanFull(),
                ])
                ->action(function (array $data): void {
                    $setting = CareerSetting::current();

                    if (array_key_exists('breadcrumb_image', $data)) {
                        if (is_array($data['breadcrumb_image'])) {
                            $data['breadcrumb_image'] = array_values($data['breadcrumb_image'])[0] ?? null;
                        }
                    }

                    $setting->update($data);

                    Notification::make()
                        ->title('Settings Saved')
                        ->body('Careers page, archive options, and breadcrumb image have been updated.')
                        ->success()
                        ->send();
                }),

            Action::make('view_public')
                ->label('View Public Careers')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(url('/careers'), shouldOpenInNewTab: true),

            CreateAction::make()
                ->label('Post New Vacancy'),
        ];
    }
}
