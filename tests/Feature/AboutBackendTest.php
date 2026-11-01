<?php

use App\Filament\Pages\ManageAboutPage;
use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\AboutPillars\Pages\CreateAboutPillar;
use App\Filament\Resources\AboutPillars\Pages\ListAboutPillars;
use App\Filament\Resources\Accreditations\Pages\CreateAccreditation;
use App\Filament\Resources\Accreditations\Pages\ListAccreditations;
use App\Filament\Resources\CallToActions\Pages\CreateCallToAction;
use App\Filament\Resources\CallToActions\Pages\ListCallToActions;
use App\Filament\Resources\HistoryMilestones\Pages\CreateHistoryMilestone;
use App\Filament\Resources\HistoryMilestones\Pages\ListHistoryMilestones;
use App\Models\CallToAction;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('admin can access filament history milestones list and create pages', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListHistoryMilestones::class)
        ->assertSuccessful();

    Livewire::test(CreateHistoryMilestone::class)
        ->assertSuccessful();
});

test('admin can access filament about pillars list and create pages', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListAboutPillars::class)
        ->assertSuccessful();

    Livewire::test(CreateAboutPillar::class)
        ->assertSuccessful();
});

test('admin can access filament accreditations list and create pages', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListAccreditations::class)
        ->assertSuccessful();

    Livewire::test(CreateAccreditation::class)
        ->assertSuccessful();
});

test('admin can access filament call to action banners list and create pages', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListCallToActions::class)
        ->assertSuccessful();

    Livewire::test(CreateCallToAction::class)
        ->assertSuccessful();
});

test('admin can create a history milestone in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateHistoryMilestone::class)
        ->fillForm([
            'year' => '2026',
            'year_badge' => 'New Era',
            'title' => 'Launched Advanced Assistive AI and Inclusive Smart Campus',
            'summary' => 'Comprehensive digital classrooms and therapy labs.',
            'body' => 'Expanded specialized facilities to provide state of the art assistive learning.',
            'key_achievement' => 'First AI-assisted inclusive campus in Gilgit-Baltistan.',
            'sort_order' => 10,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('history_milestones', [
        'year' => '2026',
        'title' => 'Launched Advanced Assistive AI and Inclusive Smart Campus',
    ]);
});

test('admin can create an accreditation in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateAccreditation::class)
        ->fillForm([
            'title' => 'United Nations Global Compact Signatory',
            'acronym' => 'UNGC',
            'badge' => 'UN Global Standard',
            'description' => 'Committed to international sustainability and inclusive education principles.',
            'website_url' => 'https://unglobalcompact.org',
            'sort_order' => 1,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('accreditations', [
        'acronym' => 'UNGC',
        'badge' => 'UN Global Standard',
    ]);
});

test('cta banner targets selected pages dynamically and filters correctly', function () {
    CallToAction::query()->delete();

    // CTA 1: only for home page
    CallToAction::factory()->create([
        'heading' => 'Home Only Unique Banner',
        'display_pages' => ['home'],
        'is_active' => true,
    ]);

    // CTA 2: for about page
    CallToAction::factory()->create([
        'heading' => 'Custom About Page Dynamic CTA',
        'display_pages' => ['about'],
        'is_active' => true,
    ]);

    // Requesting about page should see About CTA and NOT see Home CTA
    $response = $this->get('/about');

    $response->assertOk();
    $response->assertSee('Custom About Page Dynamic CTA');
    $response->assertDontSee('Home Only Unique Banner');
});

test('admin can access dedicated about page settings in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageAboutPage::class)
        ->assertSuccessful()
        ->assertSee('About Page Settings')
        ->assertSee('Hero & Breadcrumb')
        ->assertSee('Introduction')
        ->assertSee('Our Story / Journey');
});

test('website settings page does not include removed tabs', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageSettings::class)
        ->assertSuccessful()
        ->assertSee('General')
        ->assertSee('Contact')
        ->assertSee('Social')
        ->assertSee('Integrations')
        ->assertDontSee('Our Impact')
        ->assertDontSee('Latest Insights')
        ->assertDontSee('Updates & Events')
        ->assertDontSee('Newsletter')
        ->assertDontSee('About Page');
});

test('admin can update about page settings in manage about page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageAboutPage::class)
        ->fillForm([
            'about_hero_title' => 'Empowering Every Learner',
            'about_hero_subtitle' => 'Custom hero subtitle for about page test.',
            'about_hero_breadcrumb_label' => 'Who We Are',
            'about_intro_kicker' => 'OUR CORE MISSION',
            'about_intro_title' => 'Building Inclusive Futures in Gilgit',
            'about_intro_image_badge' => 'Certified Non-Profit Leader',
            'about_story_kicker' => 'OUR EVOLUTION',
            'about_story_title' => 'From Roots to Movement',
            'about_story_milestones' => [
                [
                    'era' => '1998',
                    'bold_text' => 'Foundational Milestone',
                    'description' => 'The journey began with modest classrooms and big aspirations.',
                    'color' => 'orange',
                ],
            ],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('site_settings', [
        'about_hero_title' => 'Empowering Every Learner',
        'about_hero_breadcrumb_label' => 'Who We Are',
        'about_intro_kicker' => 'OUR CORE MISSION',
        'about_intro_title' => 'Building Inclusive Futures in Gilgit',
        'about_story_title' => 'From Roots to Movement',
    ]);

    $response = $this->get('/about');
    $response->assertOk();
    $response->assertSee('Empowering Every Learner');
    $response->assertSee('Who We Are');
    $response->assertSee('OUR CORE MISSION');
    $response->assertSee('Building Inclusive Futures in Gilgit');
    $response->assertSee('Foundational Milestone');
});

test('about page respects active toggles for introduction and story', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'about_intro_is_active' => false,
        'about_story_is_active' => false,
    ]);

    $response = $this->get('/about');
    $response->assertOk();
    $response->assertDontSee('About Mehnaz Fatima Foundation (MFF)');
    $response->assertDontSee('From a Small Montessori to a Regional Movement');
});

test('about page displays custom uploaded hero, intro and story image urls', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'about_hero_bg_image' => 'about/hero/test-hero-banner.jpg',
        'about_intro_image' => 'about/intro/test-classroom-custom.jpg',
        'about_story_image' => 'about/story/test-story-custom.jpg',
    ]);

    $response = $this->get('/about');
    $response->assertOk();
    $response->assertSee('test-hero-banner.jpg');
    $response->assertSee('test-classroom-custom.jpg');
    $response->assertSee('test-story-custom.jpg');
});
