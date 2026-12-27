<?php

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('all admin panel navigation groups are collapsed by default', function () {
    $panel = Filament::getPanel('admin');
    $groups = $panel->getNavigationGroups();

    expect($groups)->not->toBeEmpty();

    foreach ($groups as $group) {
        expect($group)->toBeInstanceOf(NavigationGroup::class)
            ->and($group->isCollapsed())->toBeTrue();
    }
});

test('admin dashboard renders collapsed sidebar groups and accordion toggle script', function () {
    $this->actingAs($this->admin)
        ->get('/cms_admin_access')
        ->assertOk()
        ->assertSee('__mffAccordionBound', false)
        ->assertSee('toggleCollapsedGroup', false)
        ->assertSee('About Page')
        ->assertSee('Website Management');
});
