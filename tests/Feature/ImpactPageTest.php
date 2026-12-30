<?php

use App\Filament\Pages\ManageImpactPage;
use App\Filament\Resources\ImpactMetrics\Pages\ListImpactMetrics;
use App\Models\AchievementAward;
use App\Models\ImpactMetric;
use App\Models\LatestUpdate;
use App\Models\SiteSetting;
use App\Models\SuccessStory;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('public impact page returns 200 and renders breadcrumbs and sections', function () {
    $response = $this->get('/impact');

    $response->assertSuccessful()
        ->assertSee('Home')
        ->assertSee('Impact')
        ->assertSee('images/bredcrum.jpg', false)
        ->assertSee('Our Impact')
        ->assertSee('At Mehnaz Fatima School, our impact goes beyond classrooms')
        ->assertSee('Impact at a Glance (Stats &amp; Infographics)', false)
        ->assertSee('Student enrolled')
        ->assertSee('Scholarships awarded')
        ->assertSee('Teachers Trained')
        ->assertSee('community Programs')
        ->assertSee('Academic Achievements')
        ->assertSee('Success Stories')
        ->assertSee('Testimonials')
        ->assertSee('Achievements &amp; Awards', false)
        ->assertSee('News &amp; Events', false);
});

test('impact page renders active impact metrics from impact-metrics resource in order and excludes inactive', function () {
    ImpactMetric::query()->delete();

    ImpactMetric::factory()->create([
        'title' => 'Households Supported',
        'value' => '2500+',
        'description' => 'Families given essential food relief during COVID-19.',
        'icon' => 'heart',
        'color' => 'orange',
        'sort_order' => 2,
        'is_active' => true,
    ]);

    ImpactMetric::factory()->create([
        'title' => 'Inclusive Students Served',
        'value' => '986+',
        'description' => 'Students enrolled in our inclusive school community.',
        'icon' => 'users',
        'color' => 'green',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    ImpactMetric::factory()->inactive()->create([
        'title' => 'Hidden Draft Metric',
        'value' => '9999+',
        'sort_order' => 3,
    ]);

    $response = $this->get('/impact');

    $response->assertSuccessful()
        ->assertSeeInOrder(['Inclusive Students Served', 'Households Supported'])
        ->assertSee('986+')
        ->assertSee('2500+')
        ->assertSee('Families given essential food relief during COVID-19.')
        ->assertDontSee('Hidden Draft Metric')
        ->assertDontSee('9999+')
        ->assertDontSee('Student enrolled');
});

test('impact page displays seeded success story and testimonials', function () {
    SuccessStory::factory()->create([
        'name' => 'Shehzada shadab Ali',
        'title' => 'Success Stories',
        'description' => 'Shehzada Shadab Ali, a beacon of academic excellence and leadership, passed SSC-II with an outstanding 94%.',
    ]);

    Testimonial::factory()->create([
        'name' => 'Mrs. Sara Khan',
        'role' => 'Parent of Grade 5 Student',
        'content' => 'Mehnaz Fatima School has transformed my child’s learning experience.',
    ]);

    AchievementAward::factory()->create([
        'title' => 'National Inclusive Model Award',
    ]);

    $response = $this->get('/impact');

    $response->assertSuccessful()
        ->assertSee('Shehzada shadab Ali')
        ->assertSee('passed SSC-II with an outstanding 94%')
        ->assertSee('Mrs. Sara Khan')
        ->assertSee('Parent of Grade 5 Student')
        ->assertSee('National Inclusive Model Award');
});

test('impact page renders interactive news and testimonial sliders with active details links', function () {
    // Create 4 testimonials to ensure multiple slides (chunks of 3)
    Testimonial::factory()->count(4)->create();

    // Create 4 news updates to ensure multiple slides (chunks of 3)
    LatestUpdate::factory()->create([
        'title' => 'Mehnaz Fatima School Excellence Award',
        'slug' => 'mehnaz-fatima-school-excellence-award',
        'excerpt' => 'Celebrating high academic distinction across Gilgit-Baltistan.',
        'is_active' => true,
    ]);
    LatestUpdate::factory()->count(3)->create(['is_active' => true]);

    $response = $this->get('/impact');

    $response->assertSuccessful()
        ->assertSee('Mehnaz Fatima School Excellence Award')
        ->assertSee(route('updates.show', 'mehnaz-fatima-school-excellence-award'))
        ->assertSee('Read details')
        ->assertSee('aria-label="Previous Testimonials"', false)
        ->assertSee('aria-label="Next Testimonials"', false)
        ->assertSee('aria-label="Go to testimonials slide 1"', false)
        ->assertSee('aria-label="Go to testimonials slide 2"', false)
        ->assertSee('aria-label="Previous News Slide"', false)
        ->assertSee('aria-label="Next News Slide"', false)
        ->assertSee('aria-label="Go to news slide 1"', false)
        ->assertSee('aria-label="Go to news slide 2"', false);
});

test('impact redirect routes to /impact', function () {
    $this->get('/our-impact')
        ->assertRedirect('/impact');
});

test('impact hero background image option resolves dynamically from website settings', function () {
    $setting = SiteSetting::current();
    $setting->update([
        'impact_hero_title' => 'Transforming Lives Every Day',
        'impact_hero_subtitle' => 'Our measurable journey across education, therapy, and community inclusion.',
        'impact_hero_bg_image' => 'https://example.com/custom-impact-hero.jpg',
    ]);

    expect($setting->impact_hero_bg_image_url)->toBe('https://example.com/custom-impact-hero.jpg');

    $response = $this->get('/impact');
    $response->assertSuccessful()
        ->assertSee('Transforming Lives Every Day')
        ->assertSee('https://example.com/custom-impact-hero.jpg');
});

test('admin can manage impact hero title and breadcrumb image in website settings', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageImpactPage::class)
        ->assertSuccessful()
        ->fillForm([
            'impact_hero_title' => 'Empowering Every Child',
            'impact_hero_subtitle' => 'Custom impact narrative for testing.',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('site_settings', [
        'impact_hero_title' => 'Empowering Every Child',
        'impact_hero_subtitle' => 'Custom impact narrative for testing.',
    ]);

    Livewire::test(ListImpactMetrics::class)
        ->assertActionExists('breadcrumb_settings');
});
