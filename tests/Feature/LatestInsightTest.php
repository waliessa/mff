<?php

use App\Filament\Resources\LatestInsights\Pages\CreateLatestInsight;
use App\Filament\Resources\LatestInsights\Pages\EditLatestInsight;
use App\Filament\Resources\LatestInsights\Pages\ListLatestInsights;
use App\Filament\Resources\LatestInsights\Pages\ViewLatestInsight;
use App\Models\LatestInsight;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('homepage renders active latest insights in order and excludes inactive', function () {
    LatestInsight::query()->delete();

    LatestInsight::factory()->create([
        'title' => 'First Dynamic Insight Video',
        'duration' => '2:15',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    LatestInsight::factory()->create([
        'title' => 'Second Dynamic Insight Video',
        'duration' => '5:30',
        'sort_order' => 2,
        'is_active' => true,
    ]);

    LatestInsight::factory()->inactive()->create([
        'title' => 'Hidden Inactive Insight Video',
        'sort_order' => 3,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Latest Insights');
    $response->assertSee('First Dynamic Insight Video');
    $response->assertSee('2:15');
    $response->assertSee('Second Dynamic Insight Video');
    $response->assertSee('5:30');
    $response->assertDontSee('Hidden Inactive Insight Video');
});

test('admin can access filament latest insights list page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListLatestInsights::class)
        ->assertSuccessful();
});

test('admin can configure latest insights section and patron message via action', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListLatestInsights::class)
        ->callAction('configure_section', [
            'insights_title' => 'Community Insights & Stories',
            'insights_subtitle' => 'Explore the transformative work happening every day.',
            'insights_patron_title' => 'Patron Vision 2026',
            'insights_patron_body' => 'A vision founded on dignity and equal opportunity for every special child.',
            'insights_patron_full_text' => 'Full extended narrative for the patron modal dialog.',
            'insights_patron_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'insights_patron_channel_name' => 'Mehnaz Fatima Channel',
            'insights_gallery_button_label' => 'Explore Full Gallery',
            'insights_gallery_button_url' => 'https://youtube.com/c/mff',
        ])
        ->assertHasNoActionErrors();

    $this->assertDatabaseHas('site_settings', [
        'insights_title' => 'Community Insights & Stories',
        'insights_patron_title' => 'Patron Vision 2026',
        'insights_gallery_button_label' => 'Explore Full Gallery',
    ]);
});

test('admin can create a latest insight video via filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateLatestInsight::class)
        ->fillForm([
            'title' => 'Inclusive Robotics Class in Gilgit',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'duration' => '4:15',
            'sort_order' => 10,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('latest_insights', [
        'title' => 'Inclusive Robotics Class in Gilgit',
        'duration' => '4:15',
    ]);
});

test('admin can edit a latest insight video via filament', function () {
    $this->actingAs($this->admin);

    $insight = LatestInsight::factory()->create([
        'title' => 'Old Title Before Update',
        'duration' => '1:00',
    ]);

    Livewire::test(EditLatestInsight::class, ['record' => $insight->getRouteKey()])
        ->fillForm([
            'title' => 'Updated Insight Title',
            'duration' => '2:00',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('latest_insights', [
        'id' => $insight->id,
        'title' => 'Updated Insight Title',
        'duration' => '2:00',
    ]);
});

test('admin can view a latest insight video via filament', function () {
    $this->actingAs($this->admin);

    $insight = LatestInsight::factory()->create([
        'title' => 'Viewable Insight Video',
    ]);

    Livewire::test(ViewLatestInsight::class, ['record' => $insight->getRouteKey()])
        ->assertSuccessful()
        ->assertSee('Viewable Insight Video');
});
