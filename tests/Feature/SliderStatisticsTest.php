<?php

use App\Filament\Pages\ManageSettings;
use App\Filament\Pages\ManageThemeOptions;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $this->admin = User::factory()->create([
        'email' => 'admin@mehnazfatima.org',
        'is_active' => true,
    ]);
    $this->admin->assignRole('Super Admin');
});

test('homepage renders statistics section under slider with default cards from theme options', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('homepage-statistics')
        ->assertSee('text-center', false)
        ->assertSee('text-2xl sm:text-3xl lg:text-4xl font-extrabold', false)
        ->assertSee('Statistics')
        ->assertSee('Some Statistics About MFF')
        ->assertSee('Classrooms')
        ->assertSee('Alumni')
        ->assertSee('Teachers')
        ->assertSee('Students')
        ->assertSee('30')
        ->assertSee('900')
        ->assertSee('40')
        ->assertSee('700');
});

test('statistics counter starts from zero on website load in alpine markup', function () {
    $response = $this->get('/');

    $response->assertOk()
        // Checks that initial counter starts at 0 before or upon animation
        ->assertSee('0 +')
        ->assertSee('0+')
        ->assertSee('startVal = 0', false)
        ->assertSee('requestAnimationFrame', false);
});

test('statistics cards render with theme colors and icon colors', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'stats' => [
            [
                'label' => 'Campuses',
                'value' => '12+',
                'icon' => 'building',
                'icon_color' => '#2AAC59',
                'card_theme_color' => '#2AAC59',
                'card_bg_color' => '#ffffff',
                'is_active' => true,
            ],
        ],
    ]);

    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('Campuses')
        ->assertSee('target: 12', false)
        ->assertSee('#2AAC59');
});

test('statistics section can be disabled via theme option toggle', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'stats_section_is_active' => false,
    ]);

    $response = $this->get('/');

    $response->assertOk()
        ->assertDontSee('id="homepage-statistics"', false)
        ->assertDontSee('Some Statistics About MFF');
});

test('admin can access theme options page in filament admin', function () {
    $this->actingAs($this->admin);

    $response = $this->get('/cms_admin_access/theme-options');

    $response->assertOk()
        ->assertSee('Theme Options')
        ->assertSee('Statistics Section (Under Hero Slider)')
        ->assertSee('Enable Statistics Section Under Slider')
        ->assertSee('Statistics Cards')
        ->assertSee('Save Theme Options');
});

test('admin can access theme options tab on website settings page', function () {
    $this->actingAs($this->admin);

    $response = $this->get('/cms_admin_access/settings');

    $response->assertOk()
        ->assertSee('Theme Options')
        ->assertSee('Statistics Section (Under Hero Slider)');
});

test('admin can update statistics via manage theme options livewire page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageThemeOptions::class)
        ->fillForm([
            'stats_section_kicker' => 'Our Numbers',
            'stats_section_title' => 'MFF Achievements by the Numbers',
            'stats_section_is_active' => true,
            'stats' => [
                [
                    'label' => 'Graduates',
                    'value' => '1,200+',
                    'icon' => 'graduation-cap',
                    'icon_color' => '#EF7F2E',
                    'card_theme_color' => '#EF7F2E',
                    'card_bg_color' => '#ffffff',
                    'is_active' => true,
                ],
            ],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $settings = SiteSetting::current();
    expect($settings->stats_section_kicker)->toBe('Our Numbers')
        ->and($settings->stats_section_title)->toBe('MFF Achievements by the Numbers')
        ->and($settings->stats)->toBeArray()
        ->and($settings->stats[0]['label'])->toBe('Graduates');

    $this->get('/')
        ->assertOk()
        ->assertSee('Our Numbers')
        ->assertSee('MFF Achievements by the Numbers')
        ->assertSee('Graduates')
        ->assertSee('target: 1200', false);
});

test('admin can update theme options via manage settings website settings page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageSettings::class)
        ->fillForm([
            'school_name' => 'Mehnaz Fatima Foundation',
            'stats_section_kicker' => 'Statistics',
            'stats_section_title' => 'Key Milestones',
            'stats_section_is_active' => true,
            'stats' => [
                [
                    'label' => 'Total Volunteers',
                    'value' => '350+',
                    'icon' => 'users',
                    'icon_color' => '#2AAC59',
                    'card_theme_color' => '#2AAC59',
                    'card_bg_color' => '#ffffff',
                    'is_active' => true,
                ],
            ],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $settings = SiteSetting::current();
    expect($settings->stats_section_title)->toBe('Key Milestones')
        ->and($settings->stats[0]['label'])->toBe('Total Volunteers')
        ->and($settings->stats[0]['icon_color'])->toBe('#2AAC59');
});
