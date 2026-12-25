<?php

namespace App\Filament\Resources\Downloads\Pages;

use App\Filament\Resources\Downloads\DownloadResource;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListDownloads extends ListRecords
{
    protected static string $resource = DownloadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('breadcrumb_settings')
                ->label('Breadcrumb Image')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('warning')
                ->modalHeading('Downloads Page Breadcrumb Image')
                ->modalDescription('Upload a custom banner image for the Downloads page (/downloads). Leave empty to use the default breadcrumb image.')
                ->modalSubmitActionLabel('Save Breadcrumb Image')
                ->fillForm(fn (): array => [
                    'downloads_hero_bg_image' => SiteSetting::current()->downloads_hero_bg_image,
                ])
                ->form([
                    FileUpload::make('downloads_hero_bg_image')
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
                    $image = $data['downloads_hero_bg_image'] ?? null;

                    if (is_array($image)) {
                        $image = array_values($image)[0] ?? null;
                    }

                    SiteSetting::current()->update([
                        'downloads_hero_bg_image' => $image ?: null,
                    ]);

                    Notification::make()
                        ->title('Downloads breadcrumb image updated successfully')
                        ->success()
                        ->send();
                }),

            CreateAction::make(),
        ];
    }
}
