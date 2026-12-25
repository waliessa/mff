<?php

use App\Filament\Resources\Downloads\DownloadResource;
use App\Filament\Resources\Downloads\Pages\CreateDownload;
use App\Filament\Resources\Downloads\Pages\EditDownload;
use App\Filament\Resources\Downloads\Pages\ListDownloads;
use App\Models\Download;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('download resource is configured under Website Management navigation group', function () {
    expect(DownloadResource::getNavigationGroup())->toBe('Website Management')
        ->and(DownloadResource::getNavigationLabel())->toBe('Downloads & Forms')
        ->and(DownloadResource::getModelLabel())->toBe('Downloadable Form / Document');
});

test('admin can access downloads list in filament', function () {
    $this->actingAs($this->admin);

    $download = Download::factory()->create([
        'title' => 'Early Intervention Admission Application Form',
        'category' => Download::CATEGORY_ADMISSION,
    ]);

    Livewire::test(ListDownloads::class)
        ->assertSuccessful()
        ->assertSee('Early Intervention Admission Application Form')
        ->assertSee(Download::CATEGORY_ADMISSION);
});

test('file upload is required when creating a download in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateDownload::class)
        ->fillForm([
            'title' => 'Student Admission Form Without Attachment',
            'category' => Download::CATEGORY_ADMISSION,
            'file_path' => null,
        ])
        ->call('create')
        ->assertHasFormErrors(['file_path' => 'required']);
});

test('admin can create a download with uploaded file in filament', function () {
    Storage::fake('public');
    $this->actingAs($this->admin);

    $file = UploadedFile::fake()->create('admission-application-form-2026.pdf', 300, 'application/pdf');

    Livewire::test(CreateDownload::class)
        ->fillForm([
            'title' => 'Student Admission Application Form 2026–2027',
            'category' => Download::CATEGORY_ADMISSION,
            'version' => '2026–2027',
            'description' => 'Official admission registration document.',
            'file_path' => $file,
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('downloads', [
        'title' => 'Student Admission Application Form 2026–2027',
        'category' => Download::CATEGORY_ADMISSION,
        'version' => '2026–2027',
        'is_featured' => true,
        'is_active' => true,
    ]);
});

test('admin can edit an existing download in filament', function () {
    $this->actingAs($this->admin);

    $download = Download::factory()->create([
        'title' => 'Draft Speech Therapist Job Form',
        'category' => Download::CATEGORY_JOB,
    ]);

    Livewire::test(EditDownload::class, ['record' => $download->getRouteKey()])
        ->assertSuccessful()
        ->fillForm([
            'title' => 'Updated Speech & Language Pathologist Job Application Form',
            'version' => 'v2.0',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($download->fresh()->title)->toBe('Updated Speech & Language Pathologist Job Application Form')
        ->and($download->fresh()->version)->toBe('v2.0');
});

test('admin can create and edit a download using a google drive link in filament', function () {
    $this->actingAs($this->admin);

    $driveUrl = 'https://drive.google.com/file/d/1AbCdEfGhIjKlMnOpQrStUvWxYz/view?usp=sharing';

    Livewire::test(CreateDownload::class)
        ->set('data.source_type', 'drive')
        ->fillForm([
            'title' => 'Annual School Prospectus 2026–2027 (Drive)',
            'category' => Download::CATEGORY_ACADEMIC,
            'version' => '2026–2027',
            'external_url' => $driveUrl,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $download = Download::where('title', 'Annual School Prospectus 2026–2027 (Drive)')->firstOrFail();

    expect($download->file_path)->toBeNull()
        ->and($download->external_url)->toBe($driveUrl)
        ->and($download->isGoogleDriveLink())->toBeTrue()
        ->and($download->file_type_badge)->toBe('GDRIVE')
        ->and($download->resolved_external_download_url)->toBe('https://drive.google.com/uc?export=download&id=1AbCdEfGhIjKlMnOpQrStUvWxYz');

    Livewire::test(EditDownload::class, ['record' => $download->getRouteKey()])
        ->assertSuccessful()
        ->assertFormSet([
            'source_type' => 'drive',
            'external_url' => $driveUrl,
        ]);
});

test('google drive url is required and validated when drive source is selected', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateDownload::class)
        ->set('data.source_type', 'drive')
        ->fillForm([
            'title' => 'Missing Drive Link Document',
            'category' => Download::CATEGORY_GENERAL,
            'external_url' => null,
        ])
        ->call('create')
        ->assertHasFormErrors(['external_url' => 'required']);
});
