<?php

namespace App\Filament\Resources\Trainings\Pages;

use App\Enums\TrainingSection;
use App\Filament\Pages\ManageTrainingPage;
use App\Filament\Resources\Trainings\TrainingResource;
use App\Models\Training;
use App\Models\TrainingSetting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListTrainings extends ListRecords
{
    protected static string $resource = TrainingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('breadcrumb_settings')
                ->label('Breadcrumb Image')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('warning')
                ->visible(fn (): bool => ManageTrainingPage::canAccess())
                ->modalHeading('Trainings Page Breadcrumb Image')
                ->modalDescription('Upload a custom banner image for the Trainings & Professional Development breadcrumb hero. Leave empty to use the default banner (public/images/default-breadcrum.jpg).')
                ->modalSubmitActionLabel('Save Breadcrumb Image')
                ->fillForm(fn (): array => [
                    'breadcrumb_image' => TrainingSetting::current()->breadcrumb_image,
                ])
                ->form([
                    FileUpload::make('breadcrumb_image')
                        ->label('Breadcrumb / Hero Background Photo')
                        ->image()
                        ->imageEditor()
                        ->imageEditorAspectRatios([
                            '21:9',
                            '16:9',
                            null,
                        ])
                        ->disk('public')
                        ->directory('trainings/hero')
                        ->visibility('public')
                        ->maxSize(20480)
                        ->helperText('Recommended size: 1920 × 500 px (landscape banner). Default fallback: public/images/default-breadcrum.jpg.'),
                ])
                ->action(function (array $data): void {
                    $image = $data['breadcrumb_image'] ?? null;

                    if (is_array($image)) {
                        $image = array_values($image)[0] ?? null;
                    }

                    TrainingSetting::current()->update([
                        'breadcrumb_image' => $image ?: null,
                    ]);

                    Notification::make()
                        ->title('Trainings breadcrumb image updated successfully')
                        ->success()
                        ->send();
                }),

            Action::make('page_settings')
                ->label('Page Settings')
                ->icon(Heroicon::OutlinedCog6Tooth)
                ->color('gray')
                ->url(fn (): string => ManageTrainingPage::getUrl())
                ->visible(fn (): bool => ManageTrainingPage::canAccess()),

            Action::make('view_public')
                ->label('View Trainings Page')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(url('/trainings'), shouldOpenInNewTab: true),

            CreateAction::make()
                ->label('Add Training'),
        ];
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All')
                ->badge(fn (): int => Training::query()->count()),

            TrainingSection::RecentMff->value => Tab::make('MFF Team')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('section', TrainingSection::RecentMff->value))
                ->badge(fn (): int => Training::query()->where('section', TrainingSection::RecentMff->value)->count())
                ->badgeColor('warning'),

            TrainingSection::RecentPartner->value => Tab::make('Guests & Partners')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('section', TrainingSection::RecentPartner->value))
                ->badge(fn (): int => Training::query()->where('section', TrainingSection::RecentPartner->value)->count())
                ->badgeColor('success'),

            TrainingSection::LongProgramme->value => Tab::make('Long Programmes')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('section', TrainingSection::LongProgramme->value))
                ->badge(fn (): int => Training::query()->where('section', TrainingSection::LongProgramme->value)->count())
                ->badgeColor('info'),

            TrainingSection::IsoiInternship->value => Tab::make('ISOI Internships')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('section', TrainingSection::IsoiInternship->value))
                ->badge(fn (): int => Training::query()->where('section', TrainingSection::IsoiInternship->value)->count())
                ->badgeColor('primary'),

            TrainingSection::EarlyWorkshop->value => Tab::make('Early Workshops')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('section', TrainingSection::EarlyWorkshop->value))
                ->badge(fn (): int => Training::query()->where('section', TrainingSection::EarlyWorkshop->value)->count())
                ->badgeColor('gray'),

            TrainingSection::OnlineSession->value => Tab::make('Online Sessions')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('section', TrainingSection::OnlineSession->value))
                ->badge(fn (): int => Training::query()->where('section', TrainingSection::OnlineSession->value)->count())
                ->badgeColor('danger'),
        ];
    }
}
