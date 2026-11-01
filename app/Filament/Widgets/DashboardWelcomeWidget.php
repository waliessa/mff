<?php

namespace App\Filament\Widgets;

use App\Models\AcademicEvent;
use App\Models\ContactMessage;
use App\Models\Program;
use App\Models\VolunteerApplication;
use Filament\Widgets\Widget;

class DashboardWelcomeWidget extends Widget
{
    protected string $view = 'filament.widgets.dashboard-welcome-widget';

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $user = auth()->user();

        return [
            'user' => $user,
            'roleName' => $user?->roles?->first()?->name ?? 'Administrator',
            'unreadMessagesCount' => rescue(fn () => ContactMessage::unread()->count(), 0),
            'pendingVolunteersCount' => rescue(fn () => VolunteerApplication::where('status', 'pending')->count(), 0),
            'upcomingEventsCount' => rescue(fn () => AcademicEvent::where('is_active', true)->whereDate('start_date', '>=', now()->toDateString())->count(), 0),
            'activeProgramsCount' => rescue(fn () => Program::where('is_active', true)->count(), 0),
        ];
    }
}
