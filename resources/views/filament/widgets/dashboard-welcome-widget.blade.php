<x-filament-widgets::widget>
    <div class="mff-welcome-card">
        {{-- Decorative background orbs --}}
        <div class="mff-welcome-orb-1"></div>
        <div class="mff-welcome-orb-2"></div>

        <div class="mff-welcome-top">
            {{-- User Avatar & Greeting --}}
            <div class="mff-user-row">
                <div class="mff-user-avatar">
                    @if ($user?->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" />
                    @else
                        <div class="mff-avatar-initial">
                            {{ strtoupper(substr($user?->name ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                    <span class="mff-status-dot"></span>
                </div>

                <div class="mff-user-info">
                    <div class="mff-user-title-row">
                        <h1 class="mff-welcome-name">
                            Welcome back, {{ $user?->name ?? 'Administrator' }}
                        </h1>
                        <x-filament::badge color="primary">
                            {{ $roleName }}
                        </x-filament::badge>
                    </div>

                    <div class="mff-meta-row">
                        <span>
                            <x-filament::icon icon="heroicon-m-calendar" class="fi-icon fi-size-sm" style="display: inline-block; vertical-align: middle; margin-right: 3px;" />
                            {{ now()->format('l, F j, Y') }}
                        </span>
                        <span class="mff-meta-dot">&bull;</span>
                        <span style="color: #2AAC59; font-weight: 600;">
                            &bull; All systems operational
                        </span>
                        <span class="mff-meta-dot">&bull;</span>
                        <span>Mehnaz Fatima Foundation</span>
                    </div>
                </div>
            </div>

            {{-- Quick Status Chips --}}
            <div class="mff-badges-row">
                @if ($unreadMessagesCount > 0)
                    <a href="{{ route('filament.admin.resources.contact-messages.index') }}" style="text-decoration: none;">
                        <x-filament::badge color="danger" icon="heroicon-m-envelope">
                            {{ $unreadMessagesCount }} New {{ Str::plural('Inquiry', $unreadMessagesCount) }}
                        </x-filament::badge>
                    </a>
                @endif

                @if ($pendingVolunteersCount > 0)
                    <a href="{{ route('filament.admin.resources.volunteer-applications.index') }}" style="text-decoration: none;">
                        <x-filament::badge color="warning" icon="heroicon-m-user-group">
                            {{ $pendingVolunteersCount }} Volunteer {{ Str::plural('Applicant', $pendingVolunteersCount) }}
                        </x-filament::badge>
                    </a>
                @endif

                <x-filament::badge color="info" icon="heroicon-m-calendar-days">
                    {{ $upcomingEventsCount }} Upcoming Events
                </x-filament::badge>
            </div>
        </div>

        {{-- Quick Actions Navigation Bar --}}
        <div class="mff-actions-bar">
            <div class="mff-actions-group">
                <span class="mff-actions-label">
                    Quick Actions:
                </span>

                <x-filament::button
                    tag="a"
                    href="{{ route('filament.admin.resources.academic-events.create') }}"
                    icon="heroicon-m-calendar-days"
                    size="sm"
                    color="gray"
                    outlined
                >
                    Add Event
                </x-filament::button>

                <x-filament::button
                    tag="a"
                    href="{{ route('filament.admin.resources.programs.create') }}"
                    icon="heroicon-m-academic-cap"
                    size="sm"
                    color="gray"
                    outlined
                >
                    Add Program
                </x-filament::button>

                <x-filament::button
                    tag="a"
                    href="{{ route('filament.admin.resources.posts.create') }}"
                    icon="heroicon-m-document-text"
                    size="sm"
                    color="gray"
                    outlined
                >
                    Publish Article
                </x-filament::button>

                <x-filament::button
                    tag="a"
                    href="{{ route('filament.admin.resources.contact-messages.index') }}"
                    icon="heroicon-m-envelope"
                    size="sm"
                    color="gray"
                    outlined
                >
                    Inquiries
                </x-filament::button>

                <x-filament::button
                    tag="a"
                    href="{{ route('filament.admin.resources.volunteer-applications.index') }}"
                    icon="heroicon-m-user-group"
                    size="sm"
                    color="gray"
                    outlined
                >
                    Volunteers
                </x-filament::button>
            </div>

            <div>
                <x-filament::button
                    tag="a"
                    href="{{ url('/') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    icon="heroicon-m-arrow-top-right-on-square"
                    size="sm"
                    color="primary"
                >
                    Visit Public Site
                </x-filament::button>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
