<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RoleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('guard_name')
                    ->badge(),
                TextEntry::make('permissions.name')
                    ->badge()
                    ->label('Assigned Permissions')
                    ->separator(', '),
                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
