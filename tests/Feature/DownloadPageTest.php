<?php

use App\Models\AcademicEvent;
use App\Models\Download;
use App\Models\SiteSetting;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
});

test('downloads page responds with 200 ok and displays active forms and documents', function () {
    Download::factory()->admissionForm()->create([
        'title' => 'Student Admission Application Form 2026–2027',
        'is_active' => true,
    ]);

    Download::factory()->jobForm()->create([
        'title' => 'Special Educator Job Application Form',
        'is_active' => true,
    ]);

    $response = $this->get('/downloads');

    $response->assertOk()
        ->assertSee('Downloads &amp; Forms', false)
        ->assertSee('Student Admission Application Form 2026–2027')
        ->assertSee('Special Educator Job Application Form');
});

test('legacy URLs redirect to /downloads', function () {
    $this->get('/download')->assertRedirect('/downloads');
    $this->get('/documents')->assertRedirect('/downloads');
    $this->get('/resources/downloads')->assertRedirect('/downloads');
});

test('inactive downloads are not displayed on downloads page', function () {
    Download::factory()->create([
        'title' => 'Active Public Admission Form',
        'is_active' => true,
    ]);

    Download::factory()->create([
        'title' => 'Draft Inactive Tender Form',
        'is_active' => false,
    ]);

    $response = $this->get('/downloads');

    $response->assertOk()
        ->assertSee('Active Public Admission Form')
        ->assertDontSee('Draft Inactive Tender Form');
});

test('downloads page filters by category query parameter', function () {
    Download::factory()->create([
        'title' => 'Student Admission Application Form 2026',
        'category' => Download::CATEGORY_ADMISSION,
        'is_active' => true,
    ]);

    Download::factory()->create([
        'title' => 'Senior Speech Therapist Job Application Form',
        'category' => Download::CATEGORY_JOB,
        'is_active' => true,
    ]);

    $response = $this->get('/downloads?category='.urlencode(Download::CATEGORY_ADMISSION));

    $response->assertOk()
        ->assertSee('Student Admission Application Form 2026')
        ->assertDontSee('Senior Speech Therapist Job Application Form');
});

test('downloads page filters by search query parameter', function () {
    Download::factory()->create([
        'title' => 'Allied Health Professional Job Application Form',
        'category' => Download::CATEGORY_JOB,
        'is_active' => true,
    ]);

    Download::factory()->create([
        'title' => 'Tuition Fee Concession Application',
        'category' => Download::CATEGORY_ADMISSION,
        'is_active' => true,
    ]);

    $response = $this->get('/downloads?search=Allied+Health');

    $response->assertOk()
        ->assertSee('Allied Health Professional Job Application Form')
        ->assertDontSee('Tuition Fee Concession Application');
});

test('user can download uploaded form file and increment download count', function () {
    Storage::fake('public');

    $fakeFile = UploadedFile::fake()->create('admission-form-2026.pdf', 150, 'application/pdf');
    $storedPath = $fakeFile->storeAs('downloads', 'admission-form.pdf', 'public');

    $download = Download::factory()->create([
        'title' => 'Student Admission Application Form',
        'slug' => 'student-admission-application-form',
        'file_path' => $storedPath,
        'file_name' => 'admission-form.pdf',
        'download_count' => 0,
        'is_active' => true,
    ]);

    $response = $this->get(route('downloads.download', $download));

    $response->assertOk()
        ->assertDownload('admission-form.pdf');

    expect($download->fresh()->download_count)->toBe(1);
});

test('user can preview uploaded pdf file inline', function () {
    Storage::fake('public');

    $fakeFile = UploadedFile::fake()->create('job-application-form.pdf', 120, 'application/pdf');
    $storedPath = $fakeFile->storeAs('downloads', 'job-form.pdf', 'public');

    $download = Download::factory()->create([
        'title' => 'Teaching Faculty Application Form',
        'slug' => 'teaching-faculty-application-form',
        'file_path' => $storedPath,
        'file_name' => 'job-form.pdf',
        'is_active' => true,
    ]);

    $response = $this->get(route('downloads.view', $download));

    $response->assertOk();
});

test('academic circulars with attachments are rendered on downloads page', function () {
    AcademicEvent::factory()->create([
        'title' => 'Spring 2027 Term Circular and Admission Guidelines',
        'attachment_path' => 'circulars/spring-2027.pdf',
        'is_active' => true,
    ]);

    $response = $this->get('/downloads');

    $response->assertOk()
        ->assertSee('Spring 2027 Term Circular and Admission Guidelines');
});

test('google drive download redirects to direct download url and preview redirects to share url', function () {
    $driveUrl = 'https://drive.google.com/file/d/1XyZ987654321AbCdEf/view?usp=sharing';

    $download = Download::factory()->create([
        'title' => 'Large Institutional Report 2026',
        'slug' => 'large-institutional-report-2026',
        'file_path' => null,
        'external_url' => $driveUrl,
        'download_count' => 0,
        'is_active' => true,
    ]);

    $this->get('/downloads')
        ->assertOk()
        ->assertSee('Large Institutional Report 2026')
        ->assertSee('GDRIVE');

    $this->get(route('downloads.download', $download))
        ->assertRedirect('https://drive.google.com/uc?export=download&id=1XyZ987654321AbCdEf');

    expect($download->fresh()->download_count)->toBe(1);

    $this->get(route('downloads.view', $download))
        ->assertRedirect($driveUrl);
});

test('downloads page renders custom breadcrumb background image from site settings', function () {
    $setting = SiteSetting::current();
    $setting->update([
        'downloads_hero_bg_image' => 'https://example.com/custom-downloads-breadcrumb.jpg',
    ]);

    expect($setting->downloads_hero_bg_image_url)->toBe('https://example.com/custom-downloads-breadcrumb.jpg');

    $this->get('/downloads')
        ->assertOk()
        ->assertSee('https://example.com/custom-downloads-breadcrumb.jpg');
});
