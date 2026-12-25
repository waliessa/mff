<?php

namespace App\Filament\Resources\AlumniRegistrations\Pages;

use App\Filament\Resources\AlumniRegistrations\AlumniRegistrationResource;
use App\Models\AlumniSetting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListAlumniRegistrations extends ListRecords
{
    protected static string $resource = AlumniRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('breadcrumb_settings')
                ->label('Breadcrumb Image')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('warning')
                ->modalHeading('Alumni Registration Breadcrumb Image')
                ->modalDescription('Upload a custom banner image for the Alumni Registration page (/alumni/register). Leave empty to inherit the Alumni banner or default breadcrumb image.')
                ->modalSubmitActionLabel('Save Breadcrumb Image')
                ->fillForm(fn (): array => [
                    'registration_breadcrumb_image' => AlumniSetting::current()->registration_breadcrumb_image,
                ])
                ->form([
                    FileUpload::make('registration_breadcrumb_image')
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
                        ->helperText('Recommended size: 1920 × 500 px (landscape banner). Leave empty to inherit the Alumni banner or default breadcrumb image.'),
                ])
                ->action(function (array $data): void {
                    $image = $data['registration_breadcrumb_image'] ?? null;

                    if (is_array($image)) {
                        $image = array_values($image)[0] ?? null;
                    }

                    AlumniSetting::current()->update([
                        'registration_breadcrumb_image' => $image ?: null,
                    ]);

                    Notification::make()
                        ->title('Alumni Registration breadcrumb image updated successfully')
                        ->success()
                        ->send();
                }),

            Action::make('view_registration_page')
                ->label('View Public Registration Page')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(url('/alumni/register'), shouldOpenInNewTab: true),

            Action::make('view_alumni_stories')
                ->label('View Alumni Directory')
                ->icon(Heroicon::OutlinedAcademicCap)
                ->color('gray')
                ->url(url('/alumni'), shouldOpenInNewTab: true),

            CreateAction::make()
                ->label('Manual Registration'),
        ];
    }
}
