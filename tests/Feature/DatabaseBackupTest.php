<?php

use App\Filament\Pages\ManageDatabaseBackups;
use App\Models\User;
use App\Services\DatabaseBackupService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use Symfony\Component\HttpKernel\Exception\HttpException;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $this->testBackupDir = storage_path('framework/testing/backups_test');
    if (File::isDirectory($this->testBackupDir)) {
        File::deleteDirectory($this->testBackupDir);
    }
    File::makeDirectory($this->testBackupDir, 0755, true, true);

    $this->backupService = new DatabaseBackupService;
    $this->backupService->setBackupDirectory($this->testBackupDir);
    $this->app->instance(DatabaseBackupService::class, $this->backupService);

    $this->admin = User::factory()->create([
        'name' => 'System Admin',
        'email' => 'admin@mehnazfatima.org',
        'is_active' => true,
    ]);
    $this->admin->assignRole('Super Admin');

    $this->regularUser = User::factory()->create([
        'name' => 'Regular Member',
        'email' => 'member@mehnazfatima.org',
        'is_active' => true,
    ]);
});

afterEach(function () {
    if (isset($this->testBackupDir) && File::isDirectory($this->testBackupDir)) {
        File::deleteDirectory($this->testBackupDir);
    }
});

test('database backup service can create a compressed backup with metadata', function () {
    $result = $this->backupService->createBackup(compress: true, note: 'Feature test backup', createdBy: 'Tester');

    expect($result)->toBeArray()
        ->and($result['filename'])->toEndWith('.sql.gz')
        ->and($result['compressed'])->toBeTrue()
        ->and($result['size_bytes'])->toBeGreaterThan(0)
        ->and($result['sha256'])->toHaveLength(64)
        ->and(File::exists($result['path']))->toBeTrue();

    $metaPath = $result['path'].'.meta.json';
    expect(File::exists($metaPath))->toBeTrue();

    $meta = json_decode(File::get($metaPath), true);
    expect($meta['note'])->toBe('Feature test backup')
        ->and($meta['created_by'])->toBe('Tester');
});

test('database backup service can create an uncompressed raw sql backup', function () {
    $result = $this->backupService->createBackup(compress: false, note: 'Raw SQL test');

    expect($result)->toBeArray()
        ->and($result['filename'])->toEndWith('.sql')
        ->and($result['compressed'])->toBeFalse()
        ->and(File::exists($result['path']))->toBeTrue();

    $content = File::get($result['path']);
    expect($content)->toContain('Mehnaz Fatima Foundation Database Backup');
});

test('database backup service lists all existing backups sorted chronologically', function () {
    $this->backupService->createBackup(compress: true, note: 'First backup');
    sleep(1);
    $this->backupService->createBackup(compress: false, note: 'Second backup');

    $backups = $this->backupService->getBackups();

    expect($backups)->toHaveCount(2)
        ->and($backups->first()['note'])->toBe('Second backup')
        ->and($backups->last()['note'])->toBe('First backup');
});

test('database backup service can delete a backup and its metadata safely', function () {
    $result = $this->backupService->createBackup(compress: true, note: 'To be deleted');

    expect(File::exists($result['path']))->toBeTrue();

    $deleted = $this->backupService->deleteBackup($result['filename']);

    expect($deleted)->toBeTrue()
        ->and(File::exists($result['path']))->toBeFalse()
        ->and(File::exists($result['path'].'.meta.json'))->toBeFalse();
});

test('database backup service retention policy cleans old files while respecting keep count', function () {
    // Create 4 dummy backups with artificial timestamps
    $filenames = ['mff_test_2026-01-01_10-00-00_aaaa.sql.gz', 'mff_test_2026-01-02_10-00-00_bbbb.sql.gz', 'mff_test_2026-01-03_10-00-00_cccc.sql.gz', 'mff_test_2026-01-04_10-00-00_dddd.sql.gz'];

    foreach ($filenames as $name) {
        $path = $this->testBackupDir.DIRECTORY_SEPARATOR.$name;
        File::put($path, 'dummy database backup content');
        // Set file mtime to 60 days ago
        touch($path, time() - (60 * 86400));
    }

    expect($this->backupService->getBackups())->toHaveCount(4);

    // Keep minimum 2 backups, prune files older than 30 days
    $removedCount = $this->backupService->cleanOldBackups(keepCount: 2, keepDays: 30);

    expect($removedCount)->toBe(2)
        ->and($this->backupService->getBackups())->toHaveCount(2);
});

test('database backup service blocks path traversal and invalid filename extensions', function () {
    expect(fn () => $this->backupService->downloadBackup('../../etc/passwd'))
        ->toThrow(HttpException::class);

    expect(fn () => $this->backupService->downloadBackup('malicious.php'))
        ->toThrow(HttpException::class);
});

test('artisan db:backup command creates database snapshot via console', function () {
    $this->artisan('db:backup', ['--note' => 'Artisan test snapshot'])
        ->expectsOutputToContain('Mehnaz Fatima Foundation')
        ->assertSuccessful();

    $backups = $this->backupService->getBackups();
    expect($backups->count())->toBeGreaterThanOrEqual(1);
});

test('guests are redirected when attempting to access database backups page', function () {
    $response = $this->get('/cms_admin_access/database-backups');

    $response->assertRedirect('/cms_admin_access/login');
});

test('non-admin authenticated users cannot access database backups page', function () {
    $this->actingAs($this->regularUser);

    $response = $this->get('/cms_admin_access/database-backups');

    $response->assertForbidden();
});

test('super admin can access database backups page', function () {
    $this->actingAs($this->admin);

    $response = $this->get('/cms_admin_access/database-backups');

    $response->assertOk()
        ->assertSee('Database Backups')
        ->assertSee('Create Backup Now');
});

test('super admin can download backup via secure route', function () {
    $backup = $this->backupService->createBackup(compress: true, note: 'Download test');

    $this->actingAs($this->admin);

    $response = $this->get(route('admin.database-backups.download', ['filename' => $backup['filename']]));

    $response->assertOk()
        ->assertHeader('content-disposition');
});

test('unauthenticated guest cannot download backup via secure route', function () {
    $backup = $this->backupService->createBackup(compress: true);

    $response = $this->get(route('admin.database-backups.download', ['filename' => $backup['filename']]));

    $response->assertRedirect('/cms_admin_access/login');
});

test('regular user is forbidden from downloading backup via secure route', function () {
    $backup = $this->backupService->createBackup(compress: true);

    $this->actingAs($this->regularUser);

    $response = $this->get(route('admin.database-backups.download', ['filename' => $backup['filename']]));

    $response->assertForbidden();
});

test('super admin can delete backup via livewire page', function () {
    $backup = $this->backupService->createBackup(compress: true, note: 'Livewire delete test');

    $this->actingAs($this->admin);

    Livewire::test(ManageDatabaseBackups::class)
        ->call('delete', $backup['filename'])
        ->assertHasNoErrors();

    expect(File::exists($backup['path']))->toBeFalse();
});
