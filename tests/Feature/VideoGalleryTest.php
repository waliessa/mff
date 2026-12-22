<?php

use App\Filament\Resources\LatestInsights\Pages\ListLatestInsights;
use App\Models\LatestInsight;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('video gallery page loads successfully with 200 status', function () {
    $response = $this->get(route('videos.index'));

    $response->assertOk();
    $response->assertSee('Video Gallery');
    $response->assertSee('Documentaries, Stories &amp; Events', false);
});

test('video gallery displays active latest insights and excludes inactive ones', function () {
    LatestInsight::query()->delete();

    $visible = LatestInsight::factory()->create([
        'title' => 'Inclusive Education Showcase Video',
        'duration' => '4:15',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    $hidden = LatestInsight::factory()->inactive()->create([
        'title' => 'Private Draft Video Not Published',
        'is_active' => false,
        'sort_order' => 2,
    ]);

    $response = $this->get(route('videos.index'));

    $response->assertOk();
    $response->assertSee('Inclusive Education Showcase Video');
    $response->assertSee('4:15');
    $response->assertDontSee('Private Draft Video Not Published');
});

test('video gallery paginates after 12 records', function () {
    LatestInsight::query()->delete();

    // Create 15 active videos
    for ($i = 1; $i <= 15; $i++) {
        LatestInsight::factory()->create([
            'title' => sprintf('Documentary Chapter %02d', $i),
            'sort_order' => $i,
            'is_active' => true,
        ]);
    }

    // Page 1 should contain items 1 to 12
    $responsePage1 = $this->get(route('videos.index'));
    $responsePage1->assertOk();
    $responsePage1->assertSee('Documentary Chapter 01');
    $responsePage1->assertSee('Documentary Chapter 12');
    $responsePage1->assertDontSee('Documentary Chapter 13');
    $responsePage1->assertSee('Showing <span class="font-semibold text-slate-900 dark:text-white">1</span> to <span class="font-semibold text-slate-900 dark:text-white">12</span> of <span class="font-semibold text-slate-900 dark:text-white">15</span>', false);

    // Page 2 should contain items 13 to 15
    $responsePage2 = $this->get(route('videos.index', ['page' => 2]));
    $responsePage2->assertOk();
    $responsePage2->assertSee('Documentary Chapter 13');
    $responsePage2->assertSee('Documentary Chapter 15');
    $responsePage2->assertDontSee('Documentary Chapter 01');
});

test('video gallery filters videos matching search query', function () {
    LatestInsight::query()->delete();

    LatestInsight::factory()->create([
        'title' => 'Speech Therapy Demonstration',
        'is_active' => true,
    ]);

    LatestInsight::factory()->create([
        'title' => 'Sports Gala Highlights',
        'is_active' => true,
    ]);

    $response = $this->get(route('videos.index', ['search' => 'Speech']));

    $response->assertOk();
    $response->assertSee('Speech Therapy Demonstration');
    $response->assertDontSee('Sports Gala Highlights');
});

test('video gallery redirect aliases redirect to video gallery page', function () {
    $response = $this->get('/videos');
    $response->assertRedirect('/video-gallery');

    $responseMedia = $this->get('/media/videos');
    $responseMedia->assertRedirect('/video-gallery');
});

test('video gallery shows empty state when no matching videos found', function () {
    LatestInsight::query()->delete();

    $response = $this->get(route('videos.index', ['search' => 'NonExistentTitleKeyword']));

    $response->assertOk();
    $response->assertSee('No Videos Found');
    $response->assertSee('View All Videos');
});

test('video gallery renders custom breadcrumb background image from site settings', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'video_gallery_hero_bg_image' => 'https://images.unsplash.com/photo-custom-video-breadcrumb.jpg',
    ]);

    $response = $this->get(route('videos.index'));

    $response->assertOk();
    $response->assertSee('https://images.unsplash.com/photo-custom-video-breadcrumb.jpg');
});

test('admin can configure video gallery breadcrumb image in latest insights section action', function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $admin = User::where('email', 'admin@example.com')->first();
    $this->actingAs($admin);

    Livewire::test(ListLatestInsights::class)
        ->callAction('configure_section', [
            'insights_title' => 'Community Insights & Stories',
            'insights_subtitle' => 'Explore the transformative work happening every day.',
            'insights_patron_title' => 'Patron Vision 2026',
            'insights_patron_body' => '<p>A vision founded on dignity.</p>',
            'insights_patron_full_text' => '<p>Extended narrative.</p>',
            'insights_patron_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'insights_patron_channel_name' => 'Mehnaz Fatima Channel',
            'insights_gallery_button_label' => 'View Video Gallery',
            'insights_gallery_button_url' => 'https://www.youtube.com',
        ])
        ->assertHasNoActionErrors();

    $settings = SiteSetting::current();
    expect($settings->insights_title)->toBe('Community Insights & Stories');
});
