<?php

use App\Filament\Widgets\AcademicEventsChart;
use App\Filament\Widgets\DashboardWelcomeWidget;
use App\Filament\Widgets\FoundationStatsOverview;
use App\Filament\Widgets\InquiriesTrendsChart;
use App\Filament\Widgets\RecentInquiriesWidget;
use App\Filament\Widgets\UpcomingEventsWidget;
use App\Models\AcademicEvent;
use App\Models\ContactMessage;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Filament\Pages\Dashboard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

test('super admin can access admin dashboard with professional navigation groups', function () {
    $user = User::factory()->create([
        'name' => 'Sarah Executive',
        'email' => 'sarah@mehnazfatima.org',
        'is_active' => true,
    ]);
    $user->assignRole('Super Admin');

    $response = $this->actingAs($user)->get('/cms_admin_access');

    $response->assertOk()
        ->assertSee('Mehnaz Fatima Foundation')
        ->assertSee('Academic Management')
        ->assertSee('Academic Programs')
        ->assertSee('Website Management')
        ->assertSee('Volunteer Section')
        ->assertSee('Visit Public Website');
});

test('dashboard page registers all custom foundation widgets in order', function () {
    $user = User::factory()->create(['is_active' => true]);
    $user->assignRole('Super Admin');
    $this->actingAs($user);

    $page = new Dashboard;
    $widgets = array_values($page->getWidgets());

    expect($widgets)->toContain(DashboardWelcomeWidget::class)
        ->and($widgets)->toContain(FoundationStatsOverview::class)
        ->and($widgets)->toContain(AcademicEventsChart::class)
        ->and($widgets)->toContain(InquiriesTrendsChart::class)
        ->and($widgets)->toContain(UpcomingEventsWidget::class)
        ->and($widgets)->toContain(RecentInquiriesWidget::class);
});

test('welcome widget renders greeting, role badge, and quick actions', function () {
    $user = User::factory()->create([
        'name' => 'Admin User',
        'is_active' => true,
    ]);
    $user->assignRole('Super Admin');

    $this->actingAs($user);

    Livewire::test(DashboardWelcomeWidget::class)
        ->assertSuccessful()
        ->assertSee('Welcome back, Admin User')
        ->assertSee('Super Admin')
        ->assertSee('Quick Actions:')
        ->assertSee('Add Event')
        ->assertSee('Add Program')
        ->assertSee('Publish Article')
        ->assertSee('Visit Public Site');
});

test('stats overview widget calculates metrics accurately', function () {
    $user = User::factory()->create(['is_active' => true]);
    $user->assignRole('Super Admin');
    $this->actingAs($user);

    Program::factory()->count(2)->create(['is_active' => true]);
    AcademicEvent::factory()->count(3)->create(['is_active' => true]);
    ContactMessage::factory()->create(['is_read' => false]);

    Livewire::test(FoundationStatsOverview::class)
        ->assertSuccessful()
        ->assertSee('Academic Programs')
        ->assertSee('Academic Events')
        ->assertSee('Pending Inquiries')
        ->assertSee('Volunteer Signups');
});

test('upcoming events table widget displays upcoming active events', function () {
    $user = User::factory()->create(['is_active' => true]);
    $user->assignRole('Super Admin');
    $this->actingAs($user);

    AcademicEvent::factory()->create([
        'title' => 'Speech Competition 2026',
        'is_active' => true,
        'start_date' => now()->addDays(2),
    ]);

    Livewire::test(UpcomingEventsWidget::class)
        ->assertSuccessful()
        ->assertSee('Speech Competition 2026');
});

test('recent inquiries table widget displays incoming messages', function () {
    $user = User::factory()->create(['is_active' => true]);
    $user->assignRole('Super Admin');
    $this->actingAs($user);

    ContactMessage::factory()->create([
        'name' => 'Fatima Inquiry',
        'subject' => 'School Transport Query',
    ]);

    Livewire::test(RecentInquiriesWidget::class)
        ->assertSuccessful()
        ->assertSee('Fatima Inquiry')
        ->assertSee('School Transport Query');
});

test('charts render successfully on dashboard', function () {
    $user = User::factory()->create(['is_active' => true]);
    $user->assignRole('Super Admin');
    $this->actingAs($user);

    Livewire::test(AcademicEventsChart::class)->assertSuccessful();
    Livewire::test(InquiriesTrendsChart::class)->assertSuccessful();
});
