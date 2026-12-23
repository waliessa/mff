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
            ->sidebarWidth('17.5rem')
            ->maxContentWidth(Width::ScreenTwoExtraLarge)
            ->font('Plus Jakarta Sans')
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
                    @import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&display=swap");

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

                    /* ========================================================
                       Refined Dashboard Sidebar: Typography & Colored Icons
                       ======================================================== */
                    .fi-sidebar,
                    .fi-sidebar-nav,
                    .fi-sidebar-item,
                    .fi-sidebar-group {
                        font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif !important;
                    }

                    /* Sidebar Group Headers: Clean, Modern, Elegant */
                    .fi-sidebar-group-label {
                        font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif !important;
                        font-size: 0.6875rem !important; /* 11px */
                        font-weight: 700 !important;
                        letter-spacing: 0.08em !important;
                        text-transform: uppercase !important;
                        color: #64748b !important;
                        padding-top: 0.25rem !important;
                        padding-bottom: 0.25rem !important;
                        transition: color 0.15s ease !important;
                    }
                    .dark .fi-sidebar-group-label {
                        color: #94a3b8 !important;
                    }
                    .fi-sidebar-group:hover .fi-sidebar-group-label {
                        color: #1e293b !important;
                    }
                    .dark .fi-sidebar-group:hover .fi-sidebar-group-label {
                        color: #f1f5f9 !important;
                    }

                    /* Sidebar Navigation Item Labels */
                    .fi-sidebar-item-label {
                        font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif !important;
                        font-size: 0.835rem !important; /* ~13.5px */
                        font-weight: 500 !important;
                        letter-spacing: -0.01em !important;
                        line-height: 1.35 !important;
                        color: #334155 !important;
                        transition: all 0.15s ease !important;
                    }
                    .dark .fi-sidebar-item-label {
                        color: #cbd5e1 !important;
                    }
                    .fi-sidebar-item-btn:hover .fi-sidebar-item-label {
                        color: #0f172a !important;
                        font-weight: 600 !important;
                    }
                    .dark .fi-sidebar-item-btn:hover .fi-sidebar-item-label {
                        color: #ffffff !important;
                    }

                    /* Active Item Typography & Subtle Accent Highlight */
                    .fi-sidebar-item.fi-active .fi-sidebar-item-label,
                    .fi-sidebar-item-btn[aria-current="page"] .fi-sidebar-item-label {
                        font-weight: 700 !important;
                        color: #EF7F2E !important;
                    }
                    .dark .fi-sidebar-item.fi-active .fi-sidebar-item-label,
                    .dark .fi-sidebar-item-btn[aria-current="page"] .fi-sidebar-item-label {
                        color: #FB923C !important;
                    }
                    .fi-sidebar-item.fi-active .fi-sidebar-item-btn,
                    .fi-sidebar-item-btn[aria-current="page"] {
                        background: linear-gradient(90deg, rgba(239, 127, 46, 0.12) 0%, rgba(239, 127, 46, 0.03) 100%) !important;
                        border-left: 3px solid #EF7F2E !important;
                        border-radius: 0 0.5rem 0.5rem 0 !important;
                    }
                    .dark .fi-sidebar-item.fi-active .fi-sidebar-item-btn,
                    .dark .fi-sidebar-item-btn[aria-current="page"] {
                        background: linear-gradient(90deg, rgba(239, 127, 46, 0.22) 0%, rgba(239, 127, 46, 0.06) 100%) !important;
                        border-left: 3px solid #FB923C !important;
                    }

                    /* --------------------------------------------------------
                       Vibrant Color in Sidebar Icons
                       -------------------------------------------------------- */
                    .fi-sidebar-item-icon {
                        width: 1.25rem !important;
                        height: 1.25rem !important;
                        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.2s ease, color 0.15s ease !important;
                    }
                    .fi-sidebar-group-btn > svg:first-child {
                        width: 1.15rem !important;
                        height: 1.15rem !important;
                        margin-right: 0.25rem !important;
                        transition: transform 0.2s ease, color 0.15s ease !important;
                    }

                    /* Hover pop animation */
                    .fi-sidebar-item-btn:hover .fi-sidebar-item-icon {
                        transform: scale(1.15) !important;
                        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.15)) !important;
                    }
                    .fi-sidebar-item.fi-active .fi-sidebar-item-icon,
                    .fi-sidebar-item-btn[aria-current="page"] .fi-sidebar-item-icon {
                        transform: scale(1.1) !important;
                        filter: drop-shadow(0 2px 6px currentColor) !important;
                    }

                    /* Dashboard Icon (Home) */
                    a[href$="/admin"] .fi-sidebar-item-icon,
                    a[href$="/admin/"] .fi-sidebar-item-icon {
                        color: #EF7F2E !important; /* MFF Brand Orange */
                    }
                    .dark a[href$="/admin"] .fi-sidebar-item-icon,
                    .dark a[href$="/admin/"] .fi-sidebar-item-icon {
                        color: #FB923C !important;
                    }

                    /* Careers Section (Jobs & Applications) */
                    li[data-group-label="Careers Section"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Careers Section"] .fi-sidebar-item-icon,
                    a[href*="/job-listings"] .fi-sidebar-item-icon {
                        color: #10B981 !important; /* Emerald Green */
                    }
                    a[href*="/job-applications"] .fi-sidebar-item-icon {
                        color: #EF7F2E !important; /* MFF Orange */
                    }
                    .dark li[data-group-label="Careers Section"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="Careers Section"] .fi-sidebar-item-icon,
                    .dark a[href*="/job-listings"] .fi-sidebar-item-icon {
                        color: #34D399 !important;
                    }
                    .dark a[href*="/job-applications"] .fi-sidebar-item-icon {
                        color: #FB923C !important;
                    }

                    /* Academic Management (Calendar & Events) */
                    li[data-group-label="Academic Management"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Academic Management"] .fi-sidebar-item-icon,
                    a[href*="/academic-events"] .fi-sidebar-item-icon {
                        color: #6366F1 !important; /* Indigo */
                    }
                    .dark li[data-group-label="Academic Management"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="Academic Management"] .fi-sidebar-item-icon,
                    .dark a[href*="/academic-events"] .fi-sidebar-item-icon {
                        color: #818CF8 !important;
                    }

                    /* Academic Programs */
                    li[data-group-label="Academic Programs"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Academic Programs"] .fi-sidebar-item-icon,
                    a[href*="/programs"] .fi-sidebar-item-icon,
                    a[href*="/program-categories"] .fi-sidebar-item-icon,
                    a[href*="/program-details"] .fi-sidebar-item-icon {
                        color: #0284C7 !important; /* Ocean Sky Blue */
                    }
                    .dark li[data-group-label="Academic Programs"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="Academic Programs"] .fi-sidebar-item-icon,
                    .dark a[href*="/programs"] .fi-sidebar-item-icon {
                        color: #38BDF8 !important;
                    }

                    /* Website Management */
                    li[data-group-label="Website Management"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Website Management"] .fi-sidebar-item-icon {
                        color: #0D9488 !important; /* Teal */
                    }
                    .dark li[data-group-label="Website Management"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="Website Management"] .fi-sidebar-item-icon {
                        color: #2DD4BF !important;
                    }
                    /* Specific Website Management Items */
                    a[href*="/gallery-categories"] .fi-sidebar-item-icon,
                    a[href*="/gallery-images"] .fi-sidebar-item-icon {
                        color: #8B5CF6 !important; /* Purple for Gallery */
                    }
                    .dark a[href*="/gallery-categories"] .fi-sidebar-item-icon,
                    .dark a[href*="/gallery-images"] .fi-sidebar-item-icon {
                        color: #A78BFA !important;
                    }
                    a[href*="/alumnis"] .fi-sidebar-item-icon,
                    a[href*="/alumni-registrations"] .fi-sidebar-item-icon {
                        color: #2AAC59 !important; /* Brand Green for Alumni */
                    }
                    .dark a[href*="/alumnis"] .fi-sidebar-item-icon,
                    .dark a[href*="/alumni-registrations"] .fi-sidebar-item-icon {
                        color: #4ADE80 !important;
                    }
                    a[href*="/school-facilities"] .fi-sidebar-item-icon {
                        color: #06B6D4 !important; /* Cyan for Facilities */
                    }
                    .dark a[href*="/school-facilities"] .fi-sidebar-item-icon {
                        color: #22D3EE !important;
                    }
                    a[href*="/sliders"] .fi-sidebar-item-icon {
                        color: #F59E0B !important; /* Amber for Hero Sliders */
                    }
                    .dark a[href*="/sliders"] .fi-sidebar-item-icon {
                        color: #FBBF24 !important;
                    }
                    a[href*="/partners"] .fi-sidebar-item-icon {
                        color: #3B82F6 !important; /* Blue for Partners */
                    }
                    .dark a[href*="/partners"] .fi-sidebar-item-icon {
                        color: #60A5FA !important;
                    }
                    a[href*="/contact-messages"] .fi-sidebar-item-icon {
                        color: #EC4899 !important; /* Pink for Contact Messages */
                    }
                    .dark a[href*="/contact-messages"] .fi-sidebar-item-icon {
                        color: #F472B6 !important;
                    }
                    a[href*="/downloads"] .fi-sidebar-item-icon {
                        color: #6366F1 !important; /* Indigo for Downloads */
                    }
                    .dark a[href*="/downloads"] .fi-sidebar-item-icon {
                        color: #818CF8 !important;
                    }

                    /* Donation Section */
                    li[data-group-label="Donation Section"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Donation Section"] .fi-sidebar-item-icon,
                    a[href*="/donation"] .fi-sidebar-item-icon,
                    a[href*="/manage-donation-page"] .fi-sidebar-item-icon {
                        color: #F59E0B !important; /* Warm Gold / Amber */
                    }
                    .dark li[data-group-label="Donation Section"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="Donation Section"] .fi-sidebar-item-icon,
                    .dark a[href*="/donation"] .fi-sidebar-item-icon {
                        color: #FBBF24 !important;
                    }

                    /* Volunteer Section */
                    li[data-group-label="Volunteer Section"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Volunteer Section"] .fi-sidebar-item-icon,
                    a[href*="/volunteer"] .fi-sidebar-item-icon {
                        color: #F43F5E !important; /* Rose / Coral */
                    }
                    .dark li[data-group-label="Volunteer Section"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="Volunteer Section"] .fi-sidebar-item-icon,
                    .dark a[href*="/volunteer"] .fi-sidebar-item-icon {
                        color: #FB7185 !important;
                    }

                    /* Posts (Blog & News) */
                    li[data-group-label="Posts"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Posts"] .fi-sidebar-item-icon,
                    a[href*="/posts"] .fi-sidebar-item-icon,
                    a[href*="/post-categories"] .fi-sidebar-item-icon {
                        color: #EA580C !important; /* Editorial Orange */
                    }
                    .dark li[data-group-label="Posts"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="Posts"] .fi-sidebar-item-icon,
                    .dark a[href*="/posts"] .fi-sidebar-item-icon {
                        color: #FB923C !important;
                    }

                    /* About Page */
                    li[data-group-label="About Page"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="About Page"] .fi-sidebar-item-icon,
                    a[href*="/about-"] .fi-sidebar-item-icon,
                    a[href*="/team-members"] .fi-sidebar-item-icon,
                    a[href*="/accreditations"] .fi-sidebar-item-icon,
                    a[href*="/organogram-nodes"] .fi-sidebar-item-icon,
                    a[href*="/history-milestones"] .fi-sidebar-item-icon {
                        color: #8B5CF6 !important; /* Royal Violet */
                    }
                    .dark li[data-group-label="About Page"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="About Page"] .fi-sidebar-item-icon,
                    .dark a[href*="/about-"] .fi-sidebar-item-icon {
                        color: #A78BFA !important;
                    }

                    /* Reports */
                    li[data-group-label="Reports"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Reports"] .fi-sidebar-item-icon,
                    a[href*="/annual-reports"] .fi-sidebar-item-icon {
                        color: #06B6D4 !important; /* Cyan */
                    }
                    .dark li[data-group-label="Reports"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="Reports"] .fi-sidebar-item-icon,
                    .dark a[href*="/annual-reports"] .fi-sidebar-item-icon {
                        color: #22D3EE !important;
                    }

                    /* Pages */
                    li[data-group-label="Pages"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Pages"] .fi-sidebar-item-icon,
                    a[href*="/custom-pages"] .fi-sidebar-item-icon {
                        color: #3B82F6 !important; /* Azure Blue */
                    }
                    .dark li[data-group-label="Pages"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="Pages"] .fi-sidebar-item-icon,
                    .dark a[href*="/custom-pages"] .fi-sidebar-item-icon {
                        color: #60A5FA !important;
                    }

                    /* Navigation Menu */
                    li[data-group-label="Navigation Menu"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Navigation Menu"] .fi-sidebar-item-icon,
                    a[href*="/menus"] .fi-sidebar-item-icon,
                    a[href*="/menu-items"] .fi-sidebar-item-icon {
                        color: #84CC16 !important; /* Lime Green */
                    }
                    .dark li[data-group-label="Navigation Menu"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="Navigation Menu"] .fi-sidebar-item-icon,
                    .dark a[href*="/menus"] .fi-sidebar-item-icon {
                        color: #A3E635 !important;
                    }

                    /* Access Control (Shield & Users) */
                    li[data-group-label="Access Control"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Access Control"] .fi-sidebar-item-icon,
                    a[href*="/users"] .fi-sidebar-item-icon,
                    a[href*="/roles"] .fi-sidebar-item-icon,
                    a[href*="/permissions"] .fi-sidebar-item-icon {
                        color: #EF4444 !important; /* Crimson Security Red */
                    }
                    .dark li[data-group-label="Access Control"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="Access Control"] .fi-sidebar-item-icon,
                    .dark a[href*="/users"] .fi-sidebar-item-icon {
                        color: #F87171 !important;
                    }

                    /* Settings & Theme Options */
                    li[data-group-label="Settings"] .fi-sidebar-group-btn > svg:first-child,
                    li[data-group-label="Settings"] .fi-sidebar-item-icon,
                    a[href*="/manage-settings"] .fi-sidebar-item-icon {
                        color: #64748B !important; /* Steel Slate */
                    }
                    a[href*="/manage-theme-options"] .fi-sidebar-item-icon {
                        color: #EC4899 !important; /* Theme Pink */
                    }
                    .dark li[data-group-label="Settings"] .fi-sidebar-group-btn > svg:first-child,
                    .dark li[data-group-label="Settings"] .fi-sidebar-item-icon,
                    .dark a[href*="/manage-settings"] .fi-sidebar-item-icon {
                        color: #94A3B8 !important;
                    }
                    .dark a[href*="/manage-theme-options"] .fi-sidebar-item-icon {
                        color: #F472B6 !important;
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
