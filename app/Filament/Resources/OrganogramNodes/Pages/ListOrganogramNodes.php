<?php

namespace App\Filament\Resources\OrganogramNodes\Pages;

use App\Filament\Resources\OrganogramNodes\OrganogramNodeResource;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListOrganogramNodes extends ListRecords
{
    protected static string $resource = OrganogramNodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('breadcrumb_settings')
                ->label('Breadcrumb Image')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('warning')
                ->modalHeading('Organogram Page Breadcrumb Image')
                ->modalDescription('Upload a custom banner image for the Organogram page (/organogram). Leave empty to use the default breadcrumb image.')
                ->modalSubmitActionLabel('Save Breadcrumb Image')
                ->fillForm(fn (): array => [
                    'organogram_hero_bg_image' => SiteSetting::current()->organogram_hero_bg_image,
                ])
                ->form([
                    FileUpload::make('organogram_hero_bg_image')
                        ->label('Breadcrumb / Hero Background Photo')
                        ->image()
                        ->imageEditor()
                        ->imageEditorAspectRatios([
                            '21:9',
                            '16:9',
                            null,
                        ])
                        ->disk('public')
                        ->directory('organogram/breadcrumbs')
                        ->visibility('public')
                        ->maxSize(20480)
                        ->helperText('Recommended size: 1920 × 500 px (landscape banner). If left empty, the default breadcrumb image is displayed.'),
                ])
                ->action(function (array $data): void {
                    $image = $data['organogram_hero_bg_image'] ?? null;

                    if (is_array($image)) {
                        $image = array_values($image)[0] ?? null;
                    }

                    SiteSetting::current()->update([
                        'organogram_hero_bg_image' => $image ?: null,
                    ]);

                    Notification::make()
                        ->title('Organogram breadcrumb image updated successfully')
                        ->success()
                        ->send();
                }),

            Action::make('team_page_settings')
                ->label('Team Page Settings (Show/Hide Organogram)')
                ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                ->color('gray')
                ->url(url('/cms_admin_access/team-page')),

            CreateAction::make(),
        ];
    }
}
