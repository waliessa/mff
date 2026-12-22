<?php

use App\Models\SchoolFacility;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public facilities page returns 200 and renders breadcrumbs and facilities', function () {
    SchoolFacility::factory()->create([
        'title' => 'Sensory Integration Gymnasium',
        'category' => 'Special Needs & Therapy',
        'is_active' => true,
    ]);

    $response = $this->get(route('facilities.index'));

    $response->assertSuccessful()
        ->assertSee('Home')
        ->assertSee('School Facilities')
        ->assertSee('images/facilities/facility-breadcrumb.jpg', false)
        ->assertSee('Sensory Integration Gymnasium')
        ->assertSee('Special Needs &amp; Therapy', false);
});

test('public facilities page renders rich editor HTML description', function () {
    SchoolFacility::factory()->create([
        'title' => 'Montessori Early Childhood Wing',
        'description' => '<p>Features <strong>Maria Montessori apparatus</strong> and sensory pathways.</p>',
        'is_active' => true,
    ]);

    $response = $this->get(route('facilities.index'));

    $response->assertSuccessful()
        ->assertSee('Maria Montessori apparatus')
        ->assertSee('page-rich-content');
});

test('public facilities page filters by category', function () {
    SchoolFacility::factory()->create([
        'title' => 'Therapy Room Alpha',
        'category' => 'Therapy',
        'is_active' => true,
    ]);

    SchoolFacility::factory()->create([
        'title' => 'Robotics Computer Lab',
        'category' => 'Technology',
        'is_active' => true,
    ]);

    $response = $this->get(route('facilities.index', ['category' => 'Therapy']));

    $response->assertSuccessful()
        ->assertSee('Therapy Room Alpha')
        ->assertDontSee('Robotics Computer Lab')
        ->assertSee('Category: Therapy');
});

test('public facilities page filters by search keyword', function () {
    SchoolFacility::factory()->create([
        'title' => 'Speech Articulation Clinic',
        'description' => '<p>Clinical audiology and voice modulation tools.</p>',
        'is_active' => true,
    ]);

    SchoolFacility::factory()->create([
        'title' => 'Football Ground Complex',
        'description' => '<p>All-weather athletics turf.</p>',
        'is_active' => true,
    ]);

    $response = $this->get(route('facilities.index', ['search' => 'Audiology']));

    $response->assertSuccessful()
        ->assertSee('Speech Articulation Clinic')
        ->assertDontSee('Football Ground Complex');
});

test('public facilities page shows empty state when no records match', function () {
    SchoolFacility::factory()->create([
        'title' => 'Existing Facility',
        'is_active' => true,
    ]);

    $response = $this->get(route('facilities.index', ['search' => 'NonExistentFacilityQuery123']));

    $response->assertSuccessful()
        ->assertSee('No Facilities Found')
        ->assertSee('View All School Facilities');
});

test('public facilities show page displays redesigned overview without specifications sidebar', function () {
    $facility = SchoolFacility::factory()->create([
        'title' => 'Audio-Visual Resource Library',
        'slug' => 'audio-visual-resource-library',
        'description' => '<p>Over 8,000 volumes with <em>multimedia screening stations</em>.</p>',
        'is_active' => true,
    ]);

    $response = $this->get(route('facilities.show', $facility->slug));

    $response->assertSuccessful()
        ->assertSee('Audio-Visual Resource Library')
        ->assertSee('images/facilities/facility-breadcrumb.jpg', false)
        ->assertSee('multimedia screening stations', false)
        ->assertSee('Facility Overview')
        ->assertSee('Back to All Facilities')
        ->assertSee('aria-label="Facility Image Zoom Preview"', false)
        ->assertDontSee('Facility Specifications')
        ->assertDontSee('Facility Overview &amp; Specifications', false)
        ->assertDontSee('Visit Our Campus')
        ->assertDontSee('Schedule a Campus Visit');
});

test('public facilities show page renders multi-image gallery and lightbox navigation', function () {
    $facility = SchoolFacility::factory()->create([
        'title' => 'Science & STEM Discovery Laboratory',
        'slug' => 'science-stem-lab-gallery',
        'image' => 'images/cause-education.jpg',
        'images' => [
            'images/hero-1.jpg',
            'images/hero-2.jpg',
        ],
        'is_active' => true,
    ]);

    $response = $this->get(route('facilities.show', $facility->slug));

    $response->assertSuccessful()
        ->assertSee('3 Photos Available', false)
        ->assertSee('aria-label="Zoom Science &amp; STEM Discovery Laboratory photo 1"', false)
        ->assertSee('aria-label="Zoom Science &amp; STEM Discovery Laboratory photo 2"', false)
        ->assertSee('aria-label="Zoom Science &amp; STEM Discovery Laboratory photo 3"', false)
        ->assertDontSee('Inside Science &amp; STEM Discovery Laboratory', false)
        ->assertDontSee('Open gallery photo', false)
        ->assertSee('nextImage()', false)
        ->assertSee('prevImage()', false);
});

test('inactive facility aborts 404 on show', function () {
    $facility = SchoolFacility::factory()->inactive()->create([
        'slug' => 'draft-facility',
    ]);

    $this->get(route('facilities.show', $facility->slug))
        ->assertNotFound();
});

test('legacy and alias routes redirect to /facilities', function () {
    $this->get('/school-facilities')->assertRedirect('/facilities');
    $this->get('/about/facilities')->assertRedirect('/facilities');
    $this->get('/about/school-facilities')->assertRedirect('/facilities');
});
