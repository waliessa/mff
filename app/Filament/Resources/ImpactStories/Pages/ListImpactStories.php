<?php

namespace App\Filament\Resources\ImpactStories\Pages;

use App\Filament\Resources\ImpactStories\ImpactStoryResource;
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

class ListImpactStories extends ListRecords
{
    protected static string $resource = ImpactStoryResource::class;

    public function getSubheading(): ?Htmlable
    {
        $settings = SiteSetting::current();
        $title = e($settings->stories_title ?: 'Stories of Impact');
        $paragraph = e($settings->stories_subtitle ?: 'There are many ways to support our mission and make a meaningful impact in the lives of children in Gilgit-Baltistan. Join us in creating change.');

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
                ->modalHeading('Configure "Stories of Impact" Section')
                ->modalDescription('Customize the section title and the small introductory paragraph displayed above the impact stories on the homepage.')
                ->fillForm(fn (): array => [
                    'stories_title' => SiteSetting::current()->stories_title ?? 'Stories of Impact',
                    'stories_subtitle' => SiteSetting::current()->stories_subtitle ?? 'There are many ways to support our mission and make a meaningful impact in the lives of children in Gilgit-Baltistan. Join us in creating change.',
                ])
                ->form([
                    TextInput::make('stories_title')
                        ->label('Section Title')
                        ->placeholder('e.g. Stories of Impact')
                        ->required()
                        ->maxLength(150),
                    Textarea::make('stories_subtitle')
                        ->label('Small Paragraph / Subtitle')
                        ->placeholder('e.g. There are many ways to support our mission and make a meaningful impact...')
                        ->rows(3)
                        ->required()
                        ->maxLength(500)
                        ->helperText('This small paragraph appears in crisp white text directly beneath the title on the homepage.'),
                ])
                ->action(function (array $data): void {
                    $setting = SiteSetting::first();
                    if (! $setting) {
                        $setting = new SiteSetting;
                    }
                    $setting->stories_title = $data['stories_title'];
                    $setting->stories_subtitle = $data['stories_subtitle'];
                    $setting->save();

                    Notification::make()
                        ->title('Stories of Impact section updated')
                        ->body('Section title and small paragraph were successfully updated.')
                        ->success()
                        ->send();
                }),
            CreateAction::make()
                ->label('New Impact Story'),
        ];
    }
}
