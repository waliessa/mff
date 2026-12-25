<?php

use App\Filament\Resources\AlumniRegistrations\Pages\EditAlumniRegistration;
use App\Filament\Resources\AlumniRegistrations\Pages\ListAlumniRegistrations;
use App\Filament\Resources\Alumnis\Pages\CreateAlumni;
use App\Filament\Resources\Alumnis\Pages\EditAlumni;
use App\Filament\Resources\Alumnis\Pages\ListAlumnis;
use App\Models\Alumni;
use App\Models\AlumniRegistration;
use App\Models\AlumniSetting;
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

test('admin can access alumni list in filament', function () {
    $this->actingAs($this->admin);

    $alumni = Alumni::factory()->create([
        'name' => 'Siraj Alam',
        'institution' => 'AKHSS Gilgit',
    ]);

    Livewire::test(ListAlumnis::class)
        ->assertSuccessful()
        ->assertSee('Siraj Alam')
        ->assertSee('AKHSS Gilgit');
});

test('admin can create an alumni story in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateAlumni::class)
        ->fillForm([
            'name' => 'Amal Arif',
            'profession' => 'YES Exchange Scholar',
            'institution' => 'Kennedy-Lugar YES Program',
            'batch' => '2021–2022',
            'story' => 'Amal Arif has been selected Kennedy-Lugar Youth Exchange and Study (YES) program 2021-2022',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 2,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('alumnis', [
        'name' => 'Amal Arif',
        'institution' => 'Kennedy-Lugar YES Program',
        'is_featured' => true,
    ]);
});

test('admin can edit an alumni story in filament', function () {
    $this->actingAs($this->admin);

    $alumni = Alumni::factory()->create([
        'name' => 'Old Name',
        'story' => 'Original story content from student.',
    ]);

    Livewire::test(EditAlumni::class, ['record' => $alumni->getRouteKey()])
        ->fillForm([
            'name' => 'Dr. Shagoofa Updated',
            'profession' => 'Dentist (BDS, IMDC)',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('alumnis', [
        'id' => $alumni->id,
        'name' => 'Dr. Shagoofa Updated',
        'profession' => 'Dentist (BDS, IMDC)',
    ]);
});

test('admin can update breadcrumb image turnstile and page settings via list header action', function () {
    $this->actingAs($this->admin);

    Storage::fake('public');
    $fakeBanner = UploadedFile::fake()->image('new-alumni-hero.jpg');

    Livewire::test(ListAlumnis::class)
        ->callAction('breadcrumb_settings', [
            'breadcrumb_image' => [$fakeBanner],
            'hero_title' => 'Inspiring MFF Alumni',
            'hero_subtitle' => 'Stories of dedication, perseverance, and academic excellence.',
            'hero_breadcrumb_label' => 'Alumni Network',
            'registration_page_title' => 'Register with MFF Alumni',
            'registration_page_subtitle' => 'Connecting past students across Pakistan and abroad.',
            'registration_title' => 'Join Our Alumni Network',
            'registration_description' => 'Connect and inspire younger generations.',
            'registration_url' => '/alumni/register',
            'registration_button_text' => 'Submit Your Story',
            'turnstile_enabled' => true,
            'turnstile_site_key' => '0x4AAAAAAATestSiteKey',
            'turnstile_secret_key' => '0x4AAAAAAATestSecretKey',
            'is_active' => true,
        ])
        ->assertHasNoActionErrors();

    $setting = AlumniSetting::current();
    expect($setting->hero_title)->toBe('Inspiring MFF Alumni')
        ->and($setting->hero_breadcrumb_label)->toBe('Alumni Network')
        ->and($setting->registration_page_title)->toBe('Register with MFF Alumni')
        ->and($setting->turnstile_enabled)->toBeTrue()
        ->and($setting->turnstile_site_key)->toBe('0x4AAAAAAATestSiteKey');
});

test('admin can access alumni registrations list in filament', function () {
    $this->actingAs($this->admin);

    $registration = AlumniRegistration::factory()->create([
        'name' => 'Fatima Zehra',
        'email' => 'fatima.zehra@example.com',
        'current_occupation' => 'Clinical Psychologist',
        'current_city' => 'Gilgit',
        'status' => 'pending',
    ]);

    Livewire::test(ListAlumniRegistrations::class)
        ->assertSuccessful()
        ->assertSee('Fatima Zehra')
        ->assertSee('Clinical Psychologist')
        ->assertSee('Gilgit');
});

test('admin can edit an alumni registration in filament', function () {
    $this->actingAs($this->admin);

    $registration = AlumniRegistration::factory()->create([
        'name' => 'Mehmood Baig',
        'status' => 'pending',
    ]);

    Livewire::test(EditAlumniRegistration::class, ['record' => $registration->getRouteKey()])
        ->fillForm([
            'status' => 'approved',
            'admin_notes' => 'Verified alumnus from 2018 batch.',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('alumni_registrations', [
        'id' => $registration->id,
        'status' => 'approved',
        'admin_notes' => 'Verified alumnus from 2018 batch.',
    ]);
});

test('admin can promote an approved registration to an alumni story', function () {
    $this->actingAs($this->admin);

    $registration = AlumniRegistration::factory()->create([
        'name' => 'Sonia Karim',
        'current_occupation' => 'Architect',
        'field' => 'Engineering & Technology',
        'graduation_year' => '2017',
        'story' => 'Studying at MFF opened horizons of creativity for me.',
        'publish_story_consent' => true,
        'status' => 'pending',
    ]);

    Livewire::test(ListAlumniRegistrations::class)
        ->callTableAction('publish_story', $registration)
        ->assertHasNoTableActionErrors();

    $this->assertDatabaseHas('alumni_registrations', [
        'id' => $registration->id,
        'status' => 'approved',
    ]);

    $this->assertDatabaseHas('alumnis', [
        'name' => 'Sonia Karim',
        'profession' => 'Architect',
        'is_active' => true,
    ]);
});

test('admin has breadcrumb image action on alumni registrations list page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListAlumniRegistrations::class)
        ->assertActionExists('breadcrumb_settings');
});
