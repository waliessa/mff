<?php

use App\Filament\Resources\GalleryCategories\Pages\CreateGalleryCategory;
use App\Filament\Resources\GalleryCategories\Pages\ListGalleryCategories;
use App\Filament\Resources\GalleryImages\Pages\CreateGalleryImage;
use App\Filament\Resources\GalleryImages\Pages\ListGalleryImages;
use App\Models\GalleryCategory;
use App\Models\GalleryImage;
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

test('admin can access gallery images list in filament', function () {
    $this->actingAs($this->admin);

    $category = GalleryCategory::factory()->create(['name' => 'Campus Life']);
    $image = GalleryImage::factory()->create([
        'gallery_category_id' => $category->id,
    ]);

    Livewire::test(ListGalleryImages::class)
        ->assertSuccessful()
        ->assertSee('Campus Life');
});

test('admin can access gallery categories list in filament', function () {
    $this->actingAs($this->admin);

    $category = GalleryCategory::factory()->create([
        'name' => 'Sports & Celebrations',
    ]);

    Livewire::test(ListGalleryCategories::class)
        ->assertSuccessful()
        ->assertSee('Sports &amp; Celebrations', false);
});

test('admin can create a gallery category', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateGalleryCategory::class)
        ->fillForm([
            'name' => 'Vocational Training',
            'slug' => 'vocational-training',
            'description' => 'Skill building workshops and practical crafts.',
            'is_active' => true,
            'sort_order' => 5,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('gallery_categories', [
        'name' => 'Vocational Training',
        'slug' => 'vocational-training',
    ]);
});

test('admin can create a gallery image', function () {
    Storage::fake('public');
    $this->actingAs($this->admin);

    $category = GalleryCategory::factory()->create();
    $file = UploadedFile::fake()->image('classroom.jpg', 800, 600);

    Livewire::test(CreateGalleryImage::class)
        ->fillForm([
            'gallery_category_id' => $category->id,
            'image' => $file,
            'is_active' => true,
            'sort_order' => 1,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('gallery_images', [
        'gallery_category_id' => $category->id,
        'is_active' => true,
    ]);
});
