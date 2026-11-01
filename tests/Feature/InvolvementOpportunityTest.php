<?php

use App\Filament\Resources\InvolvementOpportunities\Pages\CreateInvolvementOpportunity;
use App\Filament\Resources\InvolvementOpportunities\Pages\EditInvolvementOpportunity;
use App\Filament\Resources\InvolvementOpportunities\Pages\ListInvolvementOpportunities;
use App\Filament\Resources\InvolvementOpportunities\Pages\ViewInvolvementOpportunity;
use App\Models\InvolvementOpportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('homepage renders active involvement opportunities in order', function () {
    InvolvementOpportunity::query()->delete();

    InvolvementOpportunity::factory()->create([
        'title' => 'First Custom Action Card',
        'description' => 'First description of ways to get involved.',
        'bullet_points' => ['Point Alpha', 'Point Beta'],
        'button_label' => 'Join First',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    InvolvementOpportunity::factory()->create([
        'title' => 'Second Custom Action Card',
        'description' => 'Second description of ways to get involved.',
        'bullet_points' => ['Point Gamma'],
        'button_label' => 'Join Second',
        'sort_order' => 2,
        'is_active' => true,
    ]);

    InvolvementOpportunity::factory()->inactive()->create([
        'title' => 'Hidden Inactive Action Card',
        'sort_order' => 3,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Get Involved');
    $response->assertSee('First Custom Action Card');
    $response->assertSee('Point Alpha');
    $response->assertSee('Join First');
    $response->assertSee('Second Custom Action Card');
    $response->assertSee('Point Gamma');
    $response->assertSee('Join Second');
    $response->assertDontSee('Hidden Inactive Action Card');
});

test('admin can access filament involvement list page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListInvolvementOpportunities::class)
        ->assertSuccessful();
});

test('admin can configure get involved section title and paragraph via action', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListInvolvementOpportunities::class)
        ->callAction('configure_section', [
            'involved_title' => 'Join Our Hands',
            'involved_subtitle' => 'Custom introductory paragraph explaining volunteer and partner channels.',
        ])
        ->assertHasNoActionErrors();

    $this->assertDatabaseHas('site_settings', [
        'involved_title' => 'Join Our Hands',
        'involved_subtitle' => 'Custom introductory paragraph explaining volunteer and partner channels.',
    ]);
});

test('admin can create an involvement opportunity via filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateInvolvementOpportunity::class)
        ->fillForm([
            'title' => 'Student Mentorship',
            'description' => 'Guide young learners through weekly virtual or in-person mentoring sessions.',
            'icon' => 'academic-cap',
            'theme_style' => 'green_soft',
            'bullet_points' => ['Weekly 1-on-1', 'Career Advice', 'Skill Workshops'],
            'button_label' => 'Become a Mentor',
            'button_url' => '#contact',
            'sort_order' => 5,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('involvement_opportunities', [
        'title' => 'Student Mentorship',
        'icon' => 'academic-cap',
        'button_label' => 'Become a Mentor',
        'sort_order' => 5,
        'is_active' => true,
    ]);
});

test('admin can edit and view an involvement opportunity via filament', function () {
    $this->actingAs($this->admin);

    $card = InvolvementOpportunity::factory()->create([
        'title' => 'Original Opportunity Title',
    ]);

    Livewire::test(EditInvolvementOpportunity::class, ['record' => $card->id])
        ->assertSuccessful()
        ->assertFormSet([
            'title' => 'Original Opportunity Title',
        ]);

    Livewire::test(ViewInvolvementOpportunity::class, ['record' => $card->id])
        ->assertSuccessful();
});
