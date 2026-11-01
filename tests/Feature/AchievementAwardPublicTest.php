<?php

use App\Models\AchievementAward;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public achievements page returns 200 and renders breadcrumbs and structure', function () {
    AchievementAward::factory()->create([
        'title' => 'YES Youth Exchange Program',
        'category' => 'Exchange Program',
        'is_active' => true,
    ]);

    $response = $this->get(route('achievements.index'));

    $response->assertSuccessful()
        ->assertSee('Home')
        ->assertSee('Our Impact')
        ->assertSee('Achievements &amp; Awards', false)
        ->assertSee('YES Youth Exchange Program')
        ->assertSee('Exchange Program');
});

test('public achievements page paginates after 9 records', function () {
    for ($i = 1; $i <= 15; $i++) {
        AchievementAward::factory()->create([
            'title' => sprintf('Achievement Award Milestone #%02d', $i),
            'sort_order' => $i,
            'is_active' => true,
        ]);
    }

    $response = $this->get(route('achievements.index'));

    $response->assertSuccessful()
        ->assertSee('Achievement Award Milestone #01')
        ->assertSee('Achievement Award Milestone #09')
        ->assertDontSee('Achievement Award Milestone #10')
        ->assertSee('Showing')
        ->assertSee('1')
        ->assertSee('9')
        ->assertSee('15')
        ->assertSee('Next');

    $page2Response = $this->get(route('achievements.index', ['page' => 2]));

    $page2Response->assertSuccessful()
        ->assertSee('Achievement Award Milestone #10')
        ->assertSee('Achievement Award Milestone #15')
        ->assertDontSee('Achievement Award Milestone #01')
        ->assertSee('Prev');
});

test('public achievements page filters by category', function () {
    AchievementAward::factory()->create([
        'title' => 'Provincial Football Champions',
        'category' => 'Sports',
        'is_active' => true,
    ]);

    AchievementAward::factory()->create([
        'title' => 'Annual Matriculation Distinction',
        'category' => 'Academic',
        'is_active' => true,
    ]);

    $response = $this->get(route('achievements.index', ['category' => 'Sports']));

    $response->assertSuccessful()
        ->assertSee('Provincial Football Champions')
        ->assertDontSee('Annual Matriculation Distinction')
        ->assertSee('Category: Sports');
});

test('public achievements page filters by search keyword', function () {
    AchievementAward::factory()->create([
        'title' => 'Special Olympics Swimming Gold',
        'description' => 'Remarkable swim performance by neurodiverse students.',
        'is_active' => true,
    ]);

    AchievementAward::factory()->create([
        'title' => 'Robotics Innovation Showcase',
        'description' => 'STEM robotics kit demonstrations.',
        'is_active' => true,
    ]);

    $response = $this->get(route('achievements.index', ['search' => 'Swimming']));

    $response->assertSuccessful()
        ->assertSee('Special Olympics Swimming Gold')
        ->assertDontSee('Robotics Innovation Showcase');
});

test('public achievements page displays empty state when no results match', function () {
    AchievementAward::factory()->create([
        'title' => 'Existing Award',
        'is_active' => true,
    ]);

    $response = $this->get(route('achievements.index', ['search' => 'NonExistentAwardXYZ']));

    $response->assertSuccessful()
        ->assertSee('No Achievements or Awards Found')
        ->assertSee('View All Achievements &amp; Awards', false);
});

test('legacy achievement routes redirect to achievements-and-awards', function () {
    $this->get('/achievements')->assertRedirect('/achievements-and-awards');
    $this->get('/awards')->assertRedirect('/achievements-and-awards');
});

test('impact page limits achievements to 6 latest and displays view all button', function () {
    for ($i = 1; $i <= 8; $i++) {
        AchievementAward::factory()->create([
            'title' => "Impact Highlight Achievement {$i}",
            'sort_order' => $i,
            'is_active' => true,
        ]);
    }

    $response = $this->get('/impact');

    $response->assertSuccessful()
        ->assertSee('Impact Highlight Achievement 1')
        ->assertSee('Impact Highlight Achievement 6')
        ->assertDontSee('Impact Highlight Achievement 7')
        ->assertDontSee('Impact Highlight Achievement 8')
        ->assertSee('View All Achievements &amp; Awards', false)
        ->assertSee(route('achievements.index'));
});
