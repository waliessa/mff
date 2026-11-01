<?php

use App\Filament\Resources\Partners\Pages\CreatePartner;
use App\Filament\Resources\Partners\Pages\EditPartner;
use App\Filament\Resources\Partners\Pages\ListPartners;
use App\Filament\Resources\Partners\Pages\ViewPartner;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('homepage renders active partners in slider and excludes inactive', function () {
    Partner::query()->delete();

    Partner::factory()->create([
        'name' => 'Active Corporate Sponsor',
        'website_url' => 'https://sponsor.org',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    Partner::factory()->inactive()->create([
        'name' => 'Hidden Inactive Foundation',
        'sort_order' => 2,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('id="partners"', false);
    $response->assertSee('Partners & Supporters');
    $response->assertSee('Active Corporate Sponsor');
    $response->assertDontSee('Hidden Inactive Foundation');
    $response->assertSee('bg-slate-50 dark:bg-slate-900', false);
});

test('admin can access filament partners list page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListPartners::class)
        ->assertSuccessful();
});

test('admin can configure partners section title and subtitle via action', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListPartners::class)
        ->callAction('configure_section', [
            'partners_title' => 'Our Esteemed Partners',
            'partners_subtitle' => 'Collaborating with global institutions to build inclusive futures.',
            'partners_is_active' => true,
        ])
        ->assertHasNoActionErrors();

    $this->assertDatabaseHas('site_settings', [
        'partners_title' => 'Our Esteemed Partners',
        'partners_subtitle' => 'Collaborating with global institutions to build inclusive futures.',
    ]);
});

test('admin can create a partner via filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreatePartner::class)
        ->fillForm([
            'name' => 'UNICEF Global Education',
            'website_url' => 'https://www.unicef.org',
            'description' => 'Supporting inclusive childhood rehabilitation.',
            'sort_order' => 10,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('partners', [
        'name' => 'UNICEF Global Education',
        'website_url' => 'https://www.unicef.org',
    ]);
});

test('admin can edit a partner via filament', function () {
    $this->actingAs($this->admin);

    $partner = Partner::factory()->create([
        'name' => 'Original Partner Name',
        'website_url' => 'https://original.com',
    ]);

    Livewire::test(EditPartner::class, ['record' => $partner->getRouteKey()])
        ->fillForm([
            'name' => 'Updated Global Ally',
            'website_url' => 'https://updated.com',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('partners', [
        'id' => $partner->id,
        'name' => 'Updated Global Ally',
        'website_url' => 'https://updated.com',
    ]);
});

test('admin can view a partner in filament infolist', function () {
    $this->actingAs($this->admin);

    $partner = Partner::factory()->create([
        'name' => 'Viewable Partner Institution',
    ]);

    Livewire::test(ViewPartner::class, ['record' => $partner->getRouteKey()])
        ->assertSuccessful()
        ->assertSee('Viewable Partner Institution');
});
