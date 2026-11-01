<?php

namespace App\Filament\Resources\LatestUpdates\Pages;

use App\Filament\Resources\LatestUpdates\LatestUpdateResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLatestUpdate extends CreateRecord
{
    protected static string $resource = LatestUpdateResource::class;
}
