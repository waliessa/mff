<?php

use App\Filament\Pages\ManageTeamPage;
use App\Filament\Resources\TeamMembers\Pages\CreateTeamMember;
use App\Filament\Resources\TeamMembers\Pages\EditTeamMember;
use App\Filament\Resources\TeamMembers\Pages\ListTeamMembers;
use App\Filament\Resources\TeamMembers\Pages\ViewTeamMember;
use App\Models\AnnualReport;
use App\Models\OrganogramNode;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Database\Seeders\TeamMemberSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('public team page can be accessed and displays seeded team members and groups', function () {
    $this->artisan('db:seed', ['--class' => TeamMemberSeeder::class]);

    $response = $this->get('/our-team');

    $response->assertOk()
        ->assertSee('Our team')
        ->assertSee('The People Behind MFF')
        ->assertSee('Patrons')
        ->assertSee('Board members')
        ->assertSee('Founding member')
        ->assertSee('Dr. Zeba Asisali Rasmussen')
        ->assertSee('Mr. Steve Rasmussen')
        ->assertSee('Dr. Aziz Ali Mohammad')
        ->assertSee('Dr. Afreenish Hassan')
        ->assertSee('Mr. Aqueel E. Merchant')
        ->assertSee('Ms. Sonia Malik')
        ->assertSee('Mr. Nadeem Raza')
        ->assertSee('Dr. Kamal Choudhry')
        ->assertSee('View Details');
});

test('/team redirects to /our-team', function () {
    $this->get('/team')
        ->assertRedirect('/our-team');

    $this->get('/about/team')
        ->assertRedirect('/our-team');
});

test('inactive team members are excluded from public page', function () {
    $hiddenMember = TeamMember::factory()->create([
        'name' => 'Secret Inactive Specialist',
        'is_active' => false,
    ]);

    $visibleMember = TeamMember::factory()->create([
        'name' => 'Visible Active Specialist',
        'is_active' => true,
    ]);

    $response = $this->get('/our-team');

    $response->assertOk()
        ->assertSee('Visible Active Specialist')
        ->assertDontSee('Secret Inactive Specialist');
});

test('member card contains full profile attributes for modal view', function () {
    $member = TeamMember::factory()->create([
        'name' => 'Dr. Eleanor Vance',
        'designation' => 'Lead Speech Pathologist',
        'category' => TeamMember::CATEGORY_BOARD,
        'categories' => [TeamMember::CATEGORY_BOARD],
        'qualifications' => 'M.Sc., Speech & Language Pathology',
        'summary' => 'Specializing in early communicative interventions.',
        'bio' => '<p>Dr. Eleanor has worked with neurodivergent children for over 15 years.</p>',
        'is_active' => true,
    ]);

    $response = $this->get('/our-team');

    $response->assertOk()
        ->assertSee('Dr. Eleanor Vance')
        ->assertSee('Lead Speech Pathologist')
        ->assertSee('Specializing in early communicative interventions.')
        ->assertSee('Dr. Eleanor has worked with neurodivergent children for over 15 years.', false);
});

test('admin can access filament team members list', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListTeamMembers::class)
        ->assertSuccessful();
});

test('admin can create a team member with profile fields via filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateTeamMember::class)
        ->fillForm([
            'name' => 'Dr. Tariq Mehmood',
            'slug' => 'dr-tariq-mehmood',
            'designation' => 'Clinical Director',
            'category' => TeamMember::CATEGORY_BOARD,
            'categories' => [TeamMember::CATEGORY_BOARD, TeamMember::CATEGORY_FOUNDING],
            'department' => 'Rehabilitation Center',
            'summary' => 'Directing multidisciplinary clinical therapy operations.',
            'bio' => '<p>Extensive experience in rehabilitation programs.</p>',
            'qualifications' => 'Ph.D., Neurodevelopmental Therapy',
            'email' => 'tariq@mehnazfatima.org',
            'phone' => '+92-5811-455200',
            'expertise_areas' => ['Occupational Therapy', 'Sensory Integration'],
            'achievements' => ['Established Sensory Wing 2020'],
            'sort_order' => 1,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('team_members', [
        'name' => 'Dr. Tariq Mehmood',
        'slug' => 'dr-tariq-mehmood',
        'designation' => 'Clinical Director',
        'category' => TeamMember::CATEGORY_BOARD,
        'department' => 'Rehabilitation Center',
    ]);
});

test('admin can edit a team member via filament', function () {
    $this->actingAs($this->admin);

    $member = TeamMember::factory()->create([
        'name' => 'Old Name Member',
        'designation' => 'Old Designation',
    ]);

    Livewire::test(EditTeamMember::class, ['record' => $member->getRouteKey()])
        ->fillForm([
            'name' => 'Updated Name Member',
            'designation' => 'Senior Director',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('team_members', [
        'id' => $member->id,
        'name' => 'Updated Name Member',
        'designation' => 'Senior Director',
    ]);
});

test('admin can view team member infolist via filament', function () {
    $this->actingAs($this->admin);

    $member = TeamMember::factory()->create([
        'name' => 'Infolist Check Member',
        'designation' => 'Patron Specialist',
        'category' => TeamMember::CATEGORY_PATRONS,
    ]);

    Livewire::test(ViewTeamMember::class, ['record' => $member->getRouteKey()])
        ->assertSuccessful()
        ->assertSee('Infolist Check Member')
        ->assertSee('Patron Specialist');
});

test('organogram and annual reports sections can be toggled on and off via site settings', function () {
    OrganogramNode::create([
        'name' => 'Dr. Test Executive',
        'role' => 'CEO',
        'tier' => OrganogramNode::TIER_CEO,
        'sort_order' => 1,
        'is_active' => true,
    ]);

    AnnualReport::create([
        'year' => '2025',
        'title' => '2025 Comprehensive Audit Report',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $settings = SiteSetting::current();
    $settings->update([
        'team_show_organogram' => true,
        'team_show_annual_reports' => true,
    ]);

    $this->get('/our-team')
        ->assertOk()
        ->assertSee('Dr. Test Executive')
        ->assertSee('2025 Comprehensive Audit Report');

    // Toggle them off
    $settings->update([
        'team_show_organogram' => false,
        'team_show_annual_reports' => false,
    ]);

    $this->get('/our-team')
        ->assertOk()
        ->assertDontSee('Dr. Test Executive')
        ->assertDontSee('2025 Comprehensive Audit Report');
});

test('admin can manage team page settings via filament manage team page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageTeamPage::class)
        ->assertSuccessful()
        ->fillForm([
            'team_show_organogram' => false,
            'team_show_annual_reports' => false,
            'team_hero_title' => 'Leadership & Impact Team',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $settings = SiteSetting::current();
    expect($settings->team_show_organogram)->toBeFalse();
    expect($settings->team_show_annual_reports)->toBeFalse();
    expect($settings->team_hero_title)->toBe('Leadership & Impact Team');
});

test('admin can save team member with parenthesized office phone number', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateTeamMember::class)
        ->fillForm([
            'name' => 'Dr. Zeba Rasmussen',
            'designation' => 'Patron & Founder',
            'category' => TeamMember::CATEGORY_PATRONS,
            'phone' => '+92 (5811) 455-200',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('team_members', [
        'name' => 'Dr. Zeba Rasmussen',
        'phone' => '+92 (5811) 455-200',
    ]);
});
