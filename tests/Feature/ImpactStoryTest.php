<?php

use App\Filament\Resources\ImpactStories\Pages\CreateImpactStory;
use App\Filament\Resources\ImpactStories\Pages\EditImpactStory;
use App\Filament\Resources\ImpactStories\Pages\ListImpactStories;
use App\Filament\Resources\ImpactStories\Pages\ViewImpactStory;
use App\Models\ImpactStory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('homepage renders active impact stories with white small paragraph', function () {
    ImpactStory::query()->delete();

    ImpactStory::factory()->create([
        'title' => 'Transforming Lives Through Inclusive Classrooms',
        'quote' => 'My child received incredible care and guidance.',
        'author_name' => 'Amina Fatima',
        'author_role' => 'Parent, Gilgit',
        'stats' => [
            ['value' => '100%', 'label' => 'Attendance Rate', 'color' => 'green'],
            ['value' => '85%', 'label' => 'Skill improvement', 'color' => 'teal'],
        ],
        'sort_order' => 1,
        'is_active' => true,
    ]);

    ImpactStory::factory()->inactive()->create([
        'title' => 'Hidden Inactive Story Headline',
        'sort_order' => 2,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Stories of Impact');
    $response->assertSee('Transforming Lives Through Inclusive Classrooms');
    $response->assertSee('My child received incredible care and guidance.');
    $response->assertSee('Amina Fatima');
    $response->assertSee('Parent, Gilgit');
    $response->assertSee('100%');
    $response->assertSee('Attendance Rate');
    $response->assertSee('85%');
    $response->assertSee('Skill improvement');
    $response->assertDontSee('Hidden Inactive Story Headline');

    // Asserts white text on title and small paragraph
    $response->assertSee('text-white font-medium leading-relaxed', false);
    $response->assertDontSee('Read full story');
});

test('homepage renders read full story modal trigger for long impact story quotes', function () {
    ImpactStory::query()->delete();

    $longQuote = 'Mehnaz Fatima School stands as a benchmark for quality education in Gilgit-Baltistan. Having pioneered Early Childhood Education in the region for twenty years, the institution now provides a cohesive, structured learning journey from the foundational ECD Section through Primary, Middle, and Secondary levels with inclusive excellence.';

    ImpactStory::factory()->create([
        'title' => 'What Our Parents Say',
        'quote' => $longQuote,
        'author_name' => 'Amina Fatima',
        'author_role' => 'Parent, Gilgit',
        'stats' => [
            ['value' => '85%', 'label' => 'Parent Satisfaction', 'color' => 'green'],
            ['value' => '90%', 'label' => 'Skill improvement', 'color' => 'orange'],
        ],
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('What Our Parents Say')
        ->assertSee('Read full story')
        ->assertSee('aria-label="Full Story of Impact"', false)
        ->assertSee($longQuote);
});

test('homepage renders rich editor html formatting in impact stories', function () {
    ImpactStory::query()->delete();

    ImpactStory::factory()->create([
        'title' => 'What Our Parents Say',
        'quote' => '<p><strong>Mehnaz Fatima School</strong> stands as a benchmark for quality education.</p><ul><li>Inclusive classrooms</li></ul>',
        'author_name' => 'Amina Fatima',
        'author_role' => 'Parent, Gilgit',
        'stats' => [
            ['value' => '85%', 'label' => 'Parent Satisfaction', 'color' => 'green'],
        ],
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('page-rich-content', false)
        ->assertSee('<strong>Mehnaz Fatima School</strong>', false)
        ->assertSee('<li>Inclusive classrooms</li>', false)
        ->assertSee('Read full story');
});

test('admin can access filament impact stories list page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListImpactStories::class)
        ->assertSuccessful();
});

test('admin can configure stories section title and small paragraph via list action', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListImpactStories::class)
        ->callAction('configure_section', [
            'stories_title' => 'Voices from Our Community',
            'stories_subtitle' => 'Inspiring accounts of change and hope across Gilgit-Baltistan.',
        ])
        ->assertHasNoActionErrors();

    $this->assertDatabaseHas('site_settings', [
        'stories_title' => 'Voices from Our Community',
        'stories_subtitle' => 'Inspiring accounts of change and hope across Gilgit-Baltistan.',
    ]);
});

test('admin can create an impact story via filament create page', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateImpactStory::class)
        ->fillForm([
            'title' => 'From Solitude to Social Joy',
            'quote' => 'Our daughter found compassionate speech therapy that changed her daily life completely.',
            'author_name' => 'Khadija Bibi',
            'author_role' => 'Mother, Hunza',
            'stats' => [
                ['value' => '95%', 'label' => 'Confidence Boost', 'color' => 'green'],
                ['value' => '100%', 'label' => 'Session Attendance', 'color' => 'teal'],
            ],
            'sort_order' => 4,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('impact_stories', [
        'title' => 'From Solitude to Social Joy',
        'author_name' => 'Khadija Bibi',
        'author_role' => 'Mother, Hunza',
        'sort_order' => 4,
        'is_active' => true,
    ]);
});

test('admin can edit and view impact story via filament', function () {
    $this->actingAs($this->admin);

    $story = ImpactStory::factory()->create([
        'title' => 'Original Story Headline',
    ]);

    Livewire::test(EditImpactStory::class, ['record' => $story->id])
        ->assertSuccessful()
        ->assertFormSet([
            'title' => 'Original Story Headline',
        ]);

    Livewire::test(ViewImpactStory::class, ['record' => $story->id])
        ->assertSuccessful();
});
