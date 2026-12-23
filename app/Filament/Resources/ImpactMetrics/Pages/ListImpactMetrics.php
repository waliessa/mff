<?php

namespace App\Filament\Resources\ImpactMetrics\Pages;

use App\Filament\Resources\ImpactMetrics\ImpactMetricResource;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class ListImpactMetrics extends ListRecords
{
    protected static string $resource = ImpactMetricResource::class;

    public function getSubheading(): ?Htmlable
    {
        $settings = SiteSetting::current();
        $title = e($settings->impact_title ?: 'Our Impact');
        $paragraph = e($settings->impact_subtitle ?: "For over 15 years, we've been transforming lives through education. Here's the measurable impact we've made in our communities.");

        return new HtmlString(
            '<div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 text-xs text-slate-500 dark:text-slate-400 mt-1">'
            .'<span class="font-semibold text-slate-700 dark:text-slate-200">Title: <em>'.$title.'</em></span>'
            .'<span class="hidden sm:inline">&bull;</span>'
            .'<span class="line-clamp-1 italic">Paragraph: &ldquo;'.$paragraph.'&rdquo;</span>'
            .'</div>'
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('breadcrumb_settings')
                ->label('Breadcrumb Image')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('warning')
                ->modalHeading('Impact Page Breadcrumb Image')
                ->modalDescription('Upload a custom banner image for the Impact page (/impact). Leave empty to use the default breadcrumb image.')
                ->modalSubmitActionLabel('Save Breadcrumb Image')
                ->fillForm(fn (): array => [
                    'impact_hero_bg_image' => SiteSetting::current()->impact_hero_bg_image,
                ])
                ->form([
                    FileUpload::make('impact_hero_bg_image')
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
                        ->maxSize(20480)
                        ->helperText('Recommended size: 1920 × 500 px (landscape banner). If left empty, the default breadcrumb image is displayed.'),
                ])
                ->action(function (array $data): void {
                    $image = $data['impact_hero_bg_image'] ?? null;

                    if (is_array($image)) {
                        $image = array_values($image)[0] ?? null;
                    }

                    SiteSetting::current()->update([
                        'impact_hero_bg_image' => $image ?: null,
                    ]);

                    Notification::make()
                        ->title('Impact breadcrumb image updated successfully')
                        ->success()
                        ->send();
                }),

            Action::make('configure_section')
                ->label('Section Title & Paragraph')
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('gray')
                ->modalHeading('Configure "Our Impact" Section')
                ->modalDescription('Customize the main section title and small introductory/closing paragraphs displayed on the homepage.')
                ->fillForm(fn (): array => [
                    'impact_title' => SiteSetting::current()->impact_title ?? 'Our Impact',
                    'impact_subtitle' => SiteSetting::current()->impact_subtitle ?? "For over 15 years, we've been transforming lives through education. Here's the measurable impact we've made in our communities.",
                    'impact_footer_text' => SiteSetting::current()->impact_footer_text ?? '',
                ])
                ->form([
                    TextInput::make('impact_title')
                        ->label('Section Title')
                        ->placeholder('e.g. Our Impact')
                        ->required()
                        ->maxLength(150),
                    Textarea::make('impact_subtitle')
                        ->label('Small Paragraph / Subtitle')
                        ->placeholder("e.g. For over 15 years, we've been transforming lives through education...")
                        ->rows(3)
                        ->required()
                        ->maxLength(500)
                        ->helperText('This small paragraph appears directly below the title at the top of the impact section.'),
                    Textarea::make('impact_footer_text')
                        ->label('Optional Closing Paragraph / Note')
                        ->placeholder('e.g. Annual clinical and educational impact verified across Gilgit-Baltistan.')
                        ->rows(2)
                        ->maxLength(500)
                        ->helperText('Optional small paragraph displayed at the bottom of the section beneath the cards.'),
                ])
                ->action(function (array $data): void {
                    $setting = SiteSetting::first();
                    if (! $setting) {
                        $setting = new SiteSetting;
                    }
                    $setting->impact_title = $data['impact_title'];
                    $setting->impact_subtitle = $data['impact_subtitle'];
                    $setting->impact_footer_text = $data['impact_footer_text'] ?: null;
                    $setting->save();

                    Notification::make()
                        ->title('Our Impact section updated')
                        ->body('Section title and small paragraph were successfully updated.')
                        ->success()
                        ->send();
                }),
            CreateAction::make()
                ->label('New Impact Metric'),
        ];
    }
}
