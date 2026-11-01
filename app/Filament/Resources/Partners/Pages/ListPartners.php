<?php

namespace App\Filament\Resources\Partners\Pages;

use App\Filament\Resources\Partners\PartnerResource;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class ListPartners extends ListRecords
{
    protected static string $resource = PartnerResource::class;

    public function getSubheading(): ?Htmlable
    {
        $settings = SiteSetting::current();
        $title = e($settings->partners_title ?: 'Partners & Supporters');

        return new HtmlString(
            '<div class="text-xs text-slate-500 dark:text-slate-400 mt-1">'
            .'<span class="font-semibold text-slate-700 dark:text-slate-200">Section Title: <em>'.$title.'</em></span>'
            .'</div>'
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('configure_section')
                ->label('Section Title & Settings')
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('gray')
                ->modalHeading('Configure Partners & Supporters Section')
                ->modalDescription('Manage the section headline and descriptive subtitle displayed above the logos.')
                ->modalWidth(Width::Large)
                ->fillForm(function (): array {
                    $setting = SiteSetting::current();

                    return [
                        'partners_title' => $setting->partners_title ?? 'Partners & Supporters',
                        'partners_subtitle' => $setting->partners_subtitle ?? "For over 15 years, we've been transforming lives through education. Here's the measurable impact we've made in our communities.",
                        'partners_is_active' => $setting->partners_is_active ?? true,
                    ];
                })
                ->form([
                    Section::make('Section Header')
                        ->schema([
                            TextInput::make('partners_title')
                                ->label('Section Title')
                                ->default('Partners & Supporters')
                                ->required()
                                ->maxLength(150),
                            Textarea::make('partners_subtitle')
                                ->label('Section Subtitle')
                                ->rows(3)
                                ->maxLength(500),
                            Toggle::make('partners_is_active')
                                ->label('Display Section on Homepage')
                                ->default(true),
                        ]),
                ])
                ->action(function (array $data): void {
                    $setting = SiteSetting::first();
                    if (! $setting) {
                        $setting = new SiteSetting;
                    }

                    $setting->partners_title = $data['partners_title'];
                    $setting->partners_subtitle = $data['partners_subtitle'];
                    $setting->partners_is_active = $data['partners_is_active'];
                    $setting->save();

                    Notification::make()
                        ->title('Partners & Supporters section settings saved!')
                        ->success()
                        ->send();
                }),
            CreateAction::make()
                ->label('Add Partner / Supporter')
                ->icon(Heroicon::OutlinedPlus),
        ];
    }
}
