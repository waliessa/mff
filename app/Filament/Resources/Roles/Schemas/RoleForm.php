<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use Spatie\Permission\Models\Role;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Role Details')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->disabled(fn (?Role $record): bool => $record?->name === 'Super Admin')
                            ->helperText(fn (?Role $record): ?HtmlString => $record?->name === 'Super Admin' ? new HtmlString('<span class="text-[11px] text-gray-400 dark:text-gray-500 font-normal">The Super Admin role is system-protected.</span>') : null),
                        TextInput::make('guard_name')
                            ->default('web')
                            ->required()
                            ->maxLength(255)
                            ->disabled(fn (?Role $record): bool => $record?->name === 'Super Admin'),
                    ])->columns(2),

                Section::make('Permissions Assignment')
                    ->description('Select the granular permissions assigned to this role.')
                    ->schema([
                        CheckboxList::make('permissions')
                            ->relationship('permissions', 'name')
                            ->searchable()
                            ->bulkToggleable()
                            ->columns(3)
                            ->gridDirection('row'),
                    ]),
            ]);
    }
}
