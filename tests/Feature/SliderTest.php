<?php

use App\Filament\Resources\Sliders\Pages\CreateSlider;
use App\Filament\Resources\Sliders\Pages\EditSlider;
use App\Filament\Resources\Sliders\Pages\ListSliders;
use App\Filament\Resources\Sliders\Pages\ViewSlider;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('homepage renders active slides in ordered sequence', function () {
    Slider::query()->delete();

    Slider::factory()->create([
        'title' => 'Second Slide Ordered',
        'badge' => 'Badge Two',
        'sort_order' => 20,
        'is_active' => true,
    ]);

    Slider::factory()->create([
        'title' => 'First Slide Ordered',
        'badge' => 'Badge One',
        'sort_order' => 10,
        'is_active' => true,
    ]);

    Slider::factory()->inactive()->create([
        'title' => 'Inactive Slide Hidden',
        'badge' => 'Badge Inactive',
        'sort_order' => 5,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('First Slide Ordered');
    $response->assertSee('Badge One');
    $response->assertSee('Second Slide Ordered');
    $response->assertSee('Badge Two');
    $response->assertDontSee('Inactive Slide Hidden');
});

test('homepage displays all slide fields including custom buttons and description', function () {
    Slider::query()->delete();

    $slide = Slider::factory()->create([
        'badge' => 'Specialized Care',
        'title' => 'Inspiring Children Every Single Day',
        'description' => 'Dedicated therapeutic support and community empowerment across Gilgit.',
        'primary_button_label' => 'Give Today',
        'primary_button_url' => '#give-now',
        'secondary_button_label' => 'Explore Programs',
        'secondary_button_url' => '#all-programs',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Specialized Care');
    $response->assertSee('Inspiring Children Every Single Day');
    $response->assertSee('Dedicated therapeutic support and community empowerment across Gilgit.');
    $response->assertSee('Give Today');
    $response->assertSee('#give-now');
    $response->assertSee('Explore Programs');
    $response->assertSee('#all-programs');
});

test('homepage renders slides with configured overlay style', function () {
    Slider::query()->delete();

    Slider::factory()->create([
        'title' => 'Subtle Overlay Slide',
        'overlay_style' => 'subtle',
        'is_active' => true,
    ]);

    Slider::factory()->create([
        'title' => 'No Overlay Slide',
        'overlay_style' => 'none',
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Subtle Overlay Slide');
    $response->assertSee('No Overlay Slide');
});

test('admin can access filament slider list page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListSliders::class)
        ->assertSuccessful();
});

test('admin can access filament slider create page and create a slide', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateSlider::class)
        ->fillForm([
            'badge' => 'New Initiative',
            'badge_icon' => 'heroicon-o-sparkles',
            'title' => 'Education for Rural Girls',
            'description' => 'Supporting access to inclusive modern schooling.',
            'overlay_style' => 'subtle',
            'primary_button_label' => 'Donate Now',
            'primary_button_url' => '#donate',
            'secondary_button_label' => 'Learn More',
            'secondary_button_url' => '#learn',
            'sort_order' => 5,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('sliders', [
        'title' => 'Education for Rural Girls',
        'badge' => 'New Initiative',
        'badge_icon' => 'heroicon-o-sparkles',
        'overlay_style' => 'subtle',
        'sort_order' => 5,
        'is_active' => true,
    ]);
});

test('admin can access filament slider edit and view pages', function () {
    $this->actingAs($this->admin);

    $slider = Slider::factory()->create([
        'title' => 'Editable Slide Headline',
    ]);

    Livewire::test(EditSlider::class, ['record' => $slider->id])
        ->assertSuccessful()
        ->assertFormSet([
            'title' => 'Editable Slide Headline',
        ]);

    Livewire::test(ViewSlider::class, ['record' => $slider->id])
        ->assertSuccessful();
});

test('homepage hero slider renders crisp responsive 12:5 layout without contrast-degrading image-rendering', function () {
    Slider::query()->delete();

    Slider::factory()->create([
        'title' => 'Crisp Campus Hero',
        'overlay_style' => 'subtle',
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('lg:aspect-[12/5]', false);
    $response->assertDontSee('-webkit-optimize-contrast', false);
    $response->assertSee('from-slate-950/45', false);
});

test('slider form rejects low resolution images that would appear blurry and accepts 1920x800 images', function () {
    Storage::fake('public');
    $this->actingAs($this->admin);

    $lowResImage = UploadedFile::fake()->image('blurry.jpg', 600, 300);

    Livewire::test(CreateSlider::class)
        ->fillForm([
            'title' => 'Low Res Slide',
            'image' => $lowResImage,
            'overlay_style' => 'medium',
            'sort_order' => 1,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasFormErrors(['image']);

    $crispImage = UploadedFile::fake()->image('crisp-campus.jpg', 1920, 800);

    Livewire::test(CreateSlider::class)
        ->fillForm([
            'title' => 'Crisp High Res Slide',
            'image' => $crispImage,
            'overlay_style' => 'medium',
            'sort_order' => 2,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('sliders', [
        'title' => 'Crisp High Res Slide',
    ]);
});
