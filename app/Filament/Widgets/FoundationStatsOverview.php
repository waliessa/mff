<?php

namespace App\Filament\Widgets;

use App\Models\AcademicEvent;
use App\Models\ContactMessage;
use App\Models\Program;
use App\Models\VolunteerApplication;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FoundationStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $activePrograms = rescue(fn () => Program::where('is_active', true)->count(), 0);
        $totalPrograms = rescue(fn () => Program::count(), 0);

        $activeEvents = rescue(fn () => AcademicEvent::where('is_active', true)->count(), 0);
        $upcomingEvents = rescue(fn () => AcademicEvent::where('is_active', true)->whereDate('start_date', '>=', now()->toDateString())->count(), 0);

        $unreadMessages = rescue(fn () => ContactMessage::unread()->count(), 0);
        $totalMessages = rescue(fn () => ContactMessage::count(), 0);

        $pendingVolunteers = rescue(fn () => VolunteerApplication::where('status', 'pending')->count(), 0);
        $totalVolunteers = rescue(fn () => VolunteerApplication::count(), 0);

        return [
            Stat::make('Academic Programs', $activePrograms)
                ->description("{$totalPrograms} total curriculum tracks")
                ->descriptionIcon(Heroicon::OutlinedAcademicCap)
                ->color('primary')
                ->chart([1, 2, 2, 3, 3, 3, max($activePrograms, 1)])
                ->extraAttributes(['class' => 'mff-stat-orange'])
                ->url(route('filament.admin.resources.programs.index')),

            Stat::make('Academic Events', $activeEvents)
                ->description("{$upcomingEvents} upcoming scheduled")
                ->descriptionIcon(Heroicon::OutlinedCalendarDays)
                ->color('info')
                ->chart([8, 12, 16, 20, 22, 24, max($activeEvents, 1)])
                ->extraAttributes(['class' => 'mff-stat-blue'])
                ->url(route('filament.admin.resources.academic-events.index')),

            Stat::make('Pending Inquiries', $unreadMessages)
                ->description($unreadMessages > 0 ? "{$unreadMessages} new message".($unreadMessages > 1 ? 's' : '').' to review' : "All {$totalMessages} inquiries attended")
                ->descriptionIcon(Heroicon::OutlinedEnvelope)
                ->color($unreadMessages > 0 ? 'warning' : 'success')
                ->chart([1, 2, 3, 2, 4, 3, $unreadMessages])
                ->extraAttributes(['class' => 'mff-stat-green'])
                ->url(route('filament.admin.resources.contact-messages.index')),

            Stat::make('Volunteer Signups', $pendingVolunteers)
                ->description($pendingVolunteers > 0 ? "{$pendingVolunteers} awaiting review" : "{$totalVolunteers} registered applicants")
                ->descriptionIcon(Heroicon::OutlinedUserGroup)
                ->color($pendingVolunteers > 0 ? 'primary' : 'gray')
                ->chart([0, 1, 1, 2, 2, 1, $pendingVolunteers])
                ->extraAttributes(['class' => 'mff-stat-purple'])
                ->url(route('filament.admin.resources.volunteer-applications.index')),
        ];
    }
}
