<?php

use App\Filament\Resources\AchievementAwards\Pages\CreateAchievementAward;
use App\Filament\Resources\AchievementAwards\Pages\EditAchievementAward;
use App\Filament\Resources\AchievementAwards\Pages\ListAchievementAwards;
use App\Models\AchievementAward;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('admin can access achievement awards list in filament', function () {
    $this->actingAs($this->admin);

    $award = AchievementAward::factory()->create([
        'title' => 'YES Youth Exchange Program',
    ]);

    Livewire::test(ListAchievementAwards::class)
        ->assertSuccessful()
        ->assertSee('YES Youth Exchange Program');
});

test('admin can create an achievement award without date because date is not required', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateAchievementAward::class)
        ->fillForm([
            'title' => 'Best Special Education Model Award',
            'description' => 'Awarded for exemplary inclusive education practices.',
            'category' => 'Award Ceremony',
            'date' => null,
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('achievement_awards', [
        'title' => 'Best Special Education Model Award',
        'category' => 'Award Ceremony',
        'date' => null,
        'is_featured' => true,
        'is_active' => true,
    ]);
});

test('admin can create an achievement award with an optional date', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateAchievementAward::class)
        ->fillForm([
            'title' => 'Provincial Inclusive Sports Championship',
            'description' => 'First place victory at the regional level.',
            'category' => 'Sports',
            'date' => '2025-05-15',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 2,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('achievement_awards', [
        'title' => 'Provincial Inclusive Sports Championship',
        'category' => 'Sports',
        'date' => '2025-05-15 00:00:00',
    ]);
});

test('admin can edit an existing achievement award in filament', function () {
    $this->actingAs($this->admin);

    $award = AchievementAward::factory()->create([
        'title' => 'Initial Award Title',
        'date' => '2024-01-10',
    ]);

    Livewire::test(EditAchievementAward::class, ['record' => $award->getRouteKey()])
        ->assertSuccessful()
        ->fillForm([
            'title' => 'Updated Honor Title',
            'date' => null,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $award->refresh();
    expect($award->title)->toBe('Updated Honor Title')
        ->and($award->date)->toBeNull();
});

test('title is required when creating an achievement award', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateAchievementAward::class)
        ->fillForm([
            'title' => '',
            'description' => 'Some description',
        ])
        ->call('create')
        ->assertHasFormErrors(['title' => 'required']);
});

test('achievement award model scopes filter and sort accurately', function () {
    AchievementAward::factory()->create(['sort_order' => 5, 'is_active' => true, 'is_featured' => false]);
    AchievementAward::factory()->create(['sort_order' => 1, 'is_active' => true, 'is_featured' => true]);
    AchievementAward::factory()->create(['sort_order' => 2, 'is_active' => false, 'is_featured' => true]);

    expect(AchievementAward::active()->count())->toBe(2)
        ->and(AchievementAward::featured()->count())->toBe(2)
        ->and(AchievementAward::active()->featured()->count())->toBe(1)
        ->and(AchievementAward::active()->ordered()->first()->sort_order)->toBe(1);
});

test('achievement award image url and formatted date resolve gracefully', function () {
    $award = AchievementAward::factory()->create([
        'image' => null,
        'date' => '2025-11-20',
    ]);

    expect($award->image_url)->toBeString()
        ->and($award->image_url)->toEndWith('/images/default-image.jpg')
        ->and(filter_var($award->image_url, FILTER_VALIDATE_URL))->not->toBeFalse()
        ->and($award->formatted_date)->toBe('November 2025');

    $awardWithoutDate = AchievementAward::factory()->create([
        'date' => null,
    ]);

    expect($awardWithoutDate->formatted_date)->toBeNull();
});

test('achievements gallery component renders items without throwing errors', function () {
    $items = collect([
        AchievementAward::factory()->create([
            'title' => 'YES Exchange Student Program',
            'description' => 'Global student cultural exchange opportunity.',
            'category' => 'Exchange Program',
            'date' => '2025-08-01',
        ]),
        AchievementAward::factory()->create([
            'title' => 'National Special Olympics Gold Medal',
            'description' => 'Athletics award.',
            'category' => 'Sports',
            'date' => null,
        ]),
    ]);

    $view = $this->blade('<x-achievements-gallery :items="$items" />', ['items' => $items]);

    $view->assertSee('Achievements &amp; Awards', false)
        ->assertSee('YES Exchange Student Program')
        ->assertSee('National Special Olympics Gold Medal')
        ->assertSee('August 2025');
});

test('achievement award create page exposes full rich editor toolbar tools', function () {
    $response = $this->actingAs($this->admin)->get('/cms_admin_access/achievement-awards/create');

    $response->assertOk()
        ->assertSee('Description')
        ->assertSee('h1')
        ->assertSee('h2')
        ->assertSee('table')
        ->assertSee('grid')
        ->assertSee('details');
});
