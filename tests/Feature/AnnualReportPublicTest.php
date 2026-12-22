<?php

use App\Models\AnnualReport;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('public annual reports page returns 200 and renders reports and breadcrumbs', function () {
    $report2024 = AnnualReport::factory()->create([
        'year' => '2024',
        'title' => 'Annual Progress Report 2024 - Inclusive Learning',
        'description' => 'Comprehensive achievements and audited impact metrics for fiscal year 2024.',
        'category' => 'Annual Report',
        'is_active' => true,
    ]);

    $response = $this->get(route('reports.index'));

    $response->assertSuccessful()
        ->assertSee('Home')
        ->assertSee('About Us')
        ->assertSee('Annual Reports')
        ->assertSee('Annual Reports & Financial Statements')
        ->assertSee('Annual Progress Report 2024 - Inclusive Learning');
});

test('public annual reports page renders statistics section under annual report', function () {
    SiteSetting::current()->update([
        'stats_section_is_active' => true,
        'stats_section_kicker' => 'Impact by the Numbers',
        'stats_section_title' => 'MFF Educational & Community Milestones',
        'stats' => [
            [
                'label' => 'Inclusive Students',
                'value' => '850 +',
                'icon' => 'students',
                'is_active' => true,
            ],
            [
                'label' => 'Certified Educators',
                'value' => '55 +',
                'icon' => 'teachers',
                'is_active' => true,
            ],
        ],
    ]);

    $response = $this->get(route('reports.index'));

    $response->assertSuccessful()
        ->assertSee('Impact by the Numbers')
        ->assertSee('MFF Educational & Community Milestones')
        ->assertSee('Inclusive Students')
        ->assertSee('target: 850', false)
        ->assertSee('Certified Educators')
        ->assertSee('target: 55', false);
});

test('reports route aliases redirect to canonical annual-reports page', function () {
    $this->get('/reports')->assertRedirect(route('reports.index'));
    $this->get('/annual-report')->assertRedirect(route('reports.index'));
});

test('download route downloads existing report file', function () {
    Storage::fake('public');
    $file = UploadedFile::fake()->create('sample-annual-report-2024.pdf', 500, 'application/pdf');
    $storedPath = $file->store('reports', 'public');

    $report = AnnualReport::factory()->create([
        'year' => '2024',
        'title' => 'Official Financial Audit 2024',
        'file' => $storedPath,
        'is_active' => true,
    ]);

    $response = $this->get(route('reports.download', $report));

    $response->assertSuccessful();
    $response->assertDownload('Annual-Report-2024-official-financial-audit-2024.pdf');
});

test('view route serves report file directly in browser', function () {
    Storage::fake('public');
    $file = UploadedFile::fake()->create('sample-view-report.pdf', 300, 'application/pdf');
    $storedPath = $file->store('reports', 'public');

    $report = AnnualReport::factory()->create([
        'year' => '2023',
        'title' => 'Audited Accounts 2023',
        'file' => $storedPath,
        'is_active' => true,
    ]);

    $response = $this->get(route('reports.view', $report));

    $response->assertSuccessful();
});

test('public annual reports page renders downloadable files interface with table and cards', function () {
    $report = AnnualReport::factory()->create([
        'year' => '2025',
        'title' => 'Audited Governance Report 2025',
        'file' => 'annual-reports/mff-annual-report-2025.pdf',
        'is_active' => true,
    ]);

    $response = $this->get(route('reports.index'));

    $response->assertSuccessful()
        ->assertSee('Official Downloadable Documents')
        ->assertSee('Table')
        ->assertSee('Cards')
        ->assertSee('Download File')
        ->assertSee('Download PDF')
        ->assertSee('Audited Governance Report 2025');
});

test('inactive annual reports are not displayed on public page', function () {
    $active = AnnualReport::factory()->create([
        'title' => 'Visible Active Report',
        'is_active' => true,
    ]);

    $inactive = AnnualReport::factory()->create([
        'title' => 'Hidden Draft Report',
        'is_active' => false,
    ]);

    $response = $this->get(route('reports.index'));

    $response->assertSuccessful()
        ->assertSee('Visible Active Report')
        ->assertDontSee('Hidden Draft Report');
});
