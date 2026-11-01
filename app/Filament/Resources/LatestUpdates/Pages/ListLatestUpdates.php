<?php

namespace App\Filament\Resources\LatestUpdates\Pages;

use App\Filament\Resources\LatestUpdates\LatestUpdateResource;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class ListLatestUpdates extends ListRecords
{
    protected static string $resource = LatestUpdateResource::class;

    public function getSubheading(): ?Htmlable
    {
        $settings = SiteSetting::current();
        $title = e($settings->updates_title ?: 'Latest Updates & Events');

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
                ->modalHeading('Configure Latest Updates & Events Section')
                ->modalDescription('Manage the headline, descriptive paragraph, and optional gallery button.')
                ->modalWidth(Width::Large)
                ->fillForm(function (): array {
                    $setting = SiteSetting::current();

                    return [
                        'updates_title' => $setting->updates_title ?? 'Latest Updates & Events',
                        'updates_subtitle' => $setting->updates_subtitle ?? 'Stay informed with the latest news, milestones, and upcoming events from Mehnaz Fatima Foundation.',
                        'updates_view_all_label' => $setting->updates_view_all_label ?? 'View All Updates',
                        'updates_view_all_url' => $setting->updates_view_all_url ?? '#',
                    ];
                })
                ->form([
                    Section::make('Section Header')
                        ->schema([
                            TextInput::make('updates_title')
                                ->label('Section Title')
                                ->default('Latest Updates & Events')
                                ->required()
                                ->maxLength(150),
                            Textarea::make('updates_subtitle')
                                ->label('Section Subtitle')
                                ->rows(2)
                                ->maxLength(500),
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('updates_view_all_label')
                                        ->label('View All Button Label')
                                        ->default('View All Updates'),
                                    TextInput::make('updates_view_all_url')
                                        ->label('View All Button URL')
                                        ->default('#'),
                                ]),
                        ]),
                ])
                ->action(function (array $data): void {
                    $setting = SiteSetting::first();
                    if (! $setting) {
                        $setting = new SiteSetting;
                    }

                    $setting->updates_title = $data['updates_title'];
                    $setting->updates_subtitle = $data['updates_subtitle'];
                    $setting->updates_view_all_label = $data['updates_view_all_label'];
                    $setting->updates_view_all_url = $data['updates_view_all_url'];
                    $setting->save();

                    Notification::make()
                        ->title('Latest Updates section updated')
                        ->body('Section header and action link were successfully saved.')
                        ->success()
                        ->send();
                }),
            CreateAction::make()
                ->label('New Update / Event'),
        ];
    }
}
