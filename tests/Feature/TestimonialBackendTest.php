<?php

use App\Filament\Resources\Testimonials\Pages\CreateTestimonial;
use App\Filament\Resources\Testimonials\Pages\EditTestimonial;
use App\Filament\Resources\Testimonials\Pages\ListTestimonials;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('admin can access testimonials list in filament', function () {
    $this->actingAs($this->admin);

    $testimonial = Testimonial::factory()->create([
        'name' => 'Mrs. Sara Khan',
        'role' => 'Parent of Grade 5 Student',
        'content' => 'Mehnaz Fatima School has transformed my child’s learning experience.',
    ]);

    Livewire::test(ListTestimonials::class)
        ->assertSuccessful()
        ->assertSee('Mrs. Sara Khan')
        ->assertSee('Parent of Grade 5 Student');
});

test('admin can create a testimonial in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateTestimonial::class)
        ->fillForm([
            'name' => 'Mrs. Sara Khan',
            'role' => 'Parent of Grade 5 Student',
            'content' => 'Mehnaz Fatima School has transformed my child’s learning experience. The teachers truly understand each student’s strengths.',
            'rating' => 5,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 1,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('testimonials', [
        'name' => 'Mrs. Sara Khan',
        'role' => 'Parent of Grade 5 Student',
        'rating' => 5,
        'is_featured' => true,
        'is_active' => true,
    ]);
});

test('admin can edit an existing testimonial in filament', function () {
    $this->actingAs($this->admin);

    $testimonial = Testimonial::factory()->create([
        'name' => 'Sara Khan',
        'role' => 'Parent',
        'rating' => 4,
    ]);

    Livewire::test(EditTestimonial::class, ['record' => $testimonial->getRouteKey()])
        ->assertSuccessful()
        ->fillForm([
            'name' => 'Mrs. Sara Khan',
            'role' => 'Parent of Grade 5 Student',
            'rating' => 5,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $testimonial->refresh();
    expect($testimonial->name)->toBe('Mrs. Sara Khan')
        ->and($testimonial->role)->toBe('Parent of Grade 5 Student')
        ->and($testimonial->rating)->toBe(5);
});

test('testimonial model scopes filter and sort correctly', function () {
    Testimonial::factory()->create(['sort_order' => 10, 'is_active' => true, 'is_featured' => false]);
    Testimonial::factory()->create(['sort_order' => 2, 'is_active' => true, 'is_featured' => true]);
    Testimonial::factory()->create(['sort_order' => 1, 'is_active' => false, 'is_featured' => true]);

    expect(Testimonial::active()->count())->toBe(2)
        ->and(Testimonial::featured()->count())->toBe(2)
        ->and(Testimonial::active()->featured()->count())->toBe(1)
        ->and(Testimonial::active()->ordered()->first()->sort_order)->toBe(2);
});

test('testimonial avatar url fallback resolves nicely when no avatar is set', function () {
    $testimonial = Testimonial::factory()->create([
        'name' => 'Mrs. Sara Khan',
        'avatar' => null,
    ]);

    expect($testimonial->avatar_url)->toContain('ui-avatars.com')
        ->and($testimonial->avatar_url)->toContain('Sara+Khan');
});

test('testimonial card component renders accurately', function () {
    $testimonial = Testimonial::factory()->create([
        'name' => 'Mrs. Sara Khan',
        'role' => 'Parent of Grade 5 Student',
        'content' => 'Mehnaz Fatima School has transformed my child’s learning experience.',
    ]);

    $view = $this->blade('<x-testimonial-card :testimonial="$testimonial" />', ['testimonial' => $testimonial]);

    $view->assertSee('Mrs. Sara Khan')
        ->assertSee('Parent of Grade 5 Student')
        ->assertSee('Mehnaz Fatima School has transformed my child’s learning experience.');
});
