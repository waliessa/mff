<?php

use App\Filament\Resources\MenuItems\Pages\CreateMenuItem;
use App\Filament\Resources\MenuItems\Pages\EditMenuItem;
use App\Filament\Resources\MenuItems\Pages\ListMenuItems;
use App\Filament\Resources\Menus\Pages\CreateMenu;
use App\Filament\Resources\Menus\Pages\EditMenu;
use App\Filament\Resources\Menus\Pages\ListMenus;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Program;
use App\Models\ProgramCategory;
use App\Models\User;
use Database\Seeders\NavigationSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->artisan('db:seed', ['--class' => NavigationSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('homepage renders dynamic topbar menu items and social icons in place of notice', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('topbar-social-link', false);
    $response->assertSee('mobile-drawer-social-link', false);
    $response->assertDontSee('topbar hidden sm:block', false);
    $response->assertDontSee('Admissions & ECD Enrollment Open');
    $response->assertSee('Alumni Registration');
    $response->assertSee('Our Team');
    $response->assertSee('Downloads');
    $response->assertDontSee('Bootstrap 5 Demo');
});

test('homepage renders dynamic main navigation root items and dropdown sub-items', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('About Us');
    $response->assertSee('Our Story & Mission');
    $response->assertDontSee('History and foundational values');
    $response->assertSee('Inclusive School Education');
    $response->assertDontSee('From early learning to secondary schooling');
    $response->assertSee('Impact');
    $response->assertSee('Get Involved');
    $response->assertSee('Sponsor a Child');
    $response->assertSee('Resources');
    $response->assertSee('Forms & Prospectus');
    $response->assertSee('Donate Now');
    $response->assertSee('nav-dropdown-icon', false);
});

test('navigation header applies correct brand colors, hover states, no underline, and small logo subtitle', function () {
    $response = $this->get('/');

    $response->assertOk();
    // Topbar styling: #212529, bold, hover MFF-Green (#2AAC59), no underline
    $response->assertSee('text-[#212529]', false);
    $response->assertSee('hover:text-[#2AAC59]', false);
    $response->assertSee('hover:no-underline', false);

    // Menubar & Submenu styling: hover MFF-Orange (#EF7F2E)
    $response->assertSee('hover:text-[#EF7F2E]', false);

    // Logo subtitle: small font size
    $response->assertSee('text-[9.5px]', false);
});

test('homepage renders dynamic footer menus for programs, about mff, and legal with mff theme', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Inclusive Schooling');
    $response->assertSee('Special Needs Therapy');
    $response->assertSee('Our History');
    $response->assertSee('Leadership & Board');
    $response->assertSee('Privacy Policy');
    $response->assertSee('Terms of Governance');
    $response->assertDontSee('Bootstrap 5 Demo');

    // Theme branding in footer (Deep Slate with MFF Orange & MFF Green accents)
    $response->assertSee('bg-[#0F172A]', false);
    $response->assertSee('#2AAC59', false);
    $response->assertSee('#EF7F2E', false);
    $response->assertDontSee('PCP Certified Non-Profit');
    $response->assertDontSee('Tax ID: 82-4910294');
    $response->assertDontSee('Audited 2025/2026');
    $response->assertDontSee('Donate & Support A Child');

    // Footer nav links use refined slate-300 on deep slate, hovering to MFF Orange (#EF7F2E)
    $response->assertSee('footer-nav-link text-slate-300 font-medium hover:text-[#EF7F2E]', false);
});

