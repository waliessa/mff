<?php

use App\Filament\Resources\OrganogramNodes\Pages\CreateOrganogramNode;
use App\Filament\Resources\OrganogramNodes\Pages\EditOrganogramNode;
use App\Filament\Resources\OrganogramNodes\Pages\ListOrganogramNodes;
use App\Models\OrganogramNode;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\OrganogramNodeSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('admin can access organogram nodes list in filament', function () {
    $this->actingAs($this->admin);

    $node = OrganogramNode::factory()->create([
        'tier' => OrganogramNode::TIER_PATRONS,
        'role' => 'Patron',
        'name' => 'Dr. Zeba Asisali Rasmussen',
    ]);

    Livewire::test(ListOrganogramNodes::class)
        ->assertSuccessful()
        ->assertSee('Patron')
        ->assertSee('Dr. Zeba Asisali Rasmussen');
});

test('admin can create an organogram node in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateOrganogramNode::class)
        ->fillForm([
            'tier' => OrganogramNode::TIER_CEO,
            'role' => 'Chief Executive Officer',
            'name' => 'Mr. Steve Rasmussen',
            'subtitle' => 'Executive Director',
            'sort_order' => 1,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('organogram_nodes', [
        'tier' => OrganogramNode::TIER_CEO,
        'role' => 'Chief Executive Officer',
        'name' => 'Mr. Steve Rasmussen',
        'subtitle' => 'Executive Director',
        'sort_order' => 1,
        'is_active' => true,
    ]);
});

test('admin can edit an existing organogram node in filament', function () {
    $this->actingAs($this->admin);

    $node = OrganogramNode::factory()->create([
        'role' => 'Board of Director',
        'name' => 'Initial Name',
    ]);

    Livewire::test(EditOrganogramNode::class, ['record' => $node->getRouteKey()])
        ->assertSuccessful()
        ->fillForm([
            'name' => 'Dr. Aziz Ali Mohammad',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $node->refresh();
    expect($node->name)->toBe('Dr. Aziz Ali Mohammad');
});

test('role is required when creating an organogram node', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateOrganogramNode::class)
        ->fillForm([
            'role' => '',
            'name' => 'Sample Name',
        ])
        ->call('create')
        ->assertHasFormErrors(['role' => 'required']);
});

test('organogram scopes filter and sort accurately', function () {
    OrganogramNode::factory()->create(['tier' => 2, 'sort_order' => 2, 'is_active' => true]);
    OrganogramNode::factory()->create(['tier' => 1, 'sort_order' => 1, 'is_active' => true]);
    OrganogramNode::factory()->create(['tier' => 3, 'sort_order' => 1, 'is_active' => false]);

    expect(OrganogramNode::active()->count())->toBe(2)
        ->and(OrganogramNode::active()->ordered()->first()->tier)->toBe(1);
});

test('public organogram page loads successfully with breadcrumbs and headings-only chart', function () {
    $this->artisan('db:seed', ['--class' => OrganogramNodeSeeder::class]);

    $response = $this->get('/organogram');

    $response->assertSuccessful()
        ->assertSee('Organogram')
        ->assertSee('Home')
        ->assertSee('About Us')
        ->assertSee('images/bredcrum.jpg', false)
        ->assertSeeInOrder([
            'Patrons',
            'Board of Directors',
            'CEO',
        ])
        ->assertSee('Director Finance &amp; Administration', false)
        ->assertSee('Principal')
        ->assertSee('Rehabilitation Coordinator')
        ->assertSee('Administration &amp; Finance', false)
        ->assertSee('Support Staff')
        ->assertSee('Senior Section')
        ->assertSee('Middle Section')
        ->assertSee('Primary Section')
        ->assertSee('ECD / Montessori')
        ->assertSee('Rehabilitation Centre Team')
        ->assertDontSee('Dr. Zeba Azizali Rasmussen')
        ->assertDontSee('Ms. Tahira Sher')
        ->assertDontSee('Mr. Rustam Khan')
        ->assertDontSee('Mr. Sohail Akash');
});

test('organogram url redirects correctly', function () {
    $this->get('/organization-chart')
        ->assertRedirect('/organogram');

    $this->get('/about/organogram')
        ->assertRedirect('/organogram');
});

test('organogram chart component renders hierarchy with the six departments under CEO', function () {
    $nodes = collect([
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_PATRONS,
            'role' => 'Patron',
            'name' => 'Dr. Zeba Asisali Rasmussen',
        ]),
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_BOD,
            'role' => 'Board of Director',
            'name' => 'Mr. Steve Rasmussen',
        ]),
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_CEO,
            'role' => 'CEO',
            'name' => 'Mr. Steve Rasmussen',
        ]),
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_DEPARTMENTS,
            'role' => 'Academics',
            'name' => 'Academic staffs',
        ]),
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_DEPARTMENTS,
            'role' => 'CICD',
            'name' => null,
        ]),
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_DEPARTMENTS,
            'role' => 'HR',
            'name' => 'HR Faculties',
        ]),
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_DEPARTMENTS,
            'role' => 'Admin',
            'name' => 'Admin Faculties',
        ]),
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_DEPARTMENTS,
            'role' => 'Finance',
            'name' => 'Finance Faculties',
        ]),
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_DEPARTMENTS,
            'role' => 'IT',
            'name' => 'IT Faculties',
        ]),
    ]);

    $view = $this->blade('<x-organogram-chart :nodes="$nodes" />', ['nodes' => $nodes]);

    $view->assertSee('Patron')
        ->assertSee('Board of Director')
        ->assertSee('CEO')
        ->assertSee('Academics')
        ->assertSee('CICD')
        ->assertSee('HR')
        ->assertSee('Admin')
        ->assertSee('Finance')
        ->assertSee('IT')
        ->assertDontSee('Dr. Zeba Asisali Rasmussen')
        ->assertDontSee('Academic staffs');
});

