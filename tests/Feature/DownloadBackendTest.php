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
