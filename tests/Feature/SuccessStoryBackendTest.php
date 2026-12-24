<?php

use App\Filament\Resources\SuccessStories\Pages\CreateSuccessStory;
use App\Filament\Resources\SuccessStories\Pages\EditSuccessStory;
use App\Filament\Resources\SuccessStories\Pages\ListSuccessStories;
use App\Models\SuccessStory;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('admin can access success stories list in filament', function () {
    $this->actingAs($this->admin);

    $story = SuccessStory::factory()->create([
        'name' => 'Shehzada shadab Ali',
        'title' => 'Success Stories',
    ]);

    Livewire::test(ListSuccessStories::class)
        ->assertSuccessful()
        ->assertSee('Shehzada shadab Ali')
        ->assertSee('Success Stories');
});

test('admin can create a success story in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateSuccessStory::class)
        ->fillForm([
            'name' => 'Shehzada shadab Ali',
            'title' => 'Success Stories',
            'description' => 'Shehzada Shadab Ali, a beacon of academic excellence and leadership, passed SSC-II with an outstanding 94%.',
            'achievement' => 'Passed SSC-II with 94%',
            'accent_color' => '#F59E0B',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('success_stories', [
        'name' => 'Shehzada shadab Ali',
        'title' => 'Success Stories',
        'achievement' => 'Passed SSC-II with 94%',
        'accent_color' => '#F59E0B',
        'is_featured' => true,
        'is_active' => true,
    ]);
});

test('admin can edit an existing success story in filament', function () {
    $this->actingAs($this->admin);

    $story = SuccessStory::factory()->create([
        'name' => 'Shadab Ali',
        'achievement' => '90%',
    ]);

    Livewire::test(EditSuccessStory::class, ['record' => $story->getRouteKey()])
        ->assertSuccessful()
        ->fillForm([
            'name' => 'Shehzada shadab Ali',
            'achievement' => 'Passed SSC-II with 94%',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $story->refresh();
    expect($story->name)->toBe('Shehzada shadab Ali')
        ->and($story->achievement)->toBe('Passed SSC-II with 94%');
});

test('success story model scopes filter and sort accurately', function () {
    SuccessStory::factory()->create(['sort_order' => 5, 'is_active' => true, 'is_featured' => false]);
    SuccessStory::factory()->create(['sort_order' => 1, 'is_active' => true, 'is_featured' => true]);
    SuccessStory::factory()->create(['sort_order' => 2, 'is_active' => false, 'is_featured' => true]);

    expect(SuccessStory::active()->count())->toBe(2)
        ->and(SuccessStory::featured()->count())->toBe(2)
        ->and(SuccessStory::active()->featured()->count())->toBe(1)
        ->and(SuccessStory::active()->ordered()->first()->sort_order)->toBe(1);
});

test('success story image url fallback resolves gracefully', function () {
    $story = SuccessStory::factory()->create([
        'image' => null,
    ]);

    expect($story->image_url)->toBeString()
        ->and(filter_var($story->image_url, FILTER_VALIDATE_URL))->not->toBeFalse();
});

test('success story card component renders layout accurately', function () {
    $story = SuccessStory::factory()->create([
        'name' => 'Shehzada shadab Ali',
        'title' => 'Success Stories',
        'description' => 'Shehzada Shadab Ali, a beacon of academic excellence and leadership, passed SSC-II with an outstanding 94%.',
        'accent_color' => '#F59E0B',
    ]);

    $view = $this->blade('<x-success-story-card :story="$story" />', ['story' => $story]);

    $view->assertSee('Shehzada shadab Ali')
        ->assertSee('Success Stories')
        ->assertSee('passed SSC-II with an outstanding 94%')
        ->assertSee('#F59E0B');
});

test('success story card renders rich editor html formatting', function () {
    $story = SuccessStory::factory()->create([
        'name' => 'Shehzada shadab Ali',
        'title' => 'Success Stories',
        'achievement' => 'Passed SSC-II with 94%',
        'description' => '<p><strong>Shehzada Shadab Ali</strong> achieved <em>94%</em> in SSC-II.</p><ul><li>Top Distinction</li></ul>',
    ]);

    $view = $this->blade('<x-success-story-card :story="$story" />', ['story' => $story]);

    $view->assertSee('page-rich-content', false)
        ->assertSee('<strong>Shehzada Shadab Ali</strong>', false)
        ->assertSee('<li>Top Distinction</li>', false)
        ->assertSee('Passed SSC-II with 94%')
        ->assertSee('Read full story');
});

test('success story card omits read full story toggle for short plain narratives', function () {
    $story = SuccessStory::factory()->create([
        'name' => 'Amina Karim',
        'title' => 'Success Stories',
        'description' => 'Amina excelled in her primary classes and won the regional science quiz.',
    ]);

    $view = $this->blade('<x-success-story-card :story="$story" />', ['story' => $story]);

    $view->assertSee('Amina Karim')
        ->assertDontSee('Read full story');
});
