<?php

namespace App\Filament\Resources\InvolvementOpportunities\Pages;

use App\Filament\Resources\InvolvementOpportunities\InvolvementOpportunityResource;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class ListInvolvementOpportunities extends ListRecords
{
    protected static string $resource = InvolvementOpportunityResource::class;

    public function getSubheading(): ?Htmlable
    {
        $settings = SiteSetting::current();
        $title = e($settings->involved_title ?: 'Get Involved');
        $paragraph = e($settings->involved_subtitle ?: 'There are many ways to support our mission and make a meaningful impact in the lives of children in Gilgit-Baltistan. Join us in creating change.');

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
            Action::make('configure_section')
                ->label('Section Title & Paragraph')
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('gray')
                ->modalHeading('Configure "Get Involved" Section')
                ->modalDescription('Customize the section title and the introductory paragraph displayed on the homepage.')
                ->fillForm(fn (): array => [
                    'involved_title' => SiteSetting::current()->involved_title ?? 'Get Involved',
                    'involved_subtitle' => SiteSetting::current()->involved_subtitle ?? 'There are many ways to support our mission and make a meaningful impact in the lives of children in Gilgit-Baltistan. Join us in creating change.',
                ])
                ->form([
                    TextInput::make('involved_title')
                        ->label('Section Title')
                        ->placeholder('e.g. Get Involved')
                        ->required()
                        ->maxLength(150),
                    Textarea::make('involved_subtitle')
                        ->label('Section Paragraph / Subtitle')
                        ->placeholder('e.g. There are many ways to support our mission and make a meaningful impact...')
                        ->rows(3)
                        ->required()
                        ->maxLength(500)
                        ->helperText('This paragraph appears directly beneath the section title on the homepage.'),
                ])
                ->action(function (array $data): void {
                    $setting = SiteSetting::first();
                    if (! $setting) {
                        $setting = new SiteSetting;
                    }
                    $setting->involved_title = $data['involved_title'];
                    $setting->involved_subtitle = $data['involved_subtitle'];
                    $setting->save();

                    Notification::make()
                        ->title('Get Involved section updated')
                        ->body('Section title and paragraph were successfully updated.')
                        ->success()
                        ->send();
                }),
            CreateAction::make()
                ->label('New Involvement Card'),
        ];
    }
}
