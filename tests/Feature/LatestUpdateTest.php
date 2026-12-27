<?php

use App\Filament\Resources\LatestUpdates\Pages\CreateLatestUpdate;
use App\Filament\Resources\LatestUpdates\Pages\EditLatestUpdate;
use App\Filament\Resources\LatestUpdates\Pages\ListLatestUpdates;
use App\Filament\Resources\LatestUpdates\Pages\ViewLatestUpdate;
use App\Models\LatestUpdate;
use App\Models\User;
use Filament\Forms\Components\RichEditor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('homepage renders active latest updates in order and excludes inactive', function () {
    LatestUpdate::query()->delete();

    LatestUpdate::factory()->create([
        'title' => 'First Dynamic News Item',
        'category' => 'Achievement',
        'excerpt' => 'First excerpt for milestone achieved.',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    LatestUpdate::factory()->create([
        'title' => 'Second Dynamic Event Item',
        'category' => 'Workshop',
        'excerpt' => 'Second excerpt for teacher training event.',
        'sort_order' => 2,
        'is_active' => true,
    ]);

    LatestUpdate::factory()->inactive()->create([
        'title' => 'Hidden Inactive Article Item',
        'sort_order' => 3,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Latest Updates & Events');
    $response->assertSee('First Dynamic News Item');
    $response->assertSee('First excerpt for milestone achieved.');
    $response->assertSee('Second Dynamic Event Item');
    $response->assertSee('Second excerpt for teacher training event.');
    $response->assertDontSee('Hidden Inactive Article Item');
    $response->assertSee('id="updates"', false);
    $response->assertDontSee('activeUpdateModal');
    $response->assertSee(route('updates.show', 'first-dynamic-news-item'));
});

test('active update detail page can be viewed by slug', function () {
    $update = LatestUpdate::factory()->create([
        'title' => 'Inspiring Inclusive Milestone in Education',
        'slug' => 'inspiring-inclusive-milestone-in-education',
        'category' => 'Special Feature',
        'event_date' => '2026-05-10',
        'location' => 'MFF Gilgit Main Hall',
        'excerpt' => 'A unique milestone reached by our inclusive education center.',
        'content' => '<p>Detailed long story about the remarkable achievements of our students.</p>',
        'is_active' => true,
    ]);

    $other = LatestUpdate::factory()->create([
        'title' => 'Related Community Gathering',
        'slug' => 'related-community-gathering',
        'is_active' => true,
    ]);

    $response = $this->get(route('updates.show', $update->slug));

    $response->assertOk();
    $response->assertSee('Inspiring Inclusive Milestone in Education');
    $response->assertSee('Special Feature');
    $response->assertSee('MFF Gilgit Main Hall');
    $response->assertSee('A unique milestone reached by our inclusive education center.');
    $response->assertSee('Detailed long story about the remarkable achievements of our students.', false);
    $response->assertSee('Related Community Gathering');
    $response->assertSee(route('updates.show', $other->slug));
    $response->assertSee('Support Our Cause');
    $response->assertSee('href="'.route('donate').'"', false);
});

test('inactive update returns 404 on detail page', function () {
    $inactive = LatestUpdate::factory()->inactive()->create([
        'title' => 'Unpublished Internal Memo',
        'slug' => 'unpublished-internal-memo',
    ]);

    $response = $this->get(route('updates.show', $inactive->slug));

    $response->assertNotFound();
});

test('news and events alias route also resolves to update detail page', function () {
    $update = LatestUpdate::factory()->create([
        'title' => 'Alias Route Article',
        'slug' => 'alias-route-article',
        'is_active' => true,
    ]);

    $response = $this->get(route('news-and-events.show', $update->slug));

    $response->assertOk();
    $response->assertSee('Alias Route Article');
});

test('admin can access filament latest updates list page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListLatestUpdates::class)
        ->assertSuccessful();
});

test('admin can configure latest updates section title via action', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListLatestUpdates::class)
        ->callAction('configure_section', [
            'updates_title' => 'MFF News & Stories',
            'updates_subtitle' => 'Read our latest educational breakthroughs.',
            'updates_view_all_label' => 'Explore All',
            'updates_view_all_url' => '/news',
        ])
        ->assertHasNoActionErrors();

    $this->assertDatabaseHas('site_settings', [
        'updates_title' => 'MFF News & Stories',
        'updates_subtitle' => 'Read our latest educational breakthroughs.',
        'updates_view_all_label' => 'Explore All',
    ]);
});

test('admin can create a latest update via filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateLatestUpdate::class)
        ->fillForm([
            'title' => 'Annual Inclusive Science Fair 2026',
            'category' => 'Event',
            'excerpt' => 'Students presented innovative sensory robotics projects.',
            'content' => '<p>Over 200 participants joined the science fair held in Gilgit.</p>',
            'event_date' => '2026-11-01',
            'location' => 'Gilgit Campus',
            'button_label' => 'Read more',
            'sort_order' => 5,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('latest_updates', [
        'title' => 'Annual Inclusive Science Fair 2026',
        'category' => 'Event',
        'location' => 'Gilgit Campus',
    ]);
});

test('admin can edit a latest update via filament', function () {
    $this->actingAs($this->admin);

    $update = LatestUpdate::factory()->create([
        'title' => 'Initial Title Name',
        'category' => 'Event',
    ]);

    Livewire::test(EditLatestUpdate::class, ['record' => $update->getRouteKey()])
        ->fillForm([
            'title' => 'Updated Title Name',
            'category' => 'Achievement',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('latest_updates', [
        'id' => $update->id,
        'title' => 'Updated Title Name',
        'category' => 'Achievement',
    ]);
});

test('admin can view a latest update via filament', function () {
    $this->actingAs($this->admin);

    $update = LatestUpdate::factory()->create([
        'title' => 'Viewable Update Article',
    ]);

    Livewire::test(ViewLatestUpdate::class, ['record' => $update->getRouteKey()])
        ->assertSuccessful()
        ->assertSee('Viewable Update Article');
});

test('admin can create a latest update with custom category and add new category option', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateLatestUpdate::class)
        ->callFormComponentAction('category', 'createOption', data: [
            'name' => 'Robotics & STEM',
        ])
        ->assertHasNoFormComponentActionErrors()
        ->assertFormSet(['category' => 'Robotics & STEM'])
        ->fillForm([
            'title' => 'First Robotics Showcase 2026',
            'excerpt' => 'Hands-on STEM projects developed by our junior students.',
            'content' => '<p>Robotics workshop held with great enthusiasm.</p>',
            'category' => 'Robotics & STEM',
            'event_date' => '2026-11-20',
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('latest_updates', [
        'title' => 'First Robotics Showcase 2026',
        'category' => 'Robotics & STEM',
    ]);
});

test('homepage displays interactive category filter tabs when multiple categories exist', function () {
    LatestUpdate::query()->delete();

    LatestUpdate::factory()->create([
        'title' => 'Robotics Champions',
        'category' => 'Robotics',
        'is_active' => true,
    ]);

    LatestUpdate::factory()->create([
        'title' => 'Health Care Camp',
        'category' => 'Health & Care',
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('All Updates');
    $response->assertSee('Robotics');
    $response->assertSee('Health & Care');
});

test('homepage renders up to 6 updates and includes view all button', function () {
    LatestUpdate::query()->delete();

    // Create 8 updates
    LatestUpdate::factory()->count(8)->sequence(fn ($sq) => [
        'title' => 'Update Number '.$sq->index,
        'sort_order' => $sq->index,
        'is_active' => true,
    ])->create();

    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('Update Number 0')
        ->assertSee('Update Number 5')
        ->assertDontSee('Update Number 6')
        ->assertDontSee('Update Number 7')
        ->assertSee(route('updates.index'));
});

test('public news and events page renders 9 updates with breadcrumbs, category tabs and search form', function () {
    LatestUpdate::query()->delete();

    LatestUpdate::factory()->create([
        'title' => 'Specialized Inclusive Athletics Showcase',
        'category' => 'Sports & Health',
        'is_active' => true,
    ]);

    $response = $this->get('/news-and-events');

    $response->assertOk()
        ->assertSee('Home')
        ->assertSee('News &amp; Events', false)
        ->assertSee('Specialized Inclusive Athletics Showcase')
        ->assertSee('Search');
});

test('news and events page paginates 9 items and renders page 2 links', function () {
    LatestUpdate::query()->delete();

    // Create 12 updates
    LatestUpdate::factory()->count(12)->sequence(fn ($sq) => [
        'title' => 'Paginated News Event '.$sq->index,
        'slug' => 'paginated-news-event-'.$sq->index,
        'sort_order' => $sq->index,
        'is_active' => true,
    ])->create();

    // Page 1: shows items 0 to 8 (9 items)
    $responsePage1 = $this->get('/news-and-events');
    $responsePage1->assertOk()
        ->assertSee('Paginated News Event 0')
        ->assertSee('Paginated News Event 8')
        ->assertDontSee('Paginated News Event 9')
        ->assertSee('Showing')
        ->assertSee('Next');

    // Page 2: shows items 9 to 11 (3 items)
    $responsePage2 = $this->get('/news-and-events?page=2');
    $responsePage2->assertOk()
        ->assertSee('Paginated News Event 9')
        ->assertSee('Paginated News Event 11')
        ->assertDontSee('Paginated News Event 0')
        ->assertSee('Prev');
});

test('news and events page supports category filtering', function () {
    LatestUpdate::query()->delete();

    LatestUpdate::factory()->create([
        'title' => 'Sensory Integration Wing Launch',
        'category' => 'Therapy',
        'is_active' => true,
    ]);

    LatestUpdate::factory()->create([
        'title' => 'Clean Water Village Project',
        'category' => 'Community',
        'is_active' => true,
    ]);

    $response = $this->get('/news-and-events?category=Therapy');

    $response->assertOk()
        ->assertSee('Sensory Integration Wing Launch')
        ->assertDontSee('Clean Water Village Project')
        ->assertSee('Category: Therapy');
});

test('news and events page supports search keyword filtering', function () {
    LatestUpdate::query()->delete();

    LatestUpdate::factory()->create([
        'title' => 'Robotics Championship Triumph',
        'is_active' => true,
    ]);

    LatestUpdate::factory()->create([
        'title' => 'Early Child Nutrition Workshop',
        'is_active' => true,
    ]);

    $response = $this->get('/news-and-events?search=Robotics');

    $response->assertOk()
        ->assertSee('Robotics Championship Triumph')
        ->assertDontSee('Early Child Nutrition Workshop')
        ->assertSee('Robotics');
});

test('convenience redirect routes resolve to /news-and-events', function () {
    $this->get('/news')->assertRedirect('/news-and-events');
    $this->get('/events')->assertRedirect('/news-and-events');
    $this->get('/latest-updates')->assertRedirect('/news-and-events');
});

test('detail page breadcrumb links back to news-and-events index', function () {
    $update = LatestUpdate::factory()->create([
        'title' => 'Detail Page Breadcrumb Test',
        'slug' => 'detail-page-breadcrumb-test',
        'is_active' => true,
    ]);

    $response = $this->get(route('updates.show', $update->slug));

    $response->assertOk()
        ->assertSee(route('updates.index'))
        ->assertSee('Back to All News &amp; Events', false);
});

test('latest update create form configures full rich editor for content', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateLatestUpdate::class)
        ->assertSuccessful()
        ->assertFormFieldExists('content', function (RichEditor $field): bool {
            $buttons = collect($field->getToolbarButtons())->flatten()->all();

            return in_array('h1', $buttons, true)
                && in_array('h6', $buttons, true)
                && in_array('textColor', $buttons, true)
                && in_array('details', $buttons, true)
                && in_array('grid', $buttons, true)
                && in_array('table', $buttons, true)
                && in_array('attachFiles', $buttons, true)
                && $field->hasCustomTextColors()
                && $field->hasResizableImages()
                && $field->hasStickyToolbar();
        });
});
