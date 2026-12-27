<x-filament-widgets::widget>
    <div class="mff-welcome-card">
        <div class="mff-welcome-accent-line"></div>
        <div class="mff-welcome-orb-1"></div>
        <div class="mff-welcome-orb-2"></div>

        <div class="mff-welcome-top">
            {{-- User Avatar & Greeting --}}
            <div class="mff-user-row">
                <div class="mff-user-avatar">
                    @if ($user?->avatar_url)
                        <img
                            src="{{ $user->avatar_url }}"
                            alt="{{ $user->name }}"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        />
                        <div class="mff-avatar-initial" style="display: none;">
                            {{ strtoupper(substr($user?->name ?? 'A', 0, 1)) }}
                        </div>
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
                        <span class="mff-role-pill">
                            {{ $roleName }}
                        </span>
                    </div>

                    <div class="mff-meta-row">
                        <span>
                            <x-filament::icon icon="heroicon-m-calendar" class="fi-icon fi-size-sm" style="display: inline-block; vertical-align: middle; margin-right: 4px; color: #FDBA74;" />
                            {{ now()->format('l, F j, Y') }}
                        </span>
                        <span class="mff-meta-dot">&bull;</span>
                        <span>Mehnaz Fatima Foundation</span>
                    </div>
                </div>
            </div>

            {{-- Live Status Chips --}}
            <div class="mff-badges-row">
                @if ($unreadMessagesCount > 0)
                    <a href="{{ route('filament.admin.resources.contact-messages.index') }}" class="mff-status-chip mff-status-chip--danger">
                        <x-filament::icon icon="heroicon-m-envelope" class="fi-icon fi-size-sm" />
                        <span>{{ $unreadMessagesCount }} New {{ Str::plural('Inquiry', $unreadMessagesCount) }}</span>
                    </a>
                @endif

                @if ($pendingVolunteersCount > 0)
                    <a href="{{ route('filament.admin.resources.volunteer-applications.index') }}" class="mff-status-chip mff-status-chip--warning">
                        <x-filament::icon icon="heroicon-m-user-group" class="fi-icon fi-size-sm" />
                        <span>{{ $pendingVolunteersCount }} Volunteer {{ Str::plural('Applicant', $pendingVolunteersCount) }}</span>
                    </a>
                @endif

                <a href="{{ route('filament.admin.resources.academic-events.index') }}" class="mff-status-chip mff-status-chip--info">
                    <x-filament::icon icon="heroicon-m-calendar-days" class="fi-icon fi-size-sm" />
                    <span>{{ $upcomingEventsCount }} Upcoming Events</span>
                </a>
            </div>
        </div>

        {{-- Quick Actions Navigation Bar --}}
        <div class="mff-actions-bar">
            <div class="mff-actions-group">
                <span class="mff-actions-label">
                    Quick Actions:
                </span>

                <a href="{{ route('filament.admin.resources.academic-events.create') }}" class="mff-quick-btn">
                    <x-filament::icon icon="heroicon-m-calendar-days" class="fi-icon fi-size-sm" style="color: #818CF8;" />
                    <span>Add Event</span>
                </a>

                <a href="{{ route('filament.admin.resources.programs.create') }}" class="mff-quick-btn">
                    <x-filament::icon icon="heroicon-m-academic-cap" class="fi-icon fi-size-sm" style="color: #38BDF8;" />
                    <span>Add Program</span>
                </a>

                <a href="{{ route('filament.admin.resources.posts.create') }}" class="mff-quick-btn">
                    <x-filament::icon icon="heroicon-m-document-text" class="fi-icon fi-size-sm" style="color: #FB923C;" />
                    <span>Publish Article</span>
                </a>

                <a href="{{ route('filament.admin.resources.contact-messages.index') }}" class="mff-quick-btn">
                    <x-filament::icon icon="heroicon-m-envelope" class="fi-icon fi-size-sm" style="color: #F472B6;" />
                    <span>Inquiries</span>
                </a>

                <a href="{{ route('filament.admin.resources.volunteer-applications.index') }}" class="mff-quick-btn">
                    <x-filament::icon icon="heroicon-m-user-group" class="fi-icon fi-size-sm" style="color: #34D399;" />
                    <span>Volunteers</span>
                </a>
            </div>

            <div>
                <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="mff-quick-btn mff-quick-btn--primary">
                    <x-filament::icon icon="heroicon-m-arrow-top-right-on-square" class="fi-icon fi-size-sm" />
                    <span>Visit Public Site</span>
                </a>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
