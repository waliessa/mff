<?php

use App\Filament\Pages\ManageVolunteerPage;
use App\Filament\Resources\VolunteerApplications\Pages\CreateVolunteerApplication;
use App\Filament\Resources\VolunteerApplications\Pages\EditVolunteerApplication;
use App\Filament\Resources\VolunteerApplications\Pages\ListVolunteerApplications;
use App\Filament\Resources\VolunteerRoles\Pages\CreateVolunteerRole;
use App\Filament\Resources\VolunteerRoles\Pages\EditVolunteerRole;
use App\Filament\Resources\VolunteerRoles\Pages\ListVolunteerRoles;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Models\VolunteerRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('admin can access filament volunteer page settings', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageVolunteerPage::class)
        ->assertSuccessful()
        ->assertSee('Volunteer Page Settings')
        ->assertSee('Hero & Breadcrumb')
        ->assertSee('Why Volunteer')
        ->assertSee('How It Works')
        ->assertSee('Volunteer Roles')
        ->assertSee('Requirements & Benefits')
        ->assertSee('Cloudflare Turnstile');
});

test('admin can access volunteer roles list and create pages in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListVolunteerRoles::class)
        ->assertSuccessful();

    Livewire::test(CreateVolunteerRole::class)
        ->assertSuccessful();
});

test('admin can access volunteer applications list and create pages in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListVolunteerApplications::class)
        ->assertSuccessful();

    Livewire::test(CreateVolunteerApplication::class)
        ->assertSuccessful();
});

test('admin can create a volunteer role in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateVolunteerRole::class)
        ->fillForm([
            'title' => 'Digital Literacy Mentor',
            'badge' => 'Technology & IT',
            'description' => 'Guide senior students and teachers on modern assistive software tools.',
            'color' => 'orange',
            'icon' => 'academic-cap',
            'sort_order' => 5,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('volunteer_roles', [
        'title' => 'Digital Literacy Mentor',
        'badge' => 'Technology & IT',
        'color' => 'orange',
        'is_active' => true,
    ]);
});

test('admin can edit an existing volunteer role in filament', function () {
    $this->actingAs($this->admin);

    $role = VolunteerRole::factory()->create([
        'title' => 'Original Role Title',
        'badge' => 'General',
        'description' => 'Original description for role testing.',
        'color' => 'orange',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    Livewire::test(EditVolunteerRole::class, ['record' => $role->getKey()])
        ->fillForm([
            'title' => 'Updated Role Title',
            'badge' => 'Updated Focus',
            'color' => 'green',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('volunteer_roles', [
        'id' => $role->id,
        'title' => 'Updated Role Title',
        'badge' => 'Updated Focus',
        'color' => 'green',
    ]);
});

test('admin can update volunteer application status and notes in filament', function () {
    $this->actingAs($this->admin);

    $application = VolunteerApplication::factory()->create([
        'full_name' => 'Ali Raza',
        'email' => 'ali.raza@example.com',
        'status' => 'pending',
        'notes' => null,
    ]);

    Livewire::test(EditVolunteerApplication::class, ['record' => $application->getKey()])
        ->fillForm([
            'status' => 'accepted',
            'notes' => 'Orientation scheduled for next Monday at 10 AM.',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('volunteer_applications', [
        'id' => $application->id,
        'status' => 'accepted',
        'notes' => 'Orientation scheduled for next Monday at 10 AM.',
    ]);
});

test('admin can update volunteer page settings and see changes on frontend', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageVolunteerPage::class)
        ->fillForm([
            'hero_title' => 'Join the MFF Volunteer Movement',
            'hero_subtitle' => 'Custom test subtitle for MFF volunteer community.',
            'hero_breadcrumb_label' => 'Volunteer Guild',
            'why_kicker' => 'CORE VALUE & IMPACT',
            'why_title' => 'Why Your Help Matters',
            'why_description' => 'Dedicated volunteers power our inclusive mission across the region.',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('volunteer_settings', [
        'hero_title' => 'Join the MFF Volunteer Movement',
        'hero_breadcrumb_label' => 'Volunteer Guild',
        'why_kicker' => 'CORE VALUE & IMPACT',
        'why_title' => 'Why Your Help Matters',
    ]);

    $response = $this->get('/volunteer');
    $response->assertOk();
    $response->assertSee('Join the MFF Volunteer Movement');
    $response->assertSee('Volunteer Guild');
    $response->assertSee('CORE VALUE & IMPACT');
    $response->assertSee('Why Your Help Matters');
});

test('admin can configure cloudflare turnstile in volunteer page settings', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageVolunteerPage::class)
        ->fillForm([
            'turnstile_enabled' => true,
            'turnstile_site_key' => '0x4AAAAAA_VOLUNTEER_KEY',
            'turnstile_secret_key' => '0x4AAAAAA_VOLUNTEER_SECRET',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('volunteer_settings', [
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAA_VOLUNTEER_KEY',
        'turnstile_secret_key' => '0x4AAAAAA_VOLUNTEER_SECRET',
    ]);
});

test('unauthenticated user cannot access volunteer backend pages', function () {
    $this->get('/cms_admin_access/volunteer-page-settings')
        ->assertRedirect('/cms_admin_access/login');

    $this->get('/cms_admin_access/volunteer-roles')
        ->assertRedirect('/cms_admin_access/login');

    $this->get('/cms_admin_access/volunteer-applications')
        ->assertRedirect('/cms_admin_access/login');
});
