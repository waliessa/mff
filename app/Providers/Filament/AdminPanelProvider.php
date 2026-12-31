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
use Illuminate\Support\Facades\Vite;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Enums\ThemeMode;
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->defaultThemeMode(ThemeMode::Light)
            ->default()
            ->darkMode(false)
            ->id('admin')
            ->path('cms_admin_access')
            ->login(Login::class)
            ->profile(EditProfile::class)
            ->brandName('Mehnaz Fatima Foundation')
            ->brandLogo(fn () => view('filament.partials.brand-logo'))
            ->brandLogoHeight('2.5rem')
            ->favicon(fn () => rescue(fn () => SiteSetting::current()->favicon_url, asset('images/logo.png'), false))
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('18rem')
            ->maxContentWidth(Width::ScreenTwoExtraLarge)
            ->font('Outfit')
            ->breadcrumbs(true)
            ->userMenuItems([
                MenuItem::make()
                    ->label('Visit Public Website')
                    ->url('/')
                    ->openUrlInNewTab()
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare),
            ])
            ->navigationGroups([
                NavigationGroup::make('Careers Section')->icon(Heroicon::OutlinedBriefcase)->collapsed(),
                NavigationGroup::make('Academic Management')->icon(Heroicon::OutlinedCalendarDays)->collapsed(),
                NavigationGroup::make('Academic Programs')->icon(Heroicon::OutlinedAcademicCap)->collapsed(),
                NavigationGroup::make('Trainings Section')->icon(Heroicon::OutlinedPresentationChartLine)->collapsed(),
                NavigationGroup::make('Website Management')->icon(Heroicon::OutlinedGlobeAlt)->collapsed(),
                NavigationGroup::make('Donation Section')->icon(Heroicon::OutlinedHeart)->collapsed(),
                NavigationGroup::make('Volunteer Section')->icon(Heroicon::OutlinedUserGroup)->collapsed(),
                NavigationGroup::make('Posts')->icon(Heroicon::OutlinedDocumentText)->collapsed(),
                NavigationGroup::make('About Page')->icon(Heroicon::OutlinedInformationCircle)->collapsed(),
                NavigationGroup::make('Reports')->icon(Heroicon::OutlinedDocumentChartBar)->collapsed(),
                NavigationGroup::make('Pages')->icon(Heroicon::OutlinedDocumentDuplicate)->collapsed(),
                NavigationGroup::make('Navigation Menu')->icon(Heroicon::OutlinedBars3)->collapsed(),
                NavigationGroup::make('Access Control')->icon(Heroicon::OutlinedShieldCheck)->collapsed(),
                NavigationGroup::make('Settings')->icon(Heroicon::OutlinedCog6Tooth)->collapsed(),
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
                    @import url("https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap");

                    /* ========================================================
                       MFF Executive Admin Theme — Outfit + Plus Jakarta Sans
                       ======================================================== */
                    :root {
                        --mff-font-display: "Outfit", system-ui, -apple-system, sans-serif;
                        --mff-font-body: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
                    }

                    body {
                        font-family: var(--mff-font-body) !important;
                        letter-spacing: -0.01em;
                        background-color: #F4F6FA !important;
                    }

                    .dark body {
                        background-color: #090E1A !important;
                    }

                    h1, h2, h3, .fi-header-heading, .fi-section-header-heading, .fi-wi-stats-overview-stat-value {
                        font-family: var(--mff-font-display) !important;
                    }

                    /* Topbar Brand Logo Styling (Crisp in Light & Dark Mode) */
                    .mff-brand-wrap {
                        display: flex;
                        align-items: center;
                        gap: 0.65rem;
                        min-width: 0;
                    }

                    .mff-brand-seal {
                        width: 2.25rem;
                        height: 2.25rem;
                        border-radius: 9999px;
                        object-fit: contain;
                        background: #ffffff;
                        padding: 2px;
                        border: 2px solid rgba(239, 127, 46, 0.45);
                        flex-shrink: 0;
                        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.1);
                    }

                    .mff-brand-text {
                        display: flex;
                        flex-direction: column;
                        min-width: 0;
                        line-height: 1.15;
                    }

                    .mff-brand-title {
                        font-family: var(--mff-font-display) !important;
                        font-size: 0.96rem;
                        font-weight: 800;
                        color: #0F172A;
                        letter-spacing: -0.02em;
                        white-space: nowrap;
                    }

                    .dark .mff-brand-title {
                        color: #FFFFFF;
                    }

                    .mff-brand-subtitle {
                        font-family: var(--mff-font-display) !important;
                        font-size: 0.64rem;
                        font-weight: 700;
                        color: #EF7F2E;
                        letter-spacing: 0.1em;
                        text-transform: uppercase;
                        margin-top: 2px;
                        white-space: nowrap;
                    }

                    .dark .mff-brand-subtitle {
                        color: #FDBA74;
                    }

                    /* Translucent Glass Topbar */
                    .fi-topbar {
                        background-color: rgba(255, 255, 255, 0.88) !important;
                        backdrop-filter: blur(14px) !important;
                        border-bottom: 1px solid rgba(226, 232, 240, 0.85) !important;
                        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03) !important;
                    }

                    .dark .fi-topbar {
                        background-color: rgba(15, 23, 42, 0.88) !important;
                        border-bottom-color: rgba(51, 65, 85, 0.65) !important;
                    }

                    .fi-topbar .fi-global-search-field .fi-input-wrp {
                        border-radius: 0.875rem !important;
                        background-color: #F8FAFC !important;
                        border: 1px solid #E2E8F0 !important;
                    }

                    .dark .fi-topbar .fi-global-search-field .fi-input-wrp {
                        background-color: rgba(30, 41, 59, 0.75) !important;
                        border-color: rgba(71, 85, 105, 0.6) !important;
                    }

                    /* ========================================================
                       Executive Dark Slate Sidebar + Catchy Outfit Menu Font
                       ======================================================== */
                    .fi-sidebar {
                        background: linear-gradient(180deg, #0F172A 0%, #111C33 55%, #0D1527 100%) !important;
                        border-right: 1px solid rgba(255, 255, 255, 0.07) !important;
                        box-shadow: 4px 0 24px -8px rgba(15, 23, 42, 0.25) !important;
                    }

                    .fi-sidebar-header {
                        background: transparent !important;
                        border-bottom: 1px solid rgba(255, 255, 255, 0.07) !important;
                        box-shadow: none !important;
                        padding-inline: 1.1rem !important;
                    }

                    .fi-sidebar-header button {
                        color: #94A3B8 !important;
                    }

                    .fi-sidebar-header button:hover {
                        color: #FFFFFF !important;
                        background-color: rgba(255, 255, 255, 0.08) !important;
                    }

                    .fi-sidebar-nav {
                        padding: 0.85rem 0.75rem 1.5rem !important;
                        row-gap: 0.35rem !important;
                    }

                    .fi-sidebar,
                    .fi-sidebar-nav,
                    .fi-sidebar-item,
                    .fi-sidebar-group {
                        font-family: var(--mff-font-display) !important;
                    }

                    /* Sidebar Group Buttons — Catchy Title-Case Outfit (No Tiny Gray All-Caps) */
                    .fi-sidebar-group-btn {
                        padding: 0.575rem 0.75rem !important;
                        border-radius: 0.75rem !important;
                        transition: background-color 0.16s ease, transform 0.16s ease !important;
                    }

                    .fi-sidebar-group-btn:hover {
                        background-color: rgba(255, 255, 255, 0.06) !important;
                    }

                    .fi-sidebar-group-label {
                        font-family: var(--mff-font-display) !important;
                        font-size: 0.875rem !important; /* 14px crisp & readable */
                        font-weight: 600 !important;
                        letter-spacing: 0.005em !important;
                        text-transform: none !important;
                        color: #E2E8F0 !important;
                        padding: 0 !important;
                        transition: color 0.16s ease !important;
                    }

                    .fi-sidebar-group-btn:hover .fi-sidebar-group-label {
                        color: #FFFFFF !important;
                    }

                    .fi-sidebar-group.fi-active > .fi-sidebar-group-btn {
                        background-color: rgba(239, 127, 46, 0.12) !important;
                    }

                    .fi-sidebar-group.fi-active > .fi-sidebar-group-btn .fi-sidebar-group-label {
                        color: #FFFFFF !important;
                        font-weight: 700 !important;
                    }

                    /* Sidebar Collapse Chevron */
                    .fi-sidebar-group-collapse-button,
                    .fi-sidebar-group-btn svg:last-child {
                        color: #64748B !important;
                        transition: color 0.16s ease, transform 0.2s ease !important;
                    }

                    .fi-sidebar-group-btn:hover svg:last-child {
                        color: #CBD5E1 !important;
                    }

                    /* Sidebar Child Items */
                    .fi-sidebar-group-items {
                        margin-top: 0.25rem !important;
                        padding-left: 0.4rem !important;
                        row-gap: 0.15rem !important;
                    }

                    .fi-sidebar-item-btn {
                        padding: 0.55rem 0.75rem !important;
                        border-radius: 0.75rem !important;
                        transition: all 0.16s ease !important;
                    }

                    .fi-sidebar-item-btn:hover {
                        background-color: rgba(255, 255, 255, 0.06) !important;
                    }

                    .fi-sidebar-item-label {
                        font-family: var(--mff-font-display) !important;
                        font-size: 0.855rem !important;
                        font-weight: 500 !important;
                        letter-spacing: 0.005em !important;
                        line-height: 1.35 !important;
                        color: #CBD5E1 !important;
                        transition: color 0.16s ease !important;
                    }

                    .fi-sidebar-item-btn:hover .fi-sidebar-item-label {
                        color: #FFFFFF !important;
                    }

                    /* Active Menu Pill — Vibrant MFF Orange Gradient */
                    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
                    .fi-sidebar-item-btn[aria-current="page"] {
                        background: linear-gradient(135deg, #EF7F2E 0%, #D96B1D 100%) !important;
                        border-left: none !important;
                        border-radius: 0.75rem !important;
                        box-shadow: 0 6px 16px -4px rgba(239, 127, 46, 0.48) !important;
                    }

                    .fi-sidebar-item.fi-active .fi-sidebar-item-label,
                    .fi-sidebar-item-btn[aria-current="page"] .fi-sidebar-item-label {
                        font-weight: 700 !important;
                        color: #FFFFFF !important;
                    }

                    .fi-sidebar-item.fi-active .fi-sidebar-item-icon,
                    .fi-sidebar-item-btn[aria-current="page"] .fi-sidebar-item-icon {
                        color: #FFFFFF !important;
                        filter: none !important;
                    }

                    /* Crisp Sidebar Icons with Subtle Vibrant Palette */
                    .fi-sidebar-item-icon,
                    .fi-sidebar-group-btn > svg:first-child {
                        width: 1.15rem !important;
                        height: 1.15rem !important;
                        flex-shrink: 0 !important;
                        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), color 0.15s ease !important;
                    }

                    .fi-sidebar-item-btn:hover .fi-sidebar-item-icon,
                    .fi-sidebar-group-btn:hover > svg:first-child {
                        transform: scale(1.1) !important;
                    }

                    /* Dashboard Icon */
                    a[href$="/cms_admin_access"]:not([aria-current="page"]) .fi-sidebar-item-icon,
                    a[href$="/cms_admin_access/"]:not([aria-current="page"]) .fi-sidebar-item-icon {
                        color: #FB923C !important;
                    }

                    /* Vibrant Group Icon Accents on Dark Slate */
                    li[data-group-label="Careers Section"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Careers Section"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #34D399 !important; }
                    li[data-group-label="Academic Management"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Academic Management"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #818CF8 !important; }
                    li[data-group-label="Academic Programs"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Academic Programs"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #38BDF8 !important; }
                    li[data-group-label="Trainings Section"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Trainings Section"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #FB923C !important; }
                    li[data-group-label="Website Management"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Website Management"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #2DD4BF !important; }
                    li[data-group-label="Donation Section"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Donation Section"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #FBBF24 !important; }
                    li[data-group-label="Volunteer Section"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Volunteer Section"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #FB7185 !important; }
                    li[data-group-label="Posts"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Posts"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #FB923C !important; }
                    li[data-group-label="About Page"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="About Page"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #A78BFA !important; }
                    li[data-group-label="Reports"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Reports"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #22D3EE !important; }
                    li[data-group-label="Pages"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Pages"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #60A5FA !important; }
                    li[data-group-label="Navigation Menu"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Navigation Menu"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #A3E635 !important; }
                    li[data-group-label="Access Control"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Access Control"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #F87171 !important; }
                    li[data-group-label="Settings"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Settings"] .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-icon { color: #94A3B8 !important; }

                    /* ========================================================
                       MFF Executive Welcome Hero Banner
                       ======================================================== */
                    .mff-welcome-card {
                        position: relative;
                        overflow: hidden;
                        border-radius: 1.25rem !important;
                        padding: 1.65rem 1.75rem !important;
                        background: linear-gradient(135deg, #0F172A 0%, #162440 58%, #1E293B 100%);
                        border: 1px solid rgba(255, 255, 255, 0.08) !important;
                        box-shadow: 0 14px 32px -12px rgba(15, 23, 42, 0.35);
                        color: #FFFFFF;
                    }

                    .mff-welcome-accent-line {
                        position: absolute;
                        top: 0;
                        left: 0;
                        right: 0;
                        height: 3px;
                        background: linear-gradient(90deg, #2AAC59 0%, #EF7F2E 50%, #2AAC59 100%);
                    }

                    .mff-welcome-orb-1 {
                        position: absolute;
                        top: -4rem;
                        right: -2rem;
                        width: 16rem;
                        height: 16rem;
                        border-radius: 9999px;
                        background: radial-gradient(circle, rgba(239, 127, 46, 0.24) 0%, transparent 70%);
                        pointer-events: none;
                    }

                    .mff-welcome-orb-2 {
                        position: absolute;
                        bottom: -4.5rem;
                        right: 12rem;
                        width: 13rem;
                        height: 13rem;
                        border-radius: 9999px;
                        background: radial-gradient(circle, rgba(42, 172, 89, 0.18) 0%, transparent 70%);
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
                        border-radius: 1rem;
                        object-fit: cover;
                        border: 2px solid rgba(239, 127, 46, 0.55);
                        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.35);
                    }

                    .mff-avatar-initial {
                        width: 3.5rem;
                        height: 3.5rem;
                        border-radius: 1rem;
                        background: linear-gradient(135deg, #EF7F2E 0%, #D96B1D 100%);
                        color: #ffffff;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-family: var(--mff-font-display);
                        font-weight: 800;
                        font-size: 1.4rem;
                        box-shadow: 0 6px 16px rgba(239, 127, 46, 0.4);
                    }

                    .mff-status-dot {
                        position: absolute;
                        bottom: -2px;
                        right: -2px;
                        width: 0.9rem;
                        height: 0.9rem;
                        border-radius: 9999px;
                        background-color: #2AAC59;
                        border: 2.5px solid #0F172A;
                    }

                    .mff-user-info {
                        display: flex;
                        flex-direction: column;
                        gap: 0.3rem;
                    }

                    .mff-user-title-row {
                        display: flex;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 0.625rem;
                    }

                    .mff-welcome-name {
                        font-family: var(--mff-font-display) !important;
                        font-size: 1.45rem;
                        font-weight: 700;
                        color: #FFFFFF;
                        letter-spacing: -0.02em;
                        margin: 0;
                        line-height: 1.2;
                    }

                    .mff-role-pill {
                        display: inline-flex;
                        align-items: center;
                        padding: 0.2rem 0.65rem;
                        border-radius: 9999px;
                        font-family: var(--mff-font-display);
                        font-size: 0.72rem;
                        font-weight: 700;
                        letter-spacing: 0.03em;
                        background: rgba(239, 127, 46, 0.18);
                        color: #FDBA74;
                        border: 1px solid rgba(239, 127, 46, 0.35);
                    }

                    .mff-meta-row {
                        display: flex;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 0.625rem;
                        font-size: 0.79rem;
                        color: #94A3B8;
                    }

                    .mff-meta-dot {
                        opacity: 0.45;
                    }

                    .mff-badges-row {
                        display: flex;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 0.5rem;
                    }

                    .mff-status-chip {
                        display: inline-flex;
                        align-items: center;
                        gap: 0.4rem;
                        padding: 0.4rem 0.8rem;
                        border-radius: 0.75rem;
                        font-family: var(--mff-font-display);
                        font-size: 0.78rem;
                        font-weight: 600;
                        background: rgba(255, 255, 255, 0.08);
                        border: 1px solid rgba(255, 255, 255, 0.12);
                        color: #E2E8F0;
                        text-decoration: none !important;
                        transition: all 0.16s ease;
                    }

                    .mff-status-chip:hover {
                        background: rgba(255, 255, 255, 0.14);
                        transform: translateY(-1px);
                    }

                    .mff-status-chip--danger {
                        background: rgba(244, 63, 94, 0.16);
                        border-color: rgba(251, 113, 133, 0.35);
                        color: #FDA4AF;
                    }

                    .mff-status-chip--warning {
                        background: rgba(245, 158, 11, 0.16);
                        border-color: rgba(251, 191, 36, 0.35);
                        color: #FDE68A;
                    }

                    .mff-status-chip--info {
                        background: rgba(14, 165, 233, 0.16);
                        border-color: rgba(56, 189, 248, 0.32);
                        color: #BAE6FD;
                    }

                    .mff-actions-bar {
                        position: relative;
                        z-index: 1;
                        margin-top: 1.35rem;
                        padding-top: 1.1rem;
                        border-top: 1px solid rgba(255, 255, 255, 0.1);
                        display: flex;
                        flex-direction: column;
                        gap: 0.75rem;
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
                        gap: 0.45rem;
                    }

                    .mff-actions-label {
                        font-family: var(--mff-font-display);
                        font-size: 0.7rem;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 0.08em;
                        color: #94A3B8;
                        margin-right: 0.15rem;
                        white-space: nowrap;
                    }

                    .mff-quick-btn {
                        display: inline-flex;
                        align-items: center;
                        gap: 0.35rem;
                        padding: 0.42rem 0.72rem;
                        border-radius: 0.625rem;
                        font-family: var(--mff-font-display);
                        font-size: 0.76rem;
                        font-weight: 600;
                        background: rgba(255, 255, 255, 0.08);
                        border: 1px solid rgba(255, 255, 255, 0.13);
                        color: #F1F5F9;
                        text-decoration: none !important;
                        white-space: nowrap;
                        flex-shrink: 0;
                        transition: all 0.16s ease;
                    }

                    .mff-quick-btn:hover {
                        background: rgba(255, 255, 255, 0.16);
                        border-color: rgba(239, 127, 46, 0.45);
                        color: #FFFFFF;
                        transform: translateY(-1px);
                    }

                    .mff-quick-btn--primary {
                        background: linear-gradient(135deg, #EF7F2E 0%, #D96B1D 100%);
                        border-color: transparent;
                        color: #FFFFFF;
                        box-shadow: 0 6px 16px -4px rgba(239, 127, 46, 0.5);
                    }

                    .mff-quick-btn--primary:hover {
                        background: linear-gradient(135deg, #F38E43 0%, #E07424 100%);
                        box-shadow: 0 8px 20px -4px rgba(239, 127, 46, 0.6);
                    }

                    /* ========================================================
                       Elevated KPI Stat Cards, Charts & Tables
                       ======================================================== */
                    .fi-wi-stats-overview-stat {
                        position: relative;
                        overflow: hidden;
                        border-radius: 1.15rem !important;
                        background: #FFFFFF !important;
                        border: 1px solid rgba(226, 232, 240, 0.9) !important;
                        box-shadow: 0 2px 10px -2px rgba(15, 23, 42, 0.04) !important;
                        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease !important;
                    }

                    .fi-wi-stats-overview-stat::before {
                        content: "";
                        position: absolute;
                        top: 0;
                        left: 0;
                        right: 0;
                        height: 3px;
                        background: linear-gradient(90deg, #EF7F2E, #F59E0B);
                        opacity: 0.9;
                    }

                    .fi-wi-stats-overview-stat.mff-stat-blue::before {
                        background: linear-gradient(90deg, #0EA5E9, #38BDF8);
                    }

                    .fi-wi-stats-overview-stat.mff-stat-green::before {
                        background: linear-gradient(90deg, #2AAC59, #34D399);
                    }

                    .fi-wi-stats-overview-stat.mff-stat-purple::before {
                        background: linear-gradient(90deg, #8B5CF6, #A78BFA);
                    }

                    .fi-wi-stats-overview-stat:hover {
                        transform: translateY(-3px);
                        border-color: rgba(239, 127, 46, 0.35) !important;
                        box-shadow: 0 14px 28px -10px rgba(15, 23, 42, 0.1) !important;
                    }

                    .dark .fi-wi-stats-overview-stat {
                        background: #0F172A !important;
                        border-color: rgba(51, 65, 85, 0.75) !important;
                    }

                    .dark .fi-wi-stats-overview-stat:hover {
                        box-shadow: 0 14px 28px -8px rgba(0, 0, 0, 0.45) !important;
                    }

                    .fi-wi-stats-overview-stat-label {
                        font-family: var(--mff-font-display) !important;
                        font-size: 0.78rem !important;
                        font-weight: 600 !important;
                        letter-spacing: 0.02em !important;
                        color: #64748B !important;
                    }

                    .dark .fi-wi-stats-overview-stat-label {
                        color: #94A3B8 !important;
                    }

                    .fi-wi-stats-overview-stat-value {
                        font-family: var(--mff-font-display) !important;
                        font-size: 2rem !important;
                        font-weight: 800 !important;
                        letter-spacing: -0.03em !important;
                        line-height: 1.15 !important;
                    }

                    .fi-wi-stats-overview-stat-description {
                        font-size: 0.78rem !important;
                        font-weight: 600 !important;
                    }

                    /* Sections, Charts & Table Cards */
                    .fi-section,
                    .fi-ta-ctn {
                        border-radius: 1.15rem !important;
                        border: 1px solid rgba(226, 232, 240, 0.9) !important;
                        box-shadow: 0 2px 10px -2px rgba(15, 23, 42, 0.04) !important;
                    }

                    .dark .fi-section,
                    .dark .fi-ta-ctn {
                        border-color: rgba(51, 65, 85, 0.75) !important;
                    }

                    .fi-section-header-heading,
                    .fi-ta-header-heading {
                        font-family: var(--mff-font-display) !important;
                        font-weight: 700 !important;
                        letter-spacing: -0.015em !important;
                    }

                    /* Table headers & hover */
                    .fi-ta-header-cell {
                        font-family: var(--mff-font-display) !important;
                        font-size: 0.75rem !important;
                        letter-spacing: 0.04em !important;
                        font-weight: 600 !important;
                    }

                    .fi-ta-table tr.fi-ta-row {
                        transition: background-color 0.15s ease;
                    }

                    .fi-ta-table tr.fi-ta-row:hover {
                        background-color: rgba(248, 250, 252, 0.9) !important;
                    }

                    .dark .fi-ta-table tr.fi-ta-row:hover {
                        background-color: rgba(30, 41, 59, 0.45) !important;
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

                    .fi-section-header-description {
                        font-size: 12px !important;
                        line-height: 1.4 !important;
                        color: #94a3b8 !important;
                    }

                    /* Polished scrollbars */
                    ::-webkit-scrollbar {
                        width: 6px;
                        height: 6px;
                    }
                    ::-webkit-scrollbar-track {
                        background: transparent;
                    }
                    ::-webkit-scrollbar-thumb {
                        background: rgba(148, 163, 184, 0.35);
                        border-radius: 9999px;
                    }
                    ::-webkit-scrollbar-thumb:hover {
                        background: rgba(148, 163, 184, 0.6);
                    }
                </style>'
            )
            ->renderHook(
                PanelsRenderHook::SIDEBAR_NAV_END,
                function (): string {
                    $nonce = Vite::cspNonce();
                    $nonceAttr = filled($nonce) ? ' nonce="'.e($nonce).'"' : '';

                    return '<script'.$nonceAttr.'>
                        (function () {
                            const getCollapsibleGroups = () => Array.from(
                                document.querySelectorAll(".fi-main-sidebar .fi-sidebar-group.fi-collapsible[data-group-label]")
                            ).filter((group) => Boolean(group.dataset.groupLabel));

                            const computeCollapsedGroups = () => {
                                const groups = getCollapsibleGroups();
                                const activeGroup = groups.find((group) => group.classList.contains("fi-active"));
                                const activeLabel = activeGroup ? activeGroup.dataset.groupLabel : null;

                                return groups
                                    .map((group) => group.dataset.groupLabel)
                                    .filter((label) => label !== activeLabel);
                            };

                            const applyDomState = (collapsed) => {
                                getCollapsibleGroups().forEach((group) => {
                                    const items = group.querySelector(".fi-sidebar-group-items");
                                    const isCollapsed = collapsed.includes(group.dataset.groupLabel);

                                    group.classList.toggle("fi-collapsed", isCollapsed);

                                    if (items) {
                                        items.style.display = isCollapsed ? "none" : "";
                                    }
                                });
                            };

                            const syncSidebarAccordion = () => {
                                const collapsed = computeCollapsedGroups();

                                try {
                                    localStorage.setItem("collapsedGroups", JSON.stringify(collapsed));
                                } catch (e) {}

                                applyDomState(collapsed);

                                if (window.Alpine && typeof window.Alpine.store === "function") {
                                    const sidebar = window.Alpine.store("sidebar");

                                    if (sidebar) {
                                        sidebar.collapsedGroups = collapsed;

                                        if (! sidebar.__mffAccordionBound) {
                                            sidebar.__mffAccordionBound = true;
                                            sidebar.toggleCollapsedGroup = function (group) {
                                                const allLabels = getCollapsibleGroups().map((el) => el.dataset.groupLabel);
                                                const current = Array.isArray(this.collapsedGroups) ? this.collapsedGroups : [];
                                                const isCurrentlyCollapsed = current.includes(group);

                                                if (isCurrentlyCollapsed) {
                                                    this.collapsedGroups = allLabels.filter((label) => label !== group);
                                                } else {
                                                    this.collapsedGroups = Array.from(new Set([...current, group]));
                                                }
                                            };
                                        }
                                    }
                                }
                            };

                            syncSidebarAccordion();

                            if (! window.__mffSidebarAccordionListenersBound) {
                                window.__mffSidebarAccordionListenersBound = true;
                                document.addEventListener("alpine:initialized", syncSidebarAccordion);
                                document.addEventListener("livewire:navigated", syncSidebarAccordion);
                            }
                        })();
                    </script>';
                }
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
