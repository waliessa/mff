<?php

use App\Filament\Resources\ImpactMetrics\Pages\CreateImpactMetric;
use App\Filament\Resources\ImpactMetrics\Pages\EditImpactMetric;
use App\Filament\Resources\ImpactMetrics\Pages\ListImpactMetrics;
use App\Filament\Resources\ImpactMetrics\Pages\ViewImpactMetric;
use App\Models\ImpactMetric;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('homepage renders active impact metrics in ordered sequence', function () {
    ImpactMetric::query()->delete();

    ImpactMetric::factory()->create([
        'title' => 'Second Metric Ordered',
        'value' => '250+',
        'sort_order' => 20,
        'is_active' => true,
    ]);

    ImpactMetric::factory()->create([
        'title' => 'First Metric Ordered',
        'value' => '100+',
        'sort_order' => 10,
        'is_active' => true,
    ]);

    ImpactMetric::factory()->inactive()->create([
        'title' => 'Inactive Metric Hidden',
        'value' => '999+',
        'sort_order' => 5,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('First Metric Ordered');
    $response->assertSee('100+');
    $response->assertSee('Second Metric Ordered');
    $response->assertSee('250+');
    $response->assertDontSee('Inactive Metric Hidden');
    $response->assertDontSee('999+');
});

test('homepage displays metric fields with theme colors and icons', function () {
    ImpactMetric::query()->delete();

    ImpactMetric::factory()->create([
        'title' => 'Specialized Therapy Served',
        'value' => '850+',
        'description' => 'Dedicated therapy sessions provided to children in need.',
        'icon' => 'heart',
        'color' => 'orange',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    ImpactMetric::factory()->create([
        'title' => 'Graduates in Mainstream',
        'value' => '320+',
        'description' => 'Children integrated into mainstream schools.',
        'icon' => 'certificate',
        'color' => 'green',
        'sort_order' => 2,
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Specialized Therapy Served');
    $response->assertSee('850+');
    $response->assertSee('Dedicated therapy sessions provided to children in need.');
    $response->assertSee('#EF7F2E');

    $response->assertSee('Graduates in Mainstream');
    $response->assertSee('320+');
    $response->assertSee('Children integrated into mainstream schools.');
    $response->assertSee('#2AAC59');
});

test('admin can access filament impact metric list page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListImpactMetrics::class)
        ->assertSuccessful();
});

test('admin can create an impact metric via filament create page', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateImpactMetric::class)
        ->fillForm([
            'title' => 'Therapy Patients',
            'value' => '120+',
            'description' => 'Pediatric occupational therapy patients treated.',
            'icon' => 'heart',
            'color' => 'green',
            'sort_order' => 3,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('impact_metrics', [
        'title' => 'Therapy Patients',
        'value' => '120+',
        'description' => 'Pediatric occupational therapy patients treated.',
        'icon' => 'heart',
        'color' => 'green',
        'sort_order' => 3,
        'is_active' => true,
    ]);
});

test('admin can edit and view impact metric via filament', function () {
    $this->actingAs($this->admin);

    $metric = ImpactMetric::factory()->create([
        'title' => 'Original Metric Title',
        'value' => '50+',
    ]);

    Livewire::test(EditImpactMetric::class, ['record' => $metric->id])
        ->assertSuccessful()
        ->assertFormSet([
            'title' => 'Original Metric Title',
            'value' => '50+',
        ]);

    Livewire::test(ViewImpactMetric::class, ['record' => $metric->id])
        ->assertSuccessful();
});

test('admin can configure section title, small paragraph, and optional closing paragraph from impact list page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListImpactMetrics::class)
        ->callAction('configure_section', [
            'impact_title' => 'Transforming Lives Every Day',
            'impact_subtitle' => 'A small paragraph describing our community milestones and inclusive growth.',
            'impact_footer_text' => 'All statistics audited and certified annually.',
        ])
        ->assertHasNoActionErrors();

    $this->assertDatabaseHas('site_settings', [
        'impact_title' => 'Transforming Lives Every Day',
        'impact_subtitle' => 'A small paragraph describing our community milestones and inclusive growth.',
        'impact_footer_text' => 'All statistics audited and certified annually.',
    ]);
});

test('homepage displays custom impact section title, small paragraph, and closing paragraph', function () {
    $setting = SiteSetting::first() ?? new SiteSetting;
    $setting->impact_title = 'Measurable Impact in GB';
    $setting->impact_subtitle = 'This is our custom introductory small paragraph highlighting achievements.';
    $setting->impact_footer_text = 'This is our closing small paragraph note.';
    $setting->save();

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Measurable Impact in GB');
    $response->assertSee('This is our custom introductory small paragraph highlighting achievements.');
    $response->assertSee('This is our closing small paragraph note.');
});