test('organogram supports optional tier 4, tier 5, and tier 6 nodes in admin and chart', function () {
    $this->actingAs($this->admin);

    expect(OrganogramNode::tierOptions())
        ->toHaveKeys([
            OrganogramNode::TIER_PATRONS,
            OrganogramNode::TIER_BOD,
            OrganogramNode::TIER_CEO,
            OrganogramNode::TIER_DEPARTMENTS,
            OrganogramNode::TIER_MANAGEMENT,
            OrganogramNode::TIER_TEAMS,
        ]);

    Livewire::test(CreateOrganogramNode::class)
        ->fillForm([
            'tier' => OrganogramNode::TIER_TEAMS,
            'role' => 'Field Coordinators',
            'name' => 'Regional Outreach Unit',
            'subtitle' => 'Gilgit & Skardu',
            'members' => [
                ['name' => 'Mr. Tariq Ali', 'role' => 'Field Officer'],
            ],
            'sort_order' => 1,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $created = OrganogramNode::where('role', 'Field Coordinators')->firstOrFail();

    expect($created->tier)->toBe(OrganogramNode::TIER_TEAMS)
        ->and($created->members)->toBe([
            ['name' => 'Mr. Tariq Ali', 'role' => 'Field Officer'],
        ]);

    $nodes = collect([
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_CEO,
            'role' => 'CEO',
            'name' => 'Executive Lead',
        ]),
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_DEPARTMENTS,
            'role' => 'Academics',
            'name' => 'Academic Heads',
        ]),
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_MANAGEMENT,
            'role' => 'Program Managers',
            'name' => 'Inclusive Operations',
        ]),
        OrganogramNode::factory()->make([
            'tier' => OrganogramNode::TIER_TEAMS,
            'role' => 'Field Coordinators',
            'name' => 'Regional Outreach Unit',
            'subtitle' => 'Gilgit & Skardu',
        ]),
    ]);

    $this->blade('<x-organogram-chart :nodes="$nodes" />', ['nodes' => $nodes])
        ->assertSee('data-organogram-tier="4"', false)
        ->assertSee('data-organogram-tier="5"', false)
        ->assertSee('data-organogram-tier="6"', false)
        ->assertSee('Academics')
        ->assertSee('Program Managers')
        ->assertSee('Field Coordinators')
        ->assertDontSee('Academic Heads')
        ->assertDontSee('Inclusive Operations')
        ->assertDontSee('Regional Outreach Unit');
});

test('organogram breadcrumb image defaults to bredcrum.jpg and can be customized from backend', function () {
    $this->get('/organogram')
        ->assertOk()
        ->assertSee('images/bredcrum.jpg', false);

    SiteSetting::current()->update([
        'organogram_hero_bg_image' => 'images/hero-community.jpg',
    ]);

    $this->get('/organogram')
        ->assertOk()
        ->assertSee('images/hero-community.jpg', false);

    $this->actingAs($this->admin);

    Livewire::test(ListOrganogramNodes::class)
        ->assertActionExists('breadcrumb_settings');
});
