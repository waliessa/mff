<?php

namespace App\Filament\Resources\AlumniRegistrations\Tables;

use App\Models\Alumni;
use App\Models\AlumniRegistration;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AlumniRegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Alumnus')
                    ->weight('bold')
                    ->searchable()
                    ->sortable()
                    ->description(fn (AlumniRegistration $record): string => trim(($record->current_occupation ?: '').' &bull; '.($record->current_city ?: ''), ' &bull;')),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),

                TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable(),

                TextColumn::make('graduation_year')
                    ->label('Batch / Year')
                    ->sortable(),

                TextColumn::make('field')
                    ->label('Field')
                    ->badge()
                    ->color('info')
                    ->placeholder('—')
                    ->sortable(),

                IconColumn::make('volunteer_with_mff')
                    ->label('Volunteer')
                    ->boolean()
                    ->alignCenter(),

                IconColumn::make('publish_story_consent')
                    ->label('Consent')
                    ->boolean()
                    ->alignCenter(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => AlumniRegistration::statusOptions()[$state] ?? ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'archived' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime('M d, Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(AlumniRegistration::statusOptions()),

                SelectFilter::make('field')
                    ->label('Professional Field')
                    ->options(AlumniRegistration::fieldOptions()),

                TernaryFilter::make('volunteer_with_mff')
                    ->label('Volunteer Interest'),

                TernaryFilter::make('publish_story_consent')
                    ->label('Website Story Consent'),
            ])
            ->recordActions([
                Action::make('publish_story')
                    ->label('Promote to Alumni Story')
                    ->icon(Heroicon::OutlinedSparkles)
                    ->color('success')
                    ->visible(fn (AlumniRegistration $record): bool => (bool) $record->publish_story_consent && filled($record->story))
                    ->requiresConfirmation()
                    ->modalHeading('Publish as Public Alumni Story')
                    ->modalDescription(fn (AlumniRegistration $record) => "This will create a public Alumni Story card for {$record->name} and mark this registration as Approved.")
                    ->action(function (AlumniRegistration $record): void {
                        Alumni::create([
                            'name' => $record->name,
                            'photo' => $record->photo,
                            'profession' => $record->current_occupation,
                            'institution' => $record->field ?: $record->current_city,
                            'batch' => 'Class of '.$record->graduation_year,
                            'story' => $record->story,
                            'is_featured' => false,
                            'is_active' => true,
                            'sort_order' => (Alumni::max('sort_order') ?? 0) + 1,
                        ]);

                        $record->update(['status' => 'approved']);

                        Notification::make()
                            ->title('Alumni Story Created')
                            ->body("{$record->name}'s story has been published to the Alumni page.")
                            ->success()
                            ->send();
                    }),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
