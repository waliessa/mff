<x-filament-panels::page>
    <style>
        .mff-backup-page {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            font-family: inherit;
        }

        /* Stats Grid */
        .mff-stats-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 1rem;
        }
        @media (min-width: 640px) {
            .mff-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) {
            .mff-stats-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        .mff-stat-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.875rem;
            padding: 1.15rem 1.25rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }
        .dark .mff-stat-card {
            background-color: #0f172a;
            border-color: #1e293b;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.3);
        }

        .mff-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .mff-stat-title {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
        }
        .dark .mff-stat-title {
            color: #94a3b8;
        }

        .mff-stat-icon {
            width: 2.15rem;
            height: 2.15rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .mff-stat-icon svg {
            width: 1.15rem;
            height: 1.15rem;
        }
        .mff-stat-icon.orange {
            background-color: #fff7ed;
            color: #EF7F2E;
        }
        .dark .mff-stat-icon.orange {
            background-color: rgba(239, 127, 46, 0.15);
            color: #f97316;
        }
        .mff-stat-icon.green {
            background-color: #ecfdf5;
            color: #2AAC59;
        }
        .dark .mff-stat-icon.green {
            background-color: rgba(42, 172, 89, 0.15);
            color: #34d399;
        }
        .mff-stat-icon.sky {
            background-color: #f0f9ff;
            color: #0284c7;
        }
        .dark .mff-stat-icon.sky {
            background-color: rgba(2, 132, 199, 0.15);
            color: #38bdf8;
        }
        .mff-stat-icon.purple {
            background-color: #f5f3ff;
            color: #7c3aed;
        }
        .dark .mff-stat-icon.purple {
            background-color: rgba(124, 58, 237, 0.15);
            color: #a78bfa;
        }

        .mff-stat-main {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            word-break: break-all;
        }
        .dark .mff-stat-main {
            color: #f8fafc;
        }

        .mff-stat-sub {
            font-size: 0.75rem;
            color: #64748b;
            line-height: 1.3;
        }
        .dark .mff-stat-sub {
            color: #94a3b8;
        }

        /* Advisory Banner */
        .mff-advisory-card {
            border-radius: 0.875rem;
            border: 1px solid rgba(239, 127, 46, 0.35);
            background: linear-gradient(135deg, #fffaf5 0%, #ffffff 50%, #fff7ed 100%);
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 1.15rem;
            box-shadow: 0 1px 3px 0 rgba(239, 127, 46, 0.08);
        }
        .dark .mff-advisory-card {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.95) 100%);
            border-color: rgba(239, 127, 46, 0.3);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        .mff-advisory-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.625rem;
            background: linear-gradient(135deg, #EF7F2E 0%, #d96b1d 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 4px rgba(239, 127, 46, 0.25);
        }
        .mff-advisory-icon svg {
            width: 1.35rem;
            height: 1.35rem;
        }
        .mff-advisory-content {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }
        .mff-advisory-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .mff-advisory-title {
            font-size: 0.9375rem;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0;
        }
        .dark .mff-advisory-title {
            color: #ffffff;
        }
        .mff-advisory-path {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.72rem;
            padding: 0.2rem 0.55rem;
            background-color: rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 0.375rem;
            color: #475569;
            user-select: all;
        }
        .dark .mff-advisory-path {
            background-color: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.1);
            color: #cbd5e1;
        }
        .mff-advisory-text {
            font-size: 0.8125rem;
            line-height: 1.5;
            color: #475569;
            margin: 0;
        }
        .dark .mff-advisory-text {
            color: #cbd5e1;
        }
        .mff-advisory-footer {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
            font-size: 0.75rem;
            color: #64748b;
            padding-top: 0.25rem;
        }
        .dark .mff-advisory-footer {
            color: #94a3b8;
        }
        .mff-code-badge {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.72rem;
            padding: 0.15rem 0.45rem;
            background-color: rgba(0, 0, 0, 0.06);
            border-radius: 0.25rem;
            color: #0f172a;
            font-weight: 600;
        }
        .dark .mff-code-badge {
            background-color: rgba(255, 255, 255, 0.08);
            color: #f1f5f9;
        }

        /* Archives Table Card */
        .mff-table-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.875rem;
            overflow: hidden;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04);
        }
        .dark .mff-table-card {
            background-color: #0f172a;
            border-color: #1e293b;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.25);
        }
        .mff-table-header-bar {
            padding: 1.15rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .dark .mff-table-header-bar {
            border-color: #1e293b;
        }
        .mff-table-heading {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }
        .dark .mff-table-heading {
            color: #ffffff;
        }
        .mff-table-subheading {
            font-size: 0.75rem;
            color: #64748b;
            margin: 0.2rem 0 0 0;
        }
        .dark .mff-table-subheading {
            color: #94a3b8;
        }

        .mff-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }
        .mff-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.8125rem;
        }
        .mff-table th {
            padding: 0.85rem 1.25rem;
            background-color: #f8fafc;
            color: #475569;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
        .dark .mff-table th {
            background-color: rgba(30, 41, 59, 0.6);
            color: #94a3b8;
            border-color: #1e293b;
        }
        .mff-table td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            color: #334155;
        }
        .dark .mff-table td {
            border-color: rgba(30, 41, 59, 0.8);
            color: #cbd5e1;
        }
        .mff-table tbody tr:last-child td {
            border-bottom: none;
        }
        .mff-table tbody tr:hover td {
            background-color: rgba(239, 127, 46, 0.03);
        }
        .dark .mff-table tbody tr:hover td {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .mff-archive-title {
            font-weight: 700;
            color: #0f172a;
            font-size: 0.8125rem;
            word-break: break-all;
        }
        .dark .mff-archive-title {
            color: #f8fafc;
        }
        .mff-archive-note {
            font-size: 0.72rem;
            color: #64748b;
            margin-top: 0.2rem;
        }
        .dark .mff-archive-note {
            color: #94a3b8;
        }

        .mff-size-value {
            font-weight: 700;
            color: #0f172a;
            font-size: 0.8125rem;
            display: inline-block;
            margin-bottom: 0.25rem;
        }
        .dark .mff-size-value {
            color: #f8fafc;
        }

        .mff-engine-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-weight: 600;
            font-size: 0.75rem;
            color: #334155;
        }
        .dark .mff-engine-badge {
            color: #cbd5e1;
        }
        .mff-engine-dot {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 9999px;
            background-color: #2AAC59;
            flex-shrink: 0;
        }
        .mff-engine-stats {
            font-size: 0.7rem;
            color: #64748b;
            margin-top: 0.2rem;
        }
        .dark .mff-engine-stats {
            color: #94a3b8;
        }

        .mff-date-main {
            font-weight: 600;
            color: #0f172a;
            font-size: 0.78rem;
        }
        .dark .mff-date-main {
            color: #f8fafc;
        }
        .mff-date-sub {
            font-size: 0.7rem;
            color: #64748b;
            margin-top: 0.15rem;
        }
        .dark .mff-date-sub {
            color: #94a3b8;
        }

        .mff-hash-pill {
            display: inline-block;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.7rem;
            padding: 0.25rem 0.6rem;
            background-color: #f8fafc;
            color: #475569;
            border: 1px solid #e2e8f0;
            border-radius: 0.375rem;
            user-select: all;
        }
        .dark .mff-hash-pill {
            background-color: #1e293b;
            color: #cbd5e1;
            border-color: #334155;
        }

        .mff-actions-wrap {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.5rem;
        }

        .mff-empty-state {
            padding: 3.5rem 1.5rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }
        .mff-empty-icon {
            width: 3.25rem;
            height: 3.25rem;
            border-radius: 1rem;
            background-color: #fff7ed;
            color: #EF7F2E;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .dark .mff-empty-icon {
            background-color: rgba(239, 127, 46, 0.15);
            color: #f97316;
        }
        .mff-empty-icon svg {
            width: 1.75rem;
            height: 1.75rem;
        }
        .mff-empty-title {
            font-size: 0.9375rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }
        .dark .mff-empty-title {
            color: #ffffff;
        }
        .mff-empty-text {
            font-size: 0.78rem;
            color: #64748b;
            max-width: 24rem;
            margin: 0;
            line-height: 1.45;
        }
        .dark .mff-empty-text {
            color: #94a3b8;
        }
    </style>

    <div class="mff-backup-page">

        {{-- Top Executive Metrics Grid --}}
        <div class="mff-stats-grid">
            {{-- Card 1: Active Database --}}
            <div class="mff-stat-card">
                <div class="mff-stat-top">
                    <span class="mff-stat-title">Active Database</span>
                    <div class="mff-stat-icon orange">
                        <x-filament::icon icon="heroicon-o-circle-stack" />
                    </div>
                </div>
                <div class="mff-stat-main">
                    {{ $this->stats['database'] }}
                </div>
                <div class="mff-stat-sub">
                    {{ $this->stats['tables_count'] }} Tables • ~{{ $this->stats['database_size_mb'] }} MB on Disk
                </div>
            </div>

            {{-- Card 2: Backups Stored --}}
            <div class="mff-stat-card">
                <div class="mff-stat-top">
                    <span class="mff-stat-title">Backups Stored</span>
                    <div class="mff-stat-icon green">
                        <x-filament::icon icon="heroicon-o-archive-box" />
                    </div>
                </div>
                <div class="mff-stat-main">
                    {{ $this->stats['total_backups_count'] }} {{ \Illuminate\Support\Str::plural('file', $this->stats['total_backups_count']) }}
                </div>
                <div class="mff-stat-sub">
                    Total Storage: {{ $this->stats['total_backup_size_formatted'] }}
                </div>
            </div>

            {{-- Card 3: Latest Backup --}}
            <div class="mff-stat-card">
                <div class="mff-stat-top">
                    <span class="mff-stat-title">Latest Backup</span>
                    <div class="mff-stat-icon sky">
                        <x-filament::icon icon="heroicon-o-clock" />
                    </div>
                </div>
                <div class="mff-stat-main">
                    @if ($this->stats['latest_backup'])
                        {{ $this->stats['latest_backup']['created_at_human'] }}
                    @else
                        None Yet
                    @endif
                </div>
                <div class="mff-stat-sub">
                    @if ($this->stats['latest_backup'])
                        {{ $this->stats['latest_backup']['size_formatted'] }} ({{ $this->stats['latest_backup']['extension'] }})
                    @else
                        Click "Create Backup Now" above
                    @endif
                </div>
            </div>

            {{-- Card 4: Security Engine --}}
            <div class="mff-stat-card">
                <div class="mff-stat-top">
                    <span class="mff-stat-title">Security Engine</span>
                    <div class="mff-stat-icon purple">
                        <x-filament::icon icon="heroicon-o-shield-check" />
                    </div>
                </div>
                <div class="mff-stat-main">
                    {{ $this->stats['mysqldump_available'] ? 'mysqldump (Native)' : 'PHP PDO Engine' }}
                </div>
                <div class="mff-stat-sub">
                    Private Storage • Gzip {{ $this->stats['zlib_available'] ? 'Enabled' : 'Disabled' }}
                </div>
            </div>
        </div>

        {{-- Security Advisory & Automated Cron Instructions --}}
        <div class="mff-advisory-card">
            <div class="mff-advisory-icon">
                <x-filament::icon icon="heroicon-o-lock-closed" />
            </div>
            <div class="mff-advisory-content">
                <div class="mff-advisory-header">
                    <h3 class="mff-advisory-title">
                        <span>Security &amp; Disaster Recovery Protection</span>
                        <x-filament::badge color="success" size="xs">
                            Non-Public Storage
                        </x-filament::badge>
                    </h3>
                    <span class="mff-advisory-path">
                        storage/app/private/backups/
                    </span>
                </div>
                <p class="mff-advisory-text">
                    Backups contain a complete snapshot of all foundation records (users, permissions, donation accounts, admissions, facilities, CMS content, and audit trails). Files are stored outside the public web root and can only be accessed by authenticated Super Administrators.
                </p>
                <div class="mff-advisory-footer">
                    <span><strong>Automated CRON Command:</strong> <code class="mff-code-badge">php artisan db:backup --clean</code></span>
                    <span>&bull;</span>
                    <span><strong>Integrity Check:</strong> SHA-256 Checksums logged for every archive</span>
                </div>
            </div>
        </div>

        {{-- Backups List Section --}}
        <div class="mff-table-card">
            <div class="mff-table-header-bar">
                <div>
                    <h2 class="mff-table-heading">
                        Available Database Archives
                    </h2>
                    <p class="mff-table-subheading">
                        Download raw or compressed database dumps for offline security or disaster recovery testing.
                    </p>
                </div>
                <div>
                    <x-filament::button
                        type="button"
                        wire:click="$refresh"
                        color="gray"
                        size="sm"
                        icon="heroicon-o-arrow-path"
                    >
                        Refresh
                    </x-filament::button>
                </div>
            </div>

            @if ($this->backups->isEmpty())
                <div class="mff-empty-state">
                    <div class="mff-empty-icon">
                        <x-filament::icon icon="heroicon-o-circle-stack" />
                    </div>
                    <div>
                        <h4 class="mff-empty-title">
                            No Database Backups Found
                        </h4>
                        <p class="mff-empty-text">
                            You have not created any database backups yet. Click the "Create Backup Now" button at the top to take your first snapshot.
                        </p>
                    </div>
                </div>
            @else
                <div class="mff-table-wrapper">
                    <table class="mff-table">
                        <thead>
                            <tr>
                                <th scope="col" style="padding-left: 1.5rem;">Archive Name</th>
                                <th scope="col">Size &amp; Format</th>
                                <th scope="col">Engine</th>
                                <th scope="col">Created Date</th>
                                <th scope="col">Checksum (SHA-256)</th>
                                <th scope="col" style="text-align: right; padding-right: 1.5rem;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->backups as $backup)
                                <tr wire:key="backup-{{ $backup['filename'] }}">
                                    {{-- Archive Name & Note --}}
                                    <td style="padding-left: 1.5rem;">
                                        <div style="display: flex; align-items: flex-start; gap: 0.65rem;">
                                            <div style="color: #EF7F2E; margin-top: 0.15rem;">
                                                @if ($backup['compressed'])
                                                    <x-filament::icon icon="heroicon-o-archive-box" style="width: 1.15rem; height: 1.15rem;" />
                                                @else
                                                    <x-filament::icon icon="heroicon-o-document-text" style="width: 1.15rem; height: 1.15rem;" />
                                                @endif
                                            </div>
                                            <div>
                                                <div class="mff-archive-title">
                                                    {{ $backup['filename'] }}
                                                </div>
                                                @if (! empty($backup['note']))
                                                    <div class="mff-archive-note">
                                                        <span style="font-weight: 600;">Note:</span> {{ $backup['note'] }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Size & Format --}}
                                    <td style="white-space: nowrap;">
                                        <div class="mff-size-value">
                                            {{ $backup['size_formatted'] }}
                                        </div>
                                        <div>
                                            @if ($backup['compressed'])
                                                <x-filament::badge color="success" size="xs">
                                                    GZIP (.sql.gz)
                                                </x-filament::badge>
                                            @else
                                                <x-filament::badge color="gray" size="xs">
                                                    RAW SQL
                                                </x-filament::badge>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Dump Engine --}}
                                    <td style="white-space: nowrap;">
                                        <div class="mff-engine-badge">
                                            <span class="mff-engine-dot" style="background-color: {{ $backup['method'] === 'mysqldump' ? '#2AAC59' : '#3b82f6' }};"></span>
                                            <span>{{ $backup['method'] }}</span>
                                        </div>
                                        @if (! empty($backup['tables_count']))
                                            <div class="mff-engine-stats">
                                                {{ $backup['tables_count'] }} tables
                                                @if (! empty($backup['duration_seconds']))
                                                    • {{ $backup['duration_seconds'] }}s
                                                @endif
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Created Date --}}
                                    <td style="white-space: nowrap;">
                                        <div class="mff-date-main">
                                            {{ \Carbon\Carbon::parse($backup['created_at'])->format('M d, Y • h:i A') }}
                                        </div>
                                        <div class="mff-date-sub">
                                            {{ $backup['created_at_human'] }} by {{ $backup['created_by'] }}
                                        </div>
                                    </td>

                                    {{-- SHA-256 Checksum --}}
                                    <td style="white-space: nowrap;">
                                        @if (! empty($backup['sha256']))
                                            <span class="mff-hash-pill" title="{{ $backup['sha256'] }}">
                                                {{ substr($backup['sha256'], 0, 12) }}...{{ substr($backup['sha256'], -6) }}
                                            </span>
                                        @else
                                            <span style="color: #94a3b8;">—</span>
                                        @endif
                                    </td>

                                    {{-- Row Actions --}}
                                    <td style="white-space: nowrap; text-align: right; padding-right: 1.5rem;">
                                        <div class="mff-actions-wrap">
                                            {{-- Download Button --}}
                                            <x-filament::button
                                                tag="a"
                                                href="{{ route('admin.database-backups.download', ['filename' => $backup['filename']]) }}"
                                                download="{{ $backup['filename'] }}"
                                                wire:navigate.skip
                                                color="primary"
                                                size="xs"
                                                icon="heroicon-o-arrow-down-tray"
                                            >
                                                Download
                                            </x-filament::button>

                                            {{-- Delete Button --}}
                                            <x-filament::button
                                                type="button"
                                                wire:confirm="Are you sure you want to permanently delete backup {{ $backup['filename'] }}? This action cannot be undone."
                                                wire:click="delete('{{ $backup['filename'] }}')"
                                                color="danger"
                                                size="xs"
                                                icon="heroicon-o-trash"
                                            >
                                                Delete
                                            </x-filament::button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
