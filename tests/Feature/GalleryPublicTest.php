<?php

use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public gallery page returns 200 and renders categories and images with lightbox', function () {
    $category = GalleryCategory::factory()->create([
        'name' => 'Campus & Classrooms',
        'slug' => 'campus-classrooms',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    $activeImage = GalleryImage::factory()->create([
        'gallery_category_id' => $category->id,
        'title' => 'Sensory Integration Play Therapy',
        'caption' => 'Hands-on sensory therapy activity with students.',
        'image' => 'images/sample-therapy.jpg',
        'location' => 'Rehab Wing Jutial',
        'is_active' => true,
        'is_featured' => true,
    ]);

    $response = $this->get(route('gallery.index'));

    $response->assertSuccessful()
        ->assertSee('Campus &amp; Activities Photo Gallery', false)
        ->assertSee('Photo Gallery &amp; Campus Life', false)
        ->assertSee('images/default-breadcrum.jpg', false)
        ->assertDontSee('Visual glimpses into our inclusive classrooms')
        ->assertSee('Campus &amp; Classrooms', false)
        ->assertSee('Sensory Integration Play Therapy')
        ->assertSee('Rehab Wing Jutial')
        ->assertSee('openLightbox')
        ->assertSee('closeLightbox')
        ->assertSee('allImages');
});

test('inactive images and categories are excluded from public gallery view', function () {
    $activeCategory = GalleryCategory::factory()->create([
        'name' => 'Active Category',
        'is_active' => true,
    ]);

    $inactiveCategory = GalleryCategory::factory()->create([
        'name' => 'Hidden Inactive Category',
        'is_active' => false,
    ]);

    $activeImage = GalleryImage::factory()->create([
        'gallery_category_id' => $activeCategory->id,
        'title' => 'Visible Campus Photo',
        'is_active' => true,
    ]);

    $inactiveImage = GalleryImage::factory()->create([
        'gallery_category_id' => $activeCategory->id,
        'title' => 'Hidden Draft Photo',
        'is_active' => false,
    ]);

    $response = $this->get(route('gallery.index'));

    $response->assertSuccessful()
        ->assertSee('Visible Campus Photo')
        ->assertDontSee('Hidden Draft Photo')
        ->assertDontSee('Hidden Inactive Category');
});

test('legacy and friendly gallery routes redirect to canonical gallery page', function () {
    $this->get('/image-gallery')->assertRedirect('/gallery');
    $this->get('/photos')->assertRedirect('/gallery');
    $this->get('/media/gallery')->assertRedirect('/gallery');
});

test('public gallery view includes pagination logic and controls', function () {
    $response = $this->get(route('gallery.index'));

    $response->assertSuccessful()
        ->assertSee('paginatedImages')
        ->assertSee('totalPages')
        ->assertSee('currentPage')
        ->assertSee('goToPage');
});
