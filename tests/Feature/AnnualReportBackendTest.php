<?php

use App\Filament\Resources\AnnualReports\AnnualReportResource;
use App\Filament\Resources\AnnualReports\Pages\CreateAnnualReport;
use App\Filament\Resources\AnnualReports\Pages\EditAnnualReport;
use App\Filament\Resources\AnnualReports\Pages\ListAnnualReports;
use App\Models\AnnualReport;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('annual report resource is configured under dedicated Reports navigation group', function () {
    expect(AnnualReportResource::getNavigationGroup())->toBe('Reports')
        ->and(AnnualReportResource::getModelLabel())->toBe('Annual Report')
        ->and(AnnualReportResource::getNavigationLabel())->toBe('Annual Reports / Governance');
});

test('admin can access annual reports list in filament', function () {
    $this->actingAs($this->admin);

    $report = AnnualReport::factory()->create([
        'year' => '2025',
        'title' => 'Investment in technology and digital transformation',
    ]);

    Livewire::test(ListAnnualReports::class)
        ->assertSuccessful()
        ->assertSee('2025')
        ->assertSee('Investment in technology and digital transformation');
});

test('admin can create an annual report in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateAnnualReport::class)
        ->fillForm([
            'year' => '2024',
            'title' => 'Strengthening partnerships and community outreach programs',
            'category' => 'Annual Report',
            'description' => 'Comprehensive partnerships review.',
            'sort_order' => 4,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('annual_reports', [
        'year' => '2024',
        'title' => 'Strengthening partnerships and community outreach programs',
        'category' => 'Annual Report',
        'sort_order' => 4,
        'is_active' => true,
    ]);
});

test('admin can edit an existing annual report in filament', function () {
    $this->actingAs($this->admin);

    $report = AnnualReport::factory()->create([
        'year' => '2023',
        'title' => 'Draft Highlights',
    ]);

    Livewire::test(EditAnnualReport::class, ['record' => $report->getRouteKey()])
        ->assertSuccessful()
        ->fillForm([
            'title' => 'Record revenue growth and increased employee satisfaction',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $report->refresh();
    expect($report->title)->toBe('Record revenue growth and increased employee satisfaction');
});

test('year and title are required when creating an annual report', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateAnnualReport::class)
        ->fillForm([
            'year' => '',
            'title' => '',
        ])
        ->call('create')
        ->assertHasFormErrors(['year' => 'required', 'title' => 'required']);
});

test('annual report model scopes filter and sort accurately', function () {
    AnnualReport::factory()->create(['year' => '2021', 'sort_order' => 1, 'is_active' => true]);
    AnnualReport::factory()->create(['year' => '2025', 'sort_order' => 5, 'is_active' => true]);
    AnnualReport::factory()->create(['year' => '2023', 'sort_order' => 3, 'is_active' => false]);

    expect(AnnualReport::active()->count())->toBe(2)
        ->and(AnnualReport::active()->ordered()->first()->year)->toBe('2025');
});

test('annual report download and view urls work with external links or files', function () {
    $report = AnnualReport::factory()->create([
        'year' => '2022',
        'title' => 'Launch of innovative product line and sustainability initiatives',
        'external_url' => 'https://example.com/reports/2022.pdf',
        'file' => null,
    ]);

    expect($report->has_file)->toBeTrue()
        ->and($report->view_url)->toBe('https://example.com/reports/2022.pdf')
        ->and($report->download_url)->toBe('https://example.com/reports/2022.pdf');

    $response = $this->get(route('reports.view', $report));
    $response->assertRedirect('https://example.com/reports/2022.pdf');

    $downloadResponse = $this->get(route('reports.download', $report));
    $downloadResponse->assertRedirect('https://example.com/reports/2022.pdf');
});

test('annual reports table component renders table matching mockup layout', function () {
    $reports = collect([
        AnnualReport::factory()->make([
            'year' => '2021',
            'title' => 'Expansion into new markets and enhanced customer engagement',
            'file' => null,
            'external_url' => 'https://example.com/2021.pdf',
        ]),
        AnnualReport::factory()->make([
            'year' => '2025',
            'title' => 'Investment in technology and digital transformation',
            'file' => null,
            'external_url' => null,
        ]),
    ]);

    $view = $this->blade('<x-annual-reports-table :reports="$reports" />', ['reports' => $reports]);

    $view->assertSee('Annual Reports / Governance')
        ->assertSee('Promoting transparency and accountability through our annual reports and governance framework.')
        ->assertSee('Report card')
        ->assertSee('Action')
        ->assertSee('2021')
        ->assertSee('Expansion into new markets and enhanced customer engagement')
        ->assertSee('2025')
        ->assertSee('Investment in technology and digital transformation');
});

test('about page renders the annual reports section', function () {
    AnnualReport::factory()->create([
        'year' => '2025',
        'title' => 'Investment in technology and digital transformation',
        'is_active' => true,
    ]);

    $response = $this->get('/about');
    $response->assertSuccessful()
        ->assertSee('Annual Reports / Governance')
        ->assertSee('Investment in technology and digital transformation');
});
