<?php

namespace App\Filament\Resources\NewsletterSubscribers\Pages;

use App\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class ListNewsletterSubscribers extends ListRecords
{
    protected static string $resource = NewsletterSubscriberResource::class;

    public function getSubheading(): ?Htmlable
    {
        $settings = SiteSetting::current();
        $title = e($settings->newsletter_title ?: 'Stay Updated on Our Impact');
        $turnstile = $settings->turnstile_enabled ? '<span class="text-emerald-600 dark:text-emerald-400 font-semibold">Turnstile Active</span>' : '<span class="text-slate-400">Turnstile Inactive</span>';

        return new HtmlString(
            '<div class="text-xs text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-3">'
            .'<span>Section Title: <strong class="text-slate-700 dark:text-slate-200">'.$title.'</strong></span>'
            .'<span>&bull;</span>'
            .'<span>Spam Protection: '.$turnstile.'</span>'
            .'</div>'
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('configure_section')
                ->label('Section Title & Turnstile Settings')
                ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                ->color('gray')
                ->modalHeading('Configure Newsletter & Spam Protection')
                ->modalDescription('Manage the headline, descriptive paragraph, button label, and Cloudflare Turnstile verification.')
                ->modalWidth(Width::Large)
                ->fillForm(function (): array {
                    $setting = SiteSetting::current();

                    return [
                        'newsletter_title' => $setting->newsletter_title ?? 'Stay Updated on Our Impact',
                        'newsletter_subtitle' => $setting->newsletter_subtitle ?? 'Get the latest news about our programs, success stories, and upcoming events. Join our community of supporters making a difference.',
                        'newsletter_button_label' => $setting->newsletter_button_label ?? 'Subscribe',
                        'newsletter_is_active' => $setting->newsletter_is_active ?? true,
                        'turnstile_enabled' => $setting->turnstile_enabled ?? false,
                        'turnstile_site_key' => $setting->turnstile_site_key ?? '',
                        'turnstile_secret_key' => $setting->turnstile_secret_key ?? '',
                    ];
                })
                ->form([
                    Section::make('Newsletter Content')
                        ->schema([
                            TextInput::make('newsletter_title')
                                ->label('Section Title')
                                ->default('Stay Updated on Our Impact')
                                ->required()
                                ->maxLength(150),
                            Textarea::make('newsletter_subtitle')
                                ->label('Section Subtitle')
                                ->rows(3)
                                ->maxLength(500),
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('newsletter_button_label')
                                        ->label('Button Label')
                                        ->default('Subscribe')
                                        ->maxLength(60),
                                    Toggle::make('newsletter_is_active')
                                        ->label('Display on Homepage')
                                        ->default(true),
                                ]),
                        ]),

                    Section::make('Cloudflare Turnstile (Spam Protection)')
                        ->description('Seamless bot protection for newsletter subscriptions.')
                        ->icon(Heroicon::OutlinedShieldCheck)
                        ->schema([
                            Toggle::make('turnstile_enabled')
                                ->label('Enable Cloudflare Turnstile on Subscription Form')
                                ->helperText('Blocks spam bots from submitting false emails.'),
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('turnstile_site_key')
                                        ->label('Turnstile Site Key')
                                        ->placeholder('0x4AAAAAA...')
                                        ->maxLength(255),
                                    TextInput::make('turnstile_secret_key')
                                        ->label('Turnstile Secret Key')
                                        ->password()
                                        ->revealable()
                                        ->placeholder('0x4AAAAAA...')
                                        ->maxLength(255),
                                ]),
                        ]),
                ])
                ->action(function (array $data): void {
                    $setting = SiteSetting::first();
                    if (! $setting) {
                        $setting = new SiteSetting;
                    }

                    $setting->newsletter_title = $data['newsletter_title'];
                    $setting->newsletter_subtitle = $data['newsletter_subtitle'];
                    $setting->newsletter_button_label = $data['newsletter_button_label'];
                    $setting->newsletter_is_active = $data['newsletter_is_active'];
                    $setting->turnstile_enabled = (bool) ($data['turnstile_enabled'] ?? false);
                    $setting->turnstile_site_key = $data['turnstile_site_key'] ?? null;
                    $setting->turnstile_secret_key = $data['turnstile_secret_key'] ?? null;
                    $setting->save();

                    Notification::make()
                        ->title('Newsletter & Turnstile settings updated successfully!')
                        ->success()
                        ->send();
                }),
        ];
    }
}
