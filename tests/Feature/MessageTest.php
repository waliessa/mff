<?php

use App\Filament\Resources\Messages\Pages\CreateMessage;
use App\Filament\Resources\Messages\Pages\EditMessage;
use App\Filament\Resources\Messages\Pages\ListMessages;
use App\Models\Message;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('public messages page renders active messages with title, head name, designation at end, image, and rich HTML content', function () {
    $activeMessage = Message::factory()->featured()->create([
        'title' => 'Message from the Patron',
        'slug' => 'message-from-the-patron',
        'head_name' => 'Dr. Zeba Asisali Rasmussen',
        'designation' => 'Patron & Chairperson',
        'image' => 'images/default-image.jpg',
        'message' => '<h2>Our Vision</h2><p>Empowering every child with <strong>inclusive learning</strong>.</p>',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    Message::factory()->inactive()->create([
        'title' => 'Draft Leadership Note',
        'designation' => 'Draft Officer',
    ]);

    $this->get(route('messages.index'))
        ->assertOk()
        ->assertSee('Home')
        ->assertSee('Messages')
        ->assertSee('images/messages/message-breadcrumb.jpg', false)
        ->assertSeeInOrder([
            $activeMessage->title,
            'Empowering every child with',
            'Dr. Zeba Asisali Rasmussen',
            'Patron &amp; Chairperson',
        ], false)
        ->assertSee('images/default-image.jpg', false)
        ->assertSee('<h2>Our Vision</h2><p>Empowering every child with <strong>inclusive learning</strong>.</p>', false)
        ->assertSee('page-rich-content')
        ->assertDontSee('Draft Leadership Note');
});

test('public messages page displays empty state when no active messages exist', function () {
    $this->get(route('messages.index'))
        ->assertOk()
        ->assertSee('Messages Coming Soon');
});

test('public message show page displays standalone message and other messages', function () {
    $primary = Message::factory()->create([
        'title' => 'Principal Message',
        'slug' => 'principal-message',
        'head_name' => 'Ms. Ayesha Khan',
        'designation' => 'School Principal',
        'message' => '<p>Welcome to a new academic year of <em>compassionate excellence</em>.</p>',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $other = Message::factory()->create([
        'title' => 'Executive Director Message',
        'slug' => 'executive-director-message',
        'head_name' => 'Mr. Salman Karim',
        'designation' => 'Executive Director',
        'sort_order' => 2,
        'is_active' => true,
    ]);

    $this->get(route('messages.show', $primary->slug))
        ->assertOk()
        ->assertSee('Home')
        ->assertSee('Messages')
        ->assertSee('images/messages/message-breadcrumb.jpg', false)
        ->assertSeeInOrder([
            'Principal Message',
            'compassionate excellence',
            'Ms. Ayesha Khan',
            'School Principal',
        ], false)
        ->assertSee('Back to All Messages')
        ->assertSee('Other Leadership Messages')
        ->assertSee($other->title);
});

test('inactive message returns 404 on show page', function () {
    $message = Message::factory()->inactive()->create([
        'slug' => 'hidden-message',
    ]);

    $this->get(route('messages.show', $message->slug))
        ->assertNotFound();
});

test('message alias routes redirect to /messages', function () {
    $this->get('/about/messages')->assertRedirect('/messages');
    $this->get('/leadership-messages')->assertRedirect('/messages');
});

test('admin can list, create, edit, and delete messages via filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListMessages::class)
        ->assertSuccessful();

    Livewire::test(CreateMessage::class)
        ->fillForm([
            'title' => 'Message from the Chairperson',
            'slug' => 'message-from-the-chairperson',
            'head_name' => 'Dr. Zeba Asisali Rasmussen',
            'designation' => 'Chairperson, Board of Directors',
            'message' => '<h2>Building Inclusion</h2><p>Together we build <strong>barrier-free schools</strong>.</p>',
            'sort_order' => 1,
            'is_featured' => true,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $message = Message::where('slug', 'message-from-the-chairperson')->firstOrFail();

    expect($message->title)->toBe('Message from the Chairperson')
        ->and($message->head_name)->toBe('Dr. Zeba Asisali Rasmussen')
        ->and($message->designation)->toBe('Chairperson, Board of Directors')
        ->and($message->is_featured)->toBeTrue();

    Livewire::test(EditMessage::class, ['record' => $message->getRouteKey()])
        ->fillForm([
            'title' => 'Updated Chairperson Message',
            'head_name' => 'Dr. Zeba Rasmussen',
            'designation' => 'Founder & Chairperson',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($message->refresh()->title)->toBe('Updated Chairperson Message')
        ->and($message->head_name)->toBe('Dr. Zeba Rasmussen')
        ->and($message->designation)->toBe('Founder & Chairperson');

    Livewire::test(EditMessage::class, ['record' => $message->getRouteKey()])
        ->callAction('delete');

    $this->assertModelMissing($message);
});

test('message create page exposes full rich editor toolbar tools and breadcrumb image upload', function () {
    $response = $this->actingAs($this->admin)->get('/cms_admin_access/messages/create');

    $response->assertOk()
        ->assertSee('Full Message Section')
        ->assertSee('Breadcrumb Banner Image')
        ->assertSee('h1')
        ->assertSee('h2')
        ->assertSee('table')
        ->assertSee('grid')
        ->assertSee('details');
});

test('backend page-level and per-message breadcrumb images override the default banner', function () {
    $message = Message::factory()->create([
        'slug' => 'custom-banner-message',
        'is_active' => true,
    ]);

    SiteSetting::current()->update([
        'messages_hero_bg_image' => 'images/hero-community.jpg',
    ]);

    $this->get(route('messages.index'))
        ->assertOk()
        ->assertSee('images/hero-community.jpg', false);

    $this->get(route('messages.show', $message->slug))
        ->assertOk()
        ->assertSee('images/hero-community.jpg', false);

    $message->update([
        'breadcrumb_image' => 'images/bredcrum.jpg',
    ]);

    $this->get(route('messages.show', $message->slug))
        ->assertOk()
        ->assertSee('images/bredcrum.jpg', false);

    $this->actingAs($this->admin);

    Livewire::test(ListMessages::class)
        ->assertActionExists('breadcrumb_settings');
});
