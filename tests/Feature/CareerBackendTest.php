<?php

use App\Filament\Resources\JobApplications\Pages\EditJobApplication;
use App\Filament\Resources\JobApplications\Pages\ListJobApplications;
use App\Filament\Resources\JobListings\Pages\CreateJobListing;
use App\Filament\Resources\JobListings\Pages\EditJobListing;
use App\Filament\Resources\JobListings\Pages\ListJobListings;
use App\Models\CareerSetting;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use App\Services\JobApplicationExporter;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('admin can access job listings list in filament', function () {
    $this->actingAs($this->admin);

    $job = JobListing::factory()->create([
        'title' => 'Clinical Psychologist',
        'department' => 'Rehabilitation & Therapies',
    ]);

    Livewire::test(ListJobListings::class)
        ->assertSuccessful()
        ->assertSee('Clinical Psychologist')
        ->assertSee('Rehabilitation &amp; Therapies', false);
});

test('admin can create a job listing in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateJobListing::class)
        ->fillForm([
            'title' => 'Speech & Articulation Therapist',
            'slug' => 'speech-and-articulation-therapist',
            'department' => 'Rehabilitation & Therapies',
            'employment_type' => 'Full-time',
            'location' => 'Main Campus, Jutial Gilgit',
            'experience_level' => '2-3 Years',
            'positions_count' => 2,
            'description' => '<p>Speech therapy role providing articulation and sensory interventions.</p>',
            'posted_date' => now()->toDateString(),
            'closing_date' => now()->addDays(25)->toDateString(),
            'status' => 'open',
            'auto_archive_on_close' => true,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('job_listings', [
        'slug' => 'speech-and-articulation-therapist',
        'department' => 'Rehabilitation & Therapies',
        'auto_archive_on_close' => true,
        'status' => 'open',
    ]);
});

test('admin can edit an existing job listing', function () {
    $this->actingAs($this->admin);

    $job = JobListing::factory()->create([
        'title' => 'Draft Accountant',
    ]);

    Livewire::test(EditJobListing::class, ['record' => $job->getRouteKey()])
        ->fillForm([
            'title' => 'Senior Accountant & Auditor',
            'salary_range' => 'PKR 85,000 - 110,000',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('job_listings', [
        'id' => $job->id,
        'title' => 'Senior Accountant & Auditor',
        'salary_range' => 'PKR 85,000 - 110,000',
    ]);
});

test('admin can archive an open job via table action', function () {
    $this->actingAs($this->admin);

    $job = JobListing::factory()->create([
        'status' => 'open',
        'closing_date' => now()->addDays(10),
    ]);

    Livewire::test(ListJobListings::class)
        ->callTableAction('archive_job', $job)
        ->assertHasNoTableActionErrors();

    expect($job->fresh()->status)->toBe('archived');
});

test('admin can reopen an expired job with a new deadline', function () {
    $this->actingAs($this->admin);

    $job = JobListing::factory()->expired()->create([
        'status' => 'closed',
    ]);

    $newDate = now()->addDays(30)->toDateString();

    Livewire::test(ListJobListings::class)
        ->callTableAction('reopen_job', $job, [
            'new_closing_date' => $newDate,
        ])
        ->assertHasNoTableActionErrors();

    $fresh = $job->fresh();
    expect($fresh->status)->toBe('open')
        ->and($fresh->closing_date->toDateString())->toBe($newDate);
});

test('admin can update career settings and archive options via header action', function () {
    $this->actingAs($this->admin);

    Storage::fake('public');
    $fakeBanner = UploadedFile::fake()->image('career-hero.jpg');

    Livewire::test(ListJobListings::class)
        ->callAction('career_settings', [
            'breadcrumb_image' => [$fakeBanner],
            'hero_title' => 'Careers at Mehnaz Fatima',
            'hero_breadcrumb_label' => 'Join Us',
            'show_archived_jobs' => true,
            'auto_archive_expired' => true,
            'hr_email' => 'careers@mff.org.pk',
            'hr_phone' => '+92 5811 454966',
            'turnstile_enabled' => true,
            'turnstile_site_key' => '0x4AAAAAAATestSiteKey',
            'turnstile_secret_key' => '0x4AAAAAAATestSecretKey',
            'is_active' => true,
        ])
        ->assertHasNoActionErrors();

    $setting = CareerSetting::current();
    expect($setting->hero_title)->toBe('Careers at Mehnaz Fatima')
        ->and($setting->hero_breadcrumb_label)->toBe('Join Us')
        ->and($setting->show_archived_jobs)->toBeTrue()
        ->and($setting->auto_archive_expired)->toBeTrue()
        ->and($setting->hr_email)->toBe('careers@mff.org.pk')
        ->and($setting->turnstile_enabled)->toBeTrue();
});

test('admin can access job applications list in filament', function () {
    $this->actingAs($this->admin);

    $job = JobListing::factory()->create(['title' => 'Pediatric OT']);
    $application = JobApplication::factory()->create([
        'job_listing_id' => $job->id,
        'applicant_name' => 'Kashif Ali',
        'email' => 'kashif@example.com',
        'status' => 'pending',
    ]);

    Livewire::test(ListJobApplications::class)
        ->assertSuccessful()
        ->assertSee('Kashif Ali')
        ->assertSee('Pediatric OT');
});

test('admin can review a job application and update status', function () {
    $this->actingAs($this->admin);

    $application = JobApplication::factory()->create([
        'status' => 'pending',
    ]);

    Livewire::test(EditJobApplication::class, ['record' => $application->getRouteKey()])
        ->fillForm([
            'status' => 'shortlisted',
            'admin_notes' => 'Invited for clinical demonstration on Monday.',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('job_applications', [
        'id' => $application->id,
        'status' => 'shortlisted',
        'admin_notes' => 'Invited for clinical demonstration on Monday.',
    ]);
});

test('job application exporter generates excel download response', function () {
    $job = JobListing::factory()->create([
        'title' => 'Speech Therapist',
        'department' => 'Rehabilitation & Therapies',
    ]);

    $app = JobApplication::factory()->create([
        'job_listing_id' => $job->id,
        'applicant_name' => 'Fatima Batool',
        'email' => 'fatima@example.com',
        'status' => 'shortlisted',
    ]);

    $exporter = app(JobApplicationExporter::class);
    $response = $exporter->export(JobApplication::where('id', $app->id)->get());

    expect($response)->toBeInstanceOf(BinaryFileResponse::class)
        ->and($response->headers->get('content-type'))->toBe('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    $file = $response->getFile();
    expect($file->getSize())->toBeGreaterThan(100);
});

test('admin can filter job applications by recency in filament', function () {
    $this->actingAs($this->admin);

    $todayJob = JobListing::factory()->create(['title' => 'Early Childhood Educator']);
    $oldJob = JobListing::factory()->create(['title' => 'Audiologist']);

    $todayApp = JobApplication::factory()->create([
        'job_listing_id' => $todayJob->id,
        'applicant_name' => 'Recent Candidate',
        'created_at' => now(),
    ]);

    $oldApp = JobApplication::factory()->create([
        'job_listing_id' => $oldJob->id,
        'applicant_name' => 'Past Month Candidate',
        'created_at' => now()->subDays(45),
    ]);

    Livewire::test(ListJobApplications::class)
        ->assertCanSeeTableRecords([$todayApp, $oldApp])
        ->filterTable('recency', 'today')
        ->assertCanSeeTableRecords([$todayApp])
        ->assertCanNotSeeTableRecords([$oldApp]);
});

test('admin can filter job applications by vacancy state in filament', function () {
    $this->actingAs($this->admin);

    $openJob = JobListing::factory()->create([
        'title' => 'Open Vacancy Special Educator',
        'status' => 'open',
        'closing_date' => now()->addDays(20),
    ]);

    $closedJob = JobListing::factory()->expired()->create([
        'title' => 'Closed Vacancy Psychologist',
        'status' => 'closed',
    ]);

    $openApp = JobApplication::factory()->create([
        'job_listing_id' => $openJob->id,
        'applicant_name' => 'Applicant For Open',
    ]);

    $closedApp = JobApplication::factory()->create([
        'job_listing_id' => $closedJob->id,
        'applicant_name' => 'Applicant For Closed',
    ]);

    Livewire::test(ListJobApplications::class)
        ->filterTable('job_vacancy_state', 'open')
        ->assertCanSeeTableRecords([$openApp])
        ->assertCanNotSeeTableRecords([$closedApp])
        ->filterTable('job_vacancy_state', 'closed')
        ->assertCanSeeTableRecords([$closedApp])
        ->assertCanNotSeeTableRecords([$openApp]);
});

test('admin can export applications via header action on applications page', function () {
    $this->actingAs($this->admin);

    $job = JobListing::factory()->create(['title' => 'Music Therapist']);
    JobApplication::factory()->count(2)->create(['job_listing_id' => $job->id]);

    Livewire::test(ListJobApplications::class)
        ->callAction('export_excel', [
            'job_listing_id' => $job->id,
        ])
        ->assertFileDownloaded();
});

test('admin can export applicants directly from job listings table action', function () {
    $this->actingAs($this->admin);

    $job = JobListing::factory()->create(['title' => 'Occupational Therapist']);
    JobApplication::factory()->count(3)->create(['job_listing_id' => $job->id]);

    Livewire::test(ListJobListings::class)
        ->callTableAction('export_applicants', $job)
        ->assertFileDownloaded();
});

test('admin can export selected applications via table bulk action', function () {
    $this->actingAs($this->admin);

    $job = JobListing::factory()->create(['title' => 'Speech Therapist']);
    $apps = JobApplication::factory()->count(2)->create(['job_listing_id' => $job->id]);

    Livewire::test(ListJobApplications::class)
        ->callTableBulkAction('export_selected', $apps)
        ->assertFileDownloaded();
});
