<?php

namespace App\Filament\Resources\DonorFeedbacks\Pages;

use App\Filament\Resources\DonorFeedbacks\DonorFeedbackResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDonorFeedback extends EditRecord
{
    protected static string $resource = DonorFeedbackResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (empty($data['is_read'])) {
            $this->record->update(['is_read' => true]);
            $data['is_read'] = true;
        }

        return $data;
    }
}
