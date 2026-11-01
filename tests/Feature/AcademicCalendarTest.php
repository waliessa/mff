<?php

use App\Filament\Resources\AcademicEvents\Pages\CreateAcademicEvent;
use App\Filament\Resources\AcademicEvents\Pages\ListAcademicEvents;
use App\Models\AcademicEvent;
use App\Models\User;
use Database\Seeders\AcademicEventSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('public academic calendar page can be accessed and displays seeded events', function () {
    $this->artisan('db:seed', ['--class' => AcademicEventSeeder::class]);

    $response = $this->get('/academic-calendar');

    $response->assertOk()
        ->assertSee('Academic Calendar')
        ->assertSee('Session 2026–2027')
        ->assertSee('Monthly Grid')
        ->assertSee('Full Schedule')
        ->assertSee('Terms Overview')
        ->assertSee('Fall Term 2026')
        ->assertSee('Winter Vacation')
        ->assertSee('Spring Term 2027')
        ->assertSee('Attendance Requirement')
        ->assertSee('Independence Day Celebrations', false);
});

test('/calendar and /academics/calendar redirect to /academic-calendar', function () {
    $this->get('/calendar')
        ->assertRedirect('/academic-calendar');

    $this->get('/academics/calendar')
        ->assertRedirect('/academic-calendar');
});

test('inactive academic calendar events are excluded from public page', function () {
    $hiddenEvent = AcademicEvent::factory()->create([
        'title' => 'Secret Inactive Staff Meeting',
        'is_active' => false,
    ]);

    $visibleEvent = AcademicEvent::factory()->create([
        'title' => 'Public Science Gala Exhibition',
        'is_active' => true,
    ]);

    $response = $this->get('/academic-calendar');

    $response->assertOk()
        ->assertSee('Public Science Gala Exhibition')
        ->assertDontSee('Secret Inactive Staff Meeting');
});

test('admin can access filament academic events list', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListAcademicEvents::class)
        ->assertSuccessful();
});

test('admin can create academic calendar event via filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateAcademicEvent::class)
        ->fillForm([
            'title' => 'Annual Inclusive Spelling Bee 2026',
            'slug' => 'annual-inclusive-spelling-bee-2026',
            'category' => AcademicEvent::CATEGORY_CELEBRATION,
            'start_date' => '2026-11-25',
            'is_all_day' => true,
            'is_highlighted' => true,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('academic_events', [
        'title' => 'Annual Inclusive Spelling Bee 2026',
        'slug' => 'annual-inclusive-spelling-bee-2026',
        'category' => AcademicEvent::CATEGORY_CELEBRATION,
        'is_highlighted' => true,
    ]);
});
