<?php

use App\Filament\Pages\ManageTeamPage;
use App\Filament\Resources\TeamCategories\Pages\CreateTeamCategory;
use App\Filament\Resources\TeamCategories\Pages\EditTeamCategory;
use App\Filament\Resources\TeamCategories\Pages\ListTeamCategories;
use App\Filament\Resources\TeamMembers\Pages\CreateTeamMember;
use App\Filament\Resources\TeamMembers\Pages\EditTeamMember;
use App\Filament\Resources\TeamMembers\Pages\ListTeamMembers;
use App\Filament\Resources\TeamMembers\Pages\ViewTeamMember;
use App\Models\AnnualReport;
use App\Models\OrganogramNode;
use App\Models\SiteSetting;
use App\Models\TeamCategory;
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

test('public team page can be accessed and displays seeded team categories and members', function () {
    $this->artisan('db:seed', ['--class' => TeamMemberSeeder::class]);

    $response = $this->get('/our-team');

    $response->assertOk()
        ->assertSee('Our Team')
        ->assertSee('The People Behind MFF')
        ->assertSee('Patrons')
        ->assertSee('Board Members')
        ->assertSee('Founding Members')
        ->assertSee('All Categories')
        ->assertSee('Dr. Zeba Asisali Rasmussen')
        ->assertSee('Mr. Steve Rasmussen')
        ->assertSee('Dr. Aziz Ali Mohammad')
        ->assertSee('Dr. Afreenish Hassan')
        ->assertSee('Mr. Aqueel E. Merchant')
        ->assertSee('Ms. Sonia Malik')
        ->assertSee('Mr. Nadeem Raza')
        ->assertSee('Dr. Kamal Choudhry')
        ->assertSee('View Profile')
        ->assertDontSee('openProfile(', false);
});

