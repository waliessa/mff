<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Pages\Auth\Login;
use App\Filament\Widgets\AcademicEventsChart;
use App\Filament\Widgets\DashboardWelcomeWidget;
use App\Filament\Widgets\FoundationStatsOverview;
use App\Filament\Widgets\InquiriesTrendsChart;
use App\Filament\Widgets\RecentInquiriesWidget;
use App\Filament\Widgets\UpcomingEventsWidget;
use App\Models\SiteSetting;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->profile(EditProfile::class)
            ->brandName('Mehnaz Fatima Foundation')
            ->brandLogo(fn () => asset('images/logo.png'))
            ->brandLogoHeight('2.5rem')
            ->favicon(fn () => rescue(fn () => SiteSetting::current()->favicon_url, asset('images/logo.png'), false))
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('17rem')
            ->maxContentWidth(Width::ScreenTwoExtraLarge)
            ->font('Inter')
            ->breadcrumbs(true)
            ->userMenuItems([
                MenuItem::make()
                    ->label('Visit Public Website')
                    ->url('/')
                    ->openUrlInNewTab()
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare),
            ])
            ->navigationGroups([
                NavigationGroup::make('Academic Management')->icon(Heroicon::OutlinedCalendarDays),
                NavigationGroup::make('Academic Programs')->icon(Heroicon::OutlinedAcademicCap),
                NavigationGroup::make('Website Management')->icon(Heroicon::OutlinedGlobeAlt),
                NavigationGroup::make('Volunteer Section')->icon(Heroicon::OutlinedUserGroup),
                NavigationGroup::make('Posts')->icon(Heroicon::OutlinedDocumentText),
                NavigationGroup::make('About Page')->icon(Heroicon::OutlinedInformationCircle),
                NavigationGroup::make('Reports')->icon(Heroicon::OutlinedDocumentChartBar),
                NavigationGroup::make('Pages')->icon(Heroicon::OutlinedDocumentDuplicate),
                NavigationGroup::make('Navigation Menu')->icon(Heroicon::OutlinedBars3),
                NavigationGroup::make('Access Control')->icon(Heroicon::OutlinedShieldCheck),
                NavigationGroup::make('Settings')->icon(Heroicon::OutlinedCog6Tooth),
            ])
            ->colors([
                'primary' => Color::hex('#EF7F2E'),
                'gray' => Color::Slate,
                'info' => Color::Sky,
                'success' => Color::hex('#2AAC59'),
                'warning' => Color::Amber,
                'danger' => Color::Rose,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '<style>
                    /* Global Typography & Refinement */
                    body {
                        letter-spacing: -0.01em;
                    }

                    /* MFF Executive Welcome Card */
                    .mff-welcome-card {
                        position: relative;
                        overflow: hidden;
                        border-radius: 1rem !important;
                        padding: 1.5rem !important;
                        background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(254, 247, 240, 0.7) 50%, rgba(255, 251, 245, 0.5) 100%);
                        border: 1px solid rgba(239, 127, 46, 0.25) !important;
                        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05);
                        transition: all 0.2s ease;
                    }
                    .dark .mff-welcome-card {
                        background: linear-gradient(135deg, rgba(15, 23, 42, 0.98) 0%, rgba(30, 41, 59, 0.85) 50%, rgba(41, 23, 14, 0.35) 100%) !important;
                        border-color: rgba(239, 127, 46, 0.3) !important;
                        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
                    }
                    .mff-welcome-orb-1 {
                        position: absolute;
                        top: -3rem;
                        right: -3rem;
                        width: 12rem;
                        height: 12rem;
                        border-radius: 9999px;
                        background: radial-gradient(circle, rgba(239, 127, 46, 0.15) 0%, transparent 70%);
                        pointer-events: none;
                    }
                    .mff-welcome-orb-2 {
                        position: absolute;
                        bottom: -3rem;
                        right: 10rem;
                        width: 10rem;
                        height: 10rem;
                        border-radius: 9999px;
                        background: radial-gradient(circle, rgba(42, 172, 89, 0.12) 0%, transparent 70%);
                        pointer-events: none;
                    }
                    .mff-welcome-top {
                        position: relative;
                        z-index: 1;
                        display: flex;
                        flex-direction: column;
                        gap: 1.25rem;
                    }
                    @media (min-width: 768px) {
                        .mff-welcome-top {
                            flex-direction: row;
                            align-items: center;
                            justify-content: space-between;
                        }
                    }
                    .mff-user-row {
                        display: flex;
                        align-items: center;
                        gap: 1rem;
                    }
                    .mff-user-avatar {
                        position: relative;
                        flex-shrink: 0;
                        width: 3.5rem;
                        height: 3.5rem;
                    }
                    .mff-user-avatar img {
                        width: 3.5rem;
                        height: 3.5rem;
                        border-radius: 0.875rem;
                        object-fit: cover;
                        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                        border: 2px solid rgba(239, 127, 46, 0.3);
                    }
                    .mff-avatar-initial {
                        width: 3.5rem;
                        height: 3.5rem;
                        border-radius: 0.875rem;
                        background: linear-gradient(135deg, #EF7F2E 0%, #D96B1D 100%);
                        color: #ffffff;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-weight: 700;
                        font-size: 1.35rem;
                        box-shadow: 0 2px 5px rgba(239, 127, 46, 0.3);
                    }
                    .mff-status-dot {
                        position: absolute;
                        bottom: -2px;
                        right: -2px;
                        width: 0.875rem;
                        height: 0.875rem;
                        border-radius: 9999px;
                        background-color: #2AAC59;
                        border: 2px solid #ffffff;
                        box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.05);
                    }
                    .dark .mff-status-dot {
                        border-color: #0f172a;
                    }
                    .mff-user-info {
                        display: flex;
                        flex-direction: column;
                        gap: 0.25rem;
                    }
                    .mff-user-title-row {
                        display: flex;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 0.5rem;
                    }
                    .mff-welcome-name {
                        font-size: 1.25rem;
                        font-weight: 700;
                        color: #0f172a;
                        letter-spacing: -0.02em;
                        margin: 0;
                    }
                    .dark .mff-welcome-name {
                        color: #f8fafc;
                    }
                    .mff-meta-row {
                        display: flex;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 0.625rem;
                        font-size: 0.775rem;
                        color: #64748b;
                    }
                    .dark .mff-meta-row {
                        color: #94a3b8;
                    }
                    .mff-meta-dot {
                        opacity: 0.5;
                    }
                    .mff-badges-row {
                        display: flex;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 0.5rem;
                    }
                    .mff-actions-bar {
                        position: relative;
                        z-index: 1;
                        margin-top: 1.25rem;
                        padding-top: 1rem;
                        border-top: 1px solid rgba(226, 232, 240, 0.8);
                        display: flex;
                        flex-direction: column;
                        gap: 0.75rem;
                    }
                    .dark .mff-actions-bar {
                        border-top-color: rgba(51, 65, 85, 0.6);
                    }
                    @media (min-width: 768px) {
                        .mff-actions-bar {
                            flex-direction: row;
                            align-items: center;
                            justify-content: space-between;
                        }
                    }
                    .mff-actions-group {
                        display: flex;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 0.5rem;
                    }
                    .mff-actions-label {
                        font-size: 0.72rem;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 0.06em;
                        color: #64748b;
                        margin-right: 0.25rem;
                    }
                    .dark .mff-actions-label {
                        color: #94a3b8;
                    }

                    /* Subtle modern stat cards */
                    .fi-wi-stats-overview-stat {
                        transition: transform 0.2s ease, box-shadow 0.2s ease !important;
                        border-radius: 1rem !important;
                        border: 1px solid rgba(226, 232, 240, 0.8) !important;
                    }
                    .fi-wi-stats-overview-stat:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.06) !important;
                    }
                    .dark .fi-wi-stats-overview-stat {
                        border-color: rgba(51, 65, 85, 0.7) !important;
                    }
                    .dark .fi-wi-stats-overview-stat:hover {
                        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4) !important;
                    }

                    /* Sections & Cards */
                    .fi-section {
                        border-radius: 1rem !important;
                    }

                    /* Polished Sidebar */
                    .fi-sidebar-group-label {
                        font-size: 0.72rem !important;
                        font-weight: 700 !important;
                        letter-spacing: 0.06em !important;
                        text-transform: uppercase !important;
                        color: #64748b !important;
                    }
                    .dark .fi-sidebar-group-label {
                        color: #94a3b8 !important;
                    }

                    /* Table headers & hover */
                    .fi-ta-header-cell {
                        font-size: 0.75rem !important;
                        letter-spacing: 0.04em !important;
                        font-weight: 600 !important;
                    }
                    .fi-ta-table tr.fi-ta-row {
                        transition: background-color 0.15s ease;
                    }
                    .fi-ta-table tr.fi-ta-row:hover {
                        background-color: rgba(248, 250, 252, 0.8) !important;
                    }
                    .dark .fi-ta-table tr.fi-ta-row:hover {
                        background-color: rgba(30, 41, 59, 0.4) !important;
                    }

                    /* Global compact styling for form helper texts & guideline spans */
                    [id$="-helper-text"],
                    [id$="-helper-text"] span,
                    [id$="-helper-text"] p,
                    [id$="-helper-text"] .fi-sc-text,
                    .fi-fo-field-wrp-helper-text,
                    .fi-fo-field-wrp-helper-text span,
                    .fi-fo-field-wrp-helper-text p,
                    [data-field-wrapper] [id$="-helper-text"] {
                        font-size: 11px !important;
                        line-height: 1.35 !important;
                        color: #94a3b8 !important;
                        margin-top: 3px !important;
                        font-weight: 400 !important;
                    }
                    .dark [id$="-helper-text"],
                    .dark [id$="-helper-text"] span,
                    .dark [id$="-helper-text"] p,
                    .dark [id$="-helper-text"] .fi-sc-text,
                    .dark .fi-fo-field-wrp-helper-text,
                    .dark .fi-fo-field-wrp-helper-text span {
                        color: #64748b !important;
                    }
                    /* Subtle section descriptions */
                    .fi-section-header-description {
                        font-size: 12px !important;
                        line-height: 1.4 !important;
                        color: #94a3b8 !important;
                    }

                    /* Polished scrollbars */
                    ::-webkit-scrollbar {
                        width: 7px;
                        height: 7px;
                    }
                    ::-webkit-scrollbar-track {
                        background: transparent;
                    }
                    ::-webkit-scrollbar-thumb {
                        background: rgba(148, 163, 184, 0.4);
                        border-radius: 9999px;
                    }
                    ::-webkit-scrollbar-thumb:hover {
                        background: rgba(148, 163, 184, 0.6);
                    }
                </style>'
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                DashboardWelcomeWidget::class,
                FoundationStatsOverview::class,
                AcademicEventsChart::class,
                InquiriesTrendsChart::class,
                UpcomingEventsWidget::class,
                RecentInquiriesWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