test('inactive footer programs menu is hidden from frontend display', function () {
    $footerPrograms = Menu::where('location', 'footer_programs')->first();
    $footerPrograms->update(['is_active' => false]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertDontSee('Inclusive Schooling');
    $response->assertDontSee('Special Needs Therapy');
});

test('footer programs falls back to active programs when footer programs menu has no items', function () {
    $footerPrograms = Menu::where('location', 'footer_programs')->first();
    $footerPrograms->items()->delete();

    $category = ProgramCategory::factory()->create(['is_active' => true]);
    $program = Program::factory()->create([
        'program_category_id' => $category->id,
        'title' => 'Therapy Unit',
        'slug' => 'therapy-unit',
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Therapy Unit');
    $response->assertSee(route('programs.show', $program->slug), false);
});

test('inactive menu items are hidden from frontend display', function () {
    $item = MenuItem::where('title', 'Alumni Registration')->first();
    $item->update(['is_active' => false]);

    $response = $this->get('/');
    $response->assertOk();
    $response->assertDontSee('Alumni Registration');
});

test('inactive menus are hidden from frontend display', function () {
    $topbar = Menu::where('location', 'topbar')->first();
    $topbar->update(['is_active' => false]);

    $response = $this->get('/');
    $response->assertOk();
    $response->assertDontSee('topbar-social-link');
    $response->assertDontSee('Alumni Registration');
});

test('admin can access filament menus list page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListMenus::class)
        ->assertSuccessful()
        ->assertSee('Main Navigation')
        ->assertSee('Top Utility Bar');
});

test('admin can access filament menu create page and create a new menu', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateMenu::class)
        ->fillForm([
            'name' => 'Custom Sidebar Menu',
            'location' => 'custom_sidebar',
            'description' => 'A custom auxiliary menu',
            'is_active' => true,
            'sort_order' => 20,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('menus', [
        'name' => 'Custom Sidebar Menu',
        'location' => 'custom_sidebar',
    ]);
});

test('admin can access filament menu edit page', function () {
    $this->actingAs($this->admin);

    $menu = Menu::where('location', 'main')->first();

    Livewire::test(EditMenu::class, ['record' => $menu->id])
        ->assertSuccessful()
        ->assertFormSet([
            'name' => 'Main Navigation',
        ]);
});

test('admin can access filament menu items list and create pages', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListMenuItems::class)
        ->assertSuccessful()
        ->assertSee('Our Story & Mission');

    $mainMenu = Menu::where('location', 'main')->first();

    Livewire::test(CreateMenuItem::class)
        ->assertFormFieldDoesNotExist('description')
        ->fillForm([
            'menu_id' => $mainMenu->id,
            'title' => 'Special Summer Camp',
            'url' => '#summer-camp',
            'target' => '_self',
            'is_button' => false,
            'is_active' => true,
            'sort_order' => 15,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('menu_items', [
        'title' => 'Special Summer Camp',
        'url' => '#summer-camp',
    ]);
});

test('admin can edit menu item in filament', function () {
    $this->actingAs($this->admin);

    $item = MenuItem::where('title', 'Impact')->first();

    Livewire::test(EditMenuItem::class, ['record' => $item->id])
        ->assertSuccessful()
        ->assertFormSet([
            'title' => 'Impact',
        ]);
});

test('navigation marks home as active when visiting homepage', function () {
    $mainMenu = Menu::where('location', 'main')->first();
    MenuItem::create([
        'menu_id' => $mainMenu->id,
        'title' => 'Home',
        'url' => '/',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $content = $response->getContent();

    // Home item has active class
    expect($content)->toMatch('/<a[^>]*class="[^"]*active[^"]*"[^>]*>\s*Home\s*<\/a>/i');
});

test('navigation marks bootstrap demo as active when visiting bootstrap demo route', function () {
    $response = $this->get('/bootstrap-demo');

    $response->assertOk();
    $content = $response->getContent();

    expect($content)->toMatch('/<a[^>]*class="[^"]*active[^"]*"[^>]*href="[^"]*bootstrap-demo[^"]*"[^>]*>\s*Bootstrap 5 Demo\s*<\/a>/i');
});

test('navigation marks programs menu and matching submenu item as active on program detail page', function () {
    $category = ProgramCategory::factory()->create(['name' => 'Early Childhood Development']);
    $program = Program::factory()->create([
        'program_category_id' => $category->id,
        'title' => 'Montessori & Early Childhood Education',
        'slug' => 'montessori-early-childhood',
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.show', $program->slug));

    $response->assertOk();
    $content = $response->getContent();

    // Programs parent dropdown button has active class and aria-current="page"
    expect($content)->toMatch('/<button[^>]*class="[^"]*active[^"]*"[^>]*aria-current="page"[^>]*>[\s\S]*?Programs[\s\S]*?<\/button>/i');

    // Matching child submenu (Early Childhood Development) has active class and aria-current="page"
    expect($content)->toMatch('/<a[^>]*class="[^"]*active[^"]*"[^>]*aria-current="page"[^>]*>[\s\S]*?Early Childhood Development[\s\S]*?<\/a>/i');
});
