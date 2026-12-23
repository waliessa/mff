<?php

namespace App\Filament\Resources\Messages\Pages;

use App\Filament\Resources\Messages\MessageResource;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListMessages extends ListRecords
{
    protected static string $resource = MessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('breadcrumb_settings')
                ->label('Breadcrumb Image')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('warning')
                ->modalHeading('Messages Page Breadcrumb Image')
                ->modalDescription('Upload a custom banner image for the Messages page and message detail pages. Leave empty to use the default campus banner.')
                ->modalSubmitActionLabel('Save Breadcrumb Image')
                ->fillForm(fn (): array => [
                    'messages_hero_bg_image' => SiteSetting::current()->messages_hero_bg_image,
                ])
                ->form([
                    FileUpload::make('messages_hero_bg_image')
                        ->label('Breadcrumb / Hero Background Photo')
                        ->image()
                        ->imageEditor()
                        ->imageEditorAspectRatios([
                            '21:9',
                            '16:9',
                            null,
                        ])
                        ->disk('public')
                        ->directory('messages/breadcrumbs')
                        ->visibility('public')
                        ->maxSize(20480)
                        ->helperText('Recommended size: 1920 × 500 px (landscape banner). If left empty, the default Messages breadcrumb image is displayed.'),
                ])
                ->action(function (array $data): void {
                    $image = $data['messages_hero_bg_image'] ?? null;

                    if (is_array($image)) {
                        $image = array_values($image)[0] ?? null;
                    }

                    SiteSetting::current()->update([
                        'messages_hero_bg_image' => $image ?: null,
                    ]);

                    Notification::make()
                        ->title('Messages breadcrumb image updated successfully')
                        ->success()
                        ->send();
                }),

            CreateAction::make(),
        ];
    }
}