test('public team page displays custom active team categories and hides inactive categories', function () {
    $activeCategory = TeamCategory::factory()->create([
        'name' => 'Advisory Council',
        'slug' => 'advisory-council',
        'description' => 'Strategic advisors supporting our mission.',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $inactiveCategory = TeamCategory::factory()->inactive()->create([
        'name' => 'Archived Committee',
        'slug' => 'archived-committee',
        'sort_order' => 2,
    ]);

    TeamMember::factory()->inCategory($activeCategory)->create([
        'name' => 'Dr. Farah Qureshi',
        'designation' => 'Senior Advisor',
        'is_active' => true,
    ]);

    TeamMember::factory()->inCategory($inactiveCategory)->create([
        'name' => 'Mr. Hidden Committee Member',
        'designation' => 'Advisor',
        'is_active' => true,
    ]);

    $this->get('/our-team')
        ->assertOk()
        ->assertSee('Advisory Council')
        ->assertSee('Strategic advisors supporting our mission.')
        ->assertSee(route('team.category', $activeCategory->slug), false)
        ->assertSee('Dr. Farah Qureshi')
        ->assertDontSee('Archived Committee')
        ->assertDontSee('Mr. Hidden Committee Member');
});

test('public team category page displays only active members in that category', function () {
    $patrons = TeamCategory::factory()->create([
        'name' => 'Patrons',
        'slug' => 'patrons',
        'description' => 'Distinguished patrons guiding the foundation.',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $bods = TeamCategory::factory()->create([
        'name' => 'Board of Directors',
        'slug' => 'board-of-directors',
        'sort_order' => 2,
        'is_active' => true,
    ]);

    $management = TeamCategory::factory()->create([
        'name' => 'Management Staff',
        'slug' => 'management-staff',
        'sort_order' => 3,
        'is_active' => true,
    ]);

    $patronMember = TeamMember::factory()->inCategory($patrons)->create([
        'name' => 'Dr. Patron Leader',
        'designation' => 'Chief Patron',
        'is_active' => true,
    ]);

    TeamMember::factory()->inCategory($patrons)->create([
        'name' => 'Hidden Inactive Patron',
        'designation' => 'Former Patron',
        'is_active' => false,
    ]);

    TeamMember::factory()->inCategory($bods)->create([
        'name' => 'Ms. Board Director',
        'designation' => 'Director',
        'is_active' => true,
    ]);

    $this->get('/our-team/category/patrons')
        ->assertOk()
        ->assertSee('Home')
        ->assertSee('Our Team')
        ->assertSee('Patrons')
        ->assertSee('Distinguished patrons guiding the foundation.')
        ->assertSee('Dr. Patron Leader')
        ->assertSee('Chief Patron')
        ->assertSee(route('team.show', $patronMember->slug), false)
        ->assertSee(route('team.category', $bods->slug), false)
        ->assertDontSee(route('team.category', $management->slug), false)
        ->assertDontSee('Hidden Inactive Patron')
        ->assertDontSee('Ms. Board Director');

    $this->get('/our-team/category/management-staff')
        ->assertOk()
        ->assertSee('Management Staff')
        ->assertSee('No Members Listed Yet')
        ->assertSee('Team members under Management Staff will appear here once published.');
});

test('inactive team category page returns 404', function () {
    $inactiveCategory = TeamCategory::factory()->inactive()->create([
        'name' => 'Archived Staff',
        'slug' => 'archived-staff',
    ]);

    $this->get(route('team.category', $inactiveCategory->slug))
        ->assertNotFound();
});

test('/team redirects to /our-team', function () {
    $this->get('/team')
        ->assertRedirect('/our-team');

    $this->get('/about/team')
        ->assertRedirect('/our-team');
});

test('inactive team members are excluded from public page', function () {
    $category = TeamCategory::factory()->create(['name' => 'Faculty', 'is_active' => true]);

    TeamMember::factory()->inCategory($category)->create([
        'name' => 'Secret Inactive Specialist',
        'is_active' => false,
    ]);

    TeamMember::factory()->inCategory($category)->create([
        'name' => 'Visible Active Specialist',
        'is_active' => true,
    ]);

    $response = $this->get('/our-team');

    $response->assertOk()
        ->assertSee('Visible Active Specialist')
        ->assertDontSee('Secret Inactive Specialist');
});

test('member card links to separate profile page and profile page displays full details', function () {
    $category = TeamCategory::factory()->create(['name' => 'Therapy Specialists', 'slug' => 'therapy-specialists', 'is_active' => true]);

    $member = TeamMember::factory()->inCategory($category)->create([
        'name' => 'Dr. Eleanor Vance',
        'slug' => 'dr-eleanor-vance',
        'designation' => 'Lead Speech Pathologist',
        'qualifications' => 'M.Sc., Speech & Language Pathology',
        'summary' => 'Specializing in early communicative interventions.',
        'bio' => '<p>Dr. Eleanor has worked with neurodivergent children for over 15 years.</p>',
        'expertise_areas' => ['Speech Therapy', 'Augmentative Communication'],
        'achievements' => ['Launched bilingual speech clinic'],
        'is_active' => true,
    ]);

    $colleague = TeamMember::factory()->inCategory($category)->create([
        'name' => 'Mr. Hassan Ali',
        'slug' => 'mr-hassan-ali',
        'designation' => 'Occupational Therapist',
        'is_active' => true,
    ]);

    $this->get('/our-team')
        ->assertOk()
        ->assertSee('Dr. Eleanor Vance')
        ->assertSee('Lead Speech Pathologist')
        ->assertSee('Therapy Specialists')
        ->assertSee(route('team.show', $member->slug), false)
        ->assertDontSee('openProfile(', false);

    $this->get(route('team.show', $member->slug))
        ->assertOk()
        ->assertSee('Home')
        ->assertSee('Our Team')
        ->assertSee('Dr. Eleanor Vance')
        ->assertSee('Lead Speech Pathologist')
        ->assertSee('M.Sc., Speech &amp; Language Pathology', false)
        ->assertSee('Therapy Specialists')
        ->assertSee('Specializing in early communicative interventions.')
        ->assertSee('Dr. Eleanor has worked with neurodivergent children for over 15 years.', false)
        ->assertSee('Speech Therapy')
        ->assertSee('Launched bilingual speech clinic')
        ->assertSee('Back to Our Team')
        ->assertSee('Meet More of Our Team')
        ->assertSee('Mr. Hassan Ali');
});

test('inactive team member profile page returns 404', function () {
    $member = TeamMember::factory()->create([
        'slug' => 'inactive-profile-member',
        'is_active' => false,
    ]);

    $this->get(route('team.show', $member->slug))
        ->assertNotFound();
});

test('admin can manage team categories via filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListTeamCategories::class)
        ->assertSuccessful();

    Livewire::test(CreateTeamCategory::class)
        ->fillForm([
            'name' => 'Therapy Specialists',
            'slug' => 'therapy-specialists',
            'description' => 'Speech, occupational, and physical therapy experts.',
            'sort_order' => 4,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $category = TeamCategory::where('slug', 'therapy-specialists')->firstOrFail();

    expect($category->name)->toBe('Therapy Specialists')
        ->and($category->sort_order)->toBe(4);

    Livewire::test(ListTeamCategories::class)
        ->assertSuccessful()
        ->assertSee('/our-team/category/therapy-specialists');

    Livewire::test(EditTeamCategory::class, ['record' => $category->getRouteKey()])
        ->fillForm([
            'name' => 'Clinical & Therapy Specialists',
            'is_active' => false,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($category->refresh()->name)->toBe('Clinical & Therapy Specialists')
        ->and($category->is_active)->toBeFalse();
});

test('admin can access filament team members list', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListTeamMembers::class)
        ->assertSuccessful();
});

test('team member form uses category field and removes legacy section, department, and role badge fields', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateTeamMember::class)
        ->assertSuccessful()
        ->assertFormFieldExists('teamCategories')
        ->assertFormFieldDoesNotExist('category')
        ->assertFormFieldDoesNotExist('categories')
        ->assertFormFieldDoesNotExist('department')
        ->assertFormFieldDoesNotExist('role_badges');
});

test('admin can create a team member with categories via filament', function () {
    $this->actingAs($this->admin);

    $boardCategory = TeamCategory::factory()->create(['name' => 'Board Members', 'slug' => 'board-members']);
    $foundingCategory = TeamCategory::factory()->create(['name' => 'Founding Members', 'slug' => 'founding-members']);

    Livewire::test(CreateTeamMember::class)
        ->fillForm([
            'name' => 'Dr. Tariq Mehmood',
            'slug' => 'dr-tariq-mehmood',
            'designation' => 'Clinical Director',
            'teamCategories' => [$boardCategory->id, $foundingCategory->id],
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

    $member = TeamMember::where('slug', 'dr-tariq-mehmood')->firstOrFail();

    expect($member->name)->toBe('Dr. Tariq Mehmood')
        ->and($member->designation)->toBe('Clinical Director')
        ->and($member->teamCategories->pluck('id')->all())
        ->toEqualCanonicalizing([$boardCategory->id, $foundingCategory->id]);
});

test('admin can edit a team member and change categories via filament', function () {
    $this->actingAs($this->admin);

    $oldCategory = TeamCategory::factory()->create(['name' => 'Board Members']);
    $newCategory = TeamCategory::factory()->create(['name' => 'Patrons']);

    $member = TeamMember::factory()->inCategory($oldCategory)->create([
        'name' => 'Old Name Member',
        'designation' => 'Old Designation',
    ]);

    Livewire::test(EditTeamMember::class, ['record' => $member->getRouteKey()])
        ->fillForm([
            'name' => 'Updated Name Member',
            'designation' => 'Senior Director',
            'teamCategories' => [$newCategory->id],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $member->refresh();

    expect($member->name)->toBe('Updated Name Member')
        ->and($member->designation)->toBe('Senior Director')
        ->and($member->teamCategories->pluck('id')->all())->toBe([$newCategory->id]);
});

test('admin can view team member infolist via filament', function () {
    $this->actingAs($this->admin);

    $patronCategory = TeamCategory::factory()->create(['name' => 'Patrons']);

    $member = TeamMember::factory()->inCategory($patronCategory)->create([
        'name' => 'Infolist Check Member',
        'designation' => 'Patron Specialist',
    ]);

    Livewire::test(ViewTeamMember::class, ['record' => $member->getRouteKey()])
        ->assertSuccessful()
        ->assertSee('Infolist Check Member')
        ->assertSee('Patron Specialist')
        ->assertSee('Patrons');
});

test('organogram and annual reports sections can be toggled on and off via site settings', function () {
    OrganogramNode::create([
        'name' => 'Dr. Test Executive',
        'role' => 'Chief Executive Office',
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
        ->assertSee('Chief Executive Office')
        ->assertSee('2025 Comprehensive Audit Report');

    // Toggle them off
    $settings->update([
        'team_show_organogram' => false,
        'team_show_annual_reports' => false,
    ]);

    $this->get('/our-team')
        ->assertOk()
        ->assertDontSee('Chief Executive Office')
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

    $patronCategory = TeamCategory::factory()->create(['name' => 'Patrons']);

    Livewire::test(CreateTeamMember::class)
        ->fillForm([
            'name' => 'Dr. Zeba Rasmussen',
            'slug' => 'dr-zeba-rasmussen',
            'designation' => 'Patron & Founder',
            'teamCategories' => [$patronCategory->id],
            'phone' => '+92 (5811) 455-200',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('team_members', [
        'name' => 'Dr. Zeba Rasmussen',
        'phone' => '+92 (5811) 455-200',
    ]);
});
