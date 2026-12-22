<?php

namespace App\Filament\Resources\GalleryImages\Pages;

use App\Filament\Resources\GalleryImages\GalleryImageResource;
use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListGalleryImages extends ListRecords
{
    protected static string $resource = GalleryImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add Photo')
                ->icon(Heroicon::OutlinedPlus),

            Action::make('batchUpload')
                ->label('Batch Upload Photos')
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->color('warning')
                ->form([
                    Select::make('gallery_category_id')
                        ->label('Assign to Category')
                        ->options(fn () => GalleryCategory::pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required(),

                    FileUpload::make('images')
                        ->label('Select Multiple Photos')
                        ->image()
                        ->multiple()
                        ->disk('public')
                        ->directory('gallery')
                        ->visibility('public')
                        ->required()
                        ->helperText('Upload one or multiple photos at once into the selected category.'),
                ])
                ->action(function (array $data): void {
                    $uploaded = (array) ($data['images'] ?? []);
                    $categoryId = $data['gallery_category_id'] ?? null;
                    $count = 0;

                    foreach ($uploaded as $filePath) {
                        GalleryImage::create([
                            'gallery_category_id' => $categoryId,
                            'title' => null,
                            'image' => $filePath,
                            'is_active' => true,
                            'sort_order' => 0,
                        ]);
                        $count++;
                    }

                    Notification::make()
                        ->title("Successfully added {$count} photos to gallery")
                        ->success()
                        ->send();
                }),
        ];
    }
}
