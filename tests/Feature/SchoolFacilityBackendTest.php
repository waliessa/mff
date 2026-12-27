<?php

use App\Filament\Resources\SchoolFacilities\Pages\CreateSchoolFacility;
use App\Filament\Resources\SchoolFacilities\Pages\EditSchoolFacility;
use App\Filament\Resources\SchoolFacilities\Pages\ListSchoolFacilities;
use App\Models\SchoolFacility;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('admin can access school facilities list in filament', function () {
    $this->actingAs($this->admin);

    $facility = SchoolFacility::factory()->create([
        'title' => 'Sensory Integration Gymnasium',
    ]);

    Livewire::test(ListSchoolFacilities::class)
        ->assertSuccessful()
        ->assertSee('Sensory Integration Gymnasium');
});

test('admin can create a school facility with title and rich description', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateSchoolFacility::class)
        ->fillForm([
            'title' => 'STEM & Robotics Discovery Lab',
            'slug' => 'stem-robotics-discovery-lab',
            'description' => '<p>Equipped with <strong>assistive robotics</strong> and sensor kits.</p>',
            'category' => 'Science & Technology',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('school_facilities', [
        'title' => 'STEM & Robotics Discovery Lab',
        'slug' => 'stem-robotics-discovery-lab',
        'category' => 'Science & Technology',
        'is_featured' => true,
        'is_active' => true,
    ]);
});

test('admin can edit a school facility', function () {
    $this->actingAs($this->admin);

    $facility = SchoolFacility::factory()->create([
        'title' => 'Old Facility Title',
    ]);

    Livewire::test(EditSchoolFacility::class, ['record' => $facility->getRouteKey()])
        ->assertSuccessful()
        ->fillForm([
            'title' => 'Updated Facility Title',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($facility->refresh()->title)->toBe('Updated Facility Title');
});

test('admin can delete a school facility', function () {
    $this->actingAs($this->admin);

    $facility = SchoolFacility::factory()->create();

    Livewire::test(EditSchoolFacility::class, ['record' => $facility->getRouteKey()])
        ->callAction('delete');

    $this->assertModelMissing($facility);
});

test('school facility create page exposes full rich editor toolbar tools', function () {
    $response = $this->actingAs($this->admin)->get('/cms_admin_access/school-facilities/create');

    $response->assertOk()
        ->assertSee('Facility Description &amp; Features', false)
        ->assertSee('Additional Gallery Images')
        ->assertSee('h1')
        ->assertSee('h2')
        ->assertSee('table')
        ->assertSee('grid')
        ->assertSee('details');
});

test('school facility gallery images cast to array and resolve urls', function () {
    $facility = SchoolFacility::factory()->create([
        'image' => 'images/cause-education.jpg',
        'images' => [
            'images/hero-1.jpg',
            'images/hero-2.jpg',
        ],
    ]);

    $facility->refresh();

    expect($facility->images)->toBeArray()
        ->and($facility->images)->toHaveCount(2)
        ->and($facility->gallery_images)->toHaveCount(3);
});

test('school facility uses default facility image when no image is uploaded', function () {
    $facility = SchoolFacility::factory()->create([
        'image' => null,
        'images' => null,
    ]);

    expect($facility->image_url)->toEndWith('/images/facilities/default-facility.jpg')
        ->and($facility->gallery_images)->toBe([$facility->image_url]);
});
