<?php

use App\Filament\Resources\ProgramDetails\Pages\EditProgramDetail;
use App\Filament\Resources\Programs\Pages\EditProgram;
use App\Filament\Resources\Programs\ProgramResource;
use App\Filament\Resources\Programs\RelationManagers\DetailsRelationManager;
use App\Models\Program;
use App\Models\ProgramCategory;
use App\Models\ProgramDetail;
use App\Models\User;
use Filament\Forms\Components\Repeater;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('homepage displays active educational categories in cards with icon', function () {
    $category = ProgramCategory::factory()->create([
        'name' => 'General Education',
        'slug' => 'general-education',
        'icon' => 'education',
        'is_active' => true,
    ]);
    $program = Program::factory()->create([
        'program_category_id' => $category->id,
        'title' => 'Health & Physical Education',
        'slug' => 'health-physical-education',
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('General Education');
    $response->assertSee(route('programs.category', 'general-education'));
});

test('program details page displays title, modules, badges, and offset image styling', function () {
    $category = ProgramCategory::factory()->create(['name' => 'Early Childhood Development']);
    $program = Program::factory()->create([
        'program_category_id' => $category->id,
        'title' => 'Montessori & Early Childhood Education',
        'slug' => 'montessori-early-childhood',
        'summary' => 'Building strong foundations through the Montessori Method.',
        'is_active' => true,
    ]);

    $detail = ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'What is early childhood education',
        'content' => 'Early Childhood Education (ECE) focuses on the development of children.',
        'layout_style' => 'image_right',
        'image' => '/images/cause-education.jpg',
        'badges' => [
            ['label' => 'Cognitive', 'icon' => 'brain', 'color' => '#5F7425'],
            ['label' => 'Emotional', 'icon' => 'smile', 'color' => '#CB76ED'],
            ['label' => 'Social', 'icon' => 'users', 'color' => '#DC5454'],
            ['label' => 'Motor', 'icon' => 'runner', 'color' => '#0B858B'],
        ],
        'display_order' => 1,
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.show', $program->slug));

    $response->assertOk();
    $response->assertSee('Montessori &amp; Early Childhood Education', false);
    $response->assertSee('What is early childhood education');
    $response->assertSee('Cognitive');
    $response->assertSee('Emotional');
    $response->assertSee('Social');
    $response->assertSee('Motor');
    $response->assertSee('bg-[#FFB82E]', false); // The distinctive yellow/gold offset backdrop card!
});

test('multiple program details alternate section backgrounds', function () {
    $category = ProgramCategory::factory()->create();
    $program = Program::factory()->create([
        'program_category_id' => $category->id,
        'title' => 'Multi-Detail Educational Program',
        'slug' => 'multi-detail-program',
        'is_active' => true,
    ]);

    ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'First Detail Block',
        'content' => 'First curriculum content.',
        'display_order' => 1,
        'is_active' => true,
    ]);

    ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'Second Detail Block',
        'content' => 'Second curriculum content.',
        'display_order' => 2,
        'is_active' => true,
    ]);

    ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'Third Detail Block',
        'content' => 'Third curriculum content.',
        'display_order' => 3,
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.show', $program->slug));

    $response->assertOk();
    $response->assertSee('bg-white dark:bg-slate-950', false);
    $response->assertSee('bg-[#F8F5F1] dark:bg-slate-900/60', false);
});

test('inactive program returns 404', function () {
    Program::factory()->create([
        'title' => 'Archived Program',
        'slug' => 'archived-program',
        'is_active' => false,
    ]);

    $response = $this->get('/programs/archived-program');

    $response->assertNotFound();
});

test('program model relationships function correctly', function () {
    $category = ProgramCategory::factory()->create();
    $program = Program::factory()->create(['program_category_id' => $category->id]);

    ProgramDetail::factory()->create(['program_id' => $program->id]);

    $program->refresh();

    expect($program->category->id)->toBe($category->id)
        ->and($program->details)->toHaveCount(1);
});

test('authorized admin can access program categories management in filament', function () {
    $response = $this->actingAs($this->admin)->get('/cms_admin_access/program-categories');

    $response->assertOk();
});

test('authorized admin can access programs management in filament', function () {
    $response = $this->actingAs($this->admin)->get('/cms_admin_access/programs');

    $response->assertOk();
});

test('authorized admin can access program details management in filament', function () {
    $response = $this->actingAs($this->admin)->get('/cms_admin_access/program-details');

    $response->assertOk();
});

test('authorized admin can access program details create page with program dropdown and rich editor', function () {
    $response = $this->actingAs($this->admin)->get('/cms_admin_access/program-details/create');

    $response->assertOk();
    $response->assertSee('Select Program');
    $response->assertSee('Image Presentation Style');
    $response->assertSee('Detailed Content');
    $response->assertSee('Badges List');
});

test('program details form rich editor exposes all features and tools', function () {
    $response = $this->actingAs($this->admin)->get('/cms_admin_access/program-details/create');

    $response->assertOk();
    $response->assertSee('Detailed Content');
    // Verify rich editor toolbar configuration attributes/tools rendered in HTML/JS
    $response->assertSee('h1');
    $response->assertSee('h2');
    $response->assertSee('table');
    $response->assertSee('grid');
    $response->assertSee('details');
});

test('program edit page does not include program modules and details relation manager', function () {
    $category = ProgramCategory::factory()->create();
    $program = Program::factory()->create(['program_category_id' => $category->id]);

    expect(ProgramResource::getRelations())->not->toContain(DetailsRelationManager::class);

    $response = $this->actingAs($this->admin)->get(route('filament.admin.resources.programs.edit', $program));

    $response->assertOk();
    $response->assertDontSee('Program Modules & Details');
});

test('program detail form and frontend support left multi image grid layout', function () {
    $createResponse = $this->actingAs($this->admin)->get('/cms_admin_access/program-details/create');

    $createResponse->assertOk();
    $createResponse->assertSee('2x2 Multi-Image Grid Left');

    $program = Program::factory()->create([
        'title' => 'Multi Image Left Program',
        'slug' => 'multi-image-left-program',
        'is_active' => true,
    ]);

    $detail = ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'Left Gallery Section',
        'content' => '<p>Right column content.</p>',
        'layout_style' => 'multi_image_grid_left',
        'images' => [
            '/images/hero-1.jpg',
            '/images/hero-2.jpg',
        ],
        'badges' => [
            ['label' => 'Gallery Badge', 'icon' => 'sparkles', 'color' => '#EF7F2E'],
        ],
        'description_items' => [
            ['title' => 'Gallery Tab', 'content' => '<p>Tab inside right column.</p>'],
        ],
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.show', $program->slug));

    $response->assertOk();
    $response->assertSee('Left Gallery Section');
    $response->assertSee('Right column content.');
    $response->assertSee('Left Gallery Section photo 1');
    $response->assertSee('Left Gallery Section photo 2');
    $response->assertSee('Gallery Badge');
    $response->assertSee('Gallery Tab');
    $response->assertSee("id=\"program-detail-{$detail->id}-tab-trigger-0\"", false);
    $response->assertSee('order-2 lg:order-1', false);
    $response->assertSee('order-1 lg:order-2', false);
});

test('program details page enables click to zoom lightbox for images', function () {
    $program = Program::factory()->create([
        'title' => 'Zoomable Images Program',
        'slug' => 'zoomable-images-program',
        'is_active' => true,
    ]);

    ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'Zoom Showcase',
        'content' => '<p>Click image to inspect.</p>',
        'layout_style' => 'multi_image_grid',
        'images' => [
            '/images/hero-1.jpg',
            '/images/hero-2.jpg',
        ],
        'display_order' => 1,
        'is_active' => true,
    ]);

    ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'Right Single Zoom',
        'content' => '<p>Single right image.</p>',
        'layout_style' => 'image_right',
        'image' => '/images/cause-education.jpg',
        'display_order' => 2,
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.show', $program->slug));

    $response->assertOk();
    $response->assertSee('aria-label="Zoom Zoom Showcase photo 1"', false);
    $response->assertSee('aria-label="Zoom Zoom Showcase photo 2"', false);
    $response->assertSee('aria-label="Zoom Right Single Zoom"', false);
    $response->assertSee('aria-label="Image Zoom Preview"', false);
    $response->assertSee('cursor-zoom-in', false);
    $response->assertSee('zoomIn()', false);
    $response->assertSee('zoomOut()', false);
    $response->assertSee('toggleZoom()', false);
    $response->assertSee('closeLightbox()', false);
});

test('program details page renders rich content with lists and bold formatting', function () {
    $category = ProgramCategory::factory()->create();
    $program = Program::factory()->create([
        'program_category_id' => $category->id,
        'title' => 'Physical & Sports Education',
        'slug' => 'sports-rich-test',
        'is_active' => true,
    ]);

    ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'Curriculum Modules',
        'content' => '<p>Leading curriculum:</p><ul><li><strong>Athletic Conditioning</strong> and training</li><li><strong>Teamwork</strong> sessions</li></ul>',
        'layout_style' => 'multi_image_grid',
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.show', $program->slug));
    $response->assertOk();
    $response->assertSee('Leading curriculum:');
    $response->assertSee('<strong>Athletic Conditioning</strong>', false);
    $response->assertSee('program-rich-content', false);
});

test('program page renders breadcrumb banner when enabled and minimal bar when disabled', function () {
    $category = ProgramCategory::factory()->create(['name' => 'Early Childhood Development']);
    $programWithBanner = Program::factory()->create([
        'program_category_id' => $category->id,
        'title' => 'Montessori Education',
        'slug' => 'montessori-banner-test',
        'show_breadcrumb_banner' => true,
        'breadcrumb_banner_title' => 'Custom Montessori Hero Banner',
        'breadcrumb_banner_subtitle' => 'Inspiring lifelong independence and joy in discovery.',
        'breadcrumb_banner_overlay' => 'brand',
        'is_active' => true,
    ]);

    $responseWithBanner = $this->get(route('programs.show', $programWithBanner->slug));
    $responseWithBanner->assertOk();
    $responseWithBanner->assertSee('Custom Montessori Hero Banner');
    $responseWithBanner->assertSee('Inspiring lifelong independence and joy in discovery.');
    $responseWithBanner->assertSee('Early Childhood Development');
    $responseWithBanner->assertSee('Breadcrumb Hero Banner Option', false);

    $programWithoutBanner = Program::factory()->create([
        'program_category_id' => $category->id,
        'title' => 'Regular Education',
        'slug' => 'regular-education-test',
        'show_breadcrumb_banner' => false,
        'is_active' => true,
    ]);

    $responseWithoutBanner = $this->get(route('programs.show', $programWithoutBanner->slug));
    $responseWithoutBanner->assertOk();
    $responseWithoutBanner->assertSee('Minimal Breadcrumb Bar Option', false);
    $responseWithoutBanner->assertDontSee('Breadcrumb Hero Banner Option', false);
});

test('authorized admin can access programs create page with breadcrumb banner configuration', function () {
    $response = $this->actingAs($this->admin)->get('/cms_admin_access/programs/create');

    $response->assertOk();
    $response->assertSee('Breadcrumb Banner');
    $response->assertSee('Enable Breadcrumb Banner');
    $response->assertSee('Breadcrumb Banner Background Photo');
});

test('program page shares the global dynamic header and footer', function () {
    $program = Program::factory()->create([
        'title' => 'Global Layout Test Program',
        'slug' => 'global-layout-test',
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.show', $program->slug));

    $response->assertOk();
    // Global Header elements
    $response->assertSee('Mehnaz Fatima Foundation Logo');
    $response->assertSee('Stimulating lives through quality education & inclusive services', false);
    $response->assertSee('mobile-menu-wrapper');
    // Global Footer elements
    $response->assertSee('Mehnaz Fatima Foundation Complex');
    $response->assertSee('+92 (5811) 455-200');
    $response->assertDontSee('Tax ID: 82-4910294');
    $response->assertDontSee('Audited 2025/2026');
});

test('homepage displays active program categories linking to category programs page', function () {
    $category = ProgramCategory::factory()->create([
        'name' => 'Inclusive Education',
        'slug' => 'inclusive-education',
        'icon' => 'education',
        'is_active' => true,
    ]);

    $program = Program::factory()->create([
        'program_category_id' => $category->id,
        'title' => 'Montessori & Early Childhood',
        'slug' => 'montessori-early-childhood',
        'summary' => 'Nurturing young minds through child-centered learning.',
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('We believe in the potential of every child');
    $response->assertSee('Inclusive Education');
    $response->assertSee('View Programs');
    $response->assertSee(route('programs.category', 'inclusive-education'));
    $response->assertDontSee('Browse All Programs Across Categories');
});

test('category programs page displays category title, programs, and links to program details', function () {
    $category = ProgramCategory::factory()->create([
        'name' => 'Inclusive Education',
        'slug' => 'inclusive-education',
        'icon' => 'education',
        'description' => 'Comprehensive inclusive education from early years to secondary school.',
        'is_active' => true,
    ]);

    $program = Program::factory()->create([
        'program_category_id' => $category->id,
        'title' => 'Montessori & Early Childhood',
        'slug' => 'montessori-early-childhood',
        'summary' => 'Nurturing young minds through child-centered learning.',
        'is_active' => true,
    ]);

    ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'Sensorial Development Method',
        'content' => 'Exploring tactile and sensory learning.',
        'display_order' => 1,
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.category', $category->slug));

    $response->assertOk();
    $response->assertSee('Inclusive Education Programs');
    $response->assertSee('Montessori &amp; Early Childhood', false);
    $response->assertSee(route('programs.show', 'montessori-early-childhood'));
    $response->assertDontSee('Curriculum Highlights');
    $response->assertDontSee('Sensorial Development Method');
    $response->assertDontSee('alt="Montessori & Early Childhood"', false);
    $response->assertDontSee('alt="Montessori &amp; Early Childhood"', false);
});

test('category programs page returns 404 for inactive category', function () {
    $inactiveCategory = ProgramCategory::factory()->create([
        'name' => 'Archived Category',
        'slug' => 'archived-category',
        'is_active' => false,
    ]);

    $response = $this->get(route('programs.category', $inactiveCategory->slug));

    $response->assertNotFound();
});

test('category programs page shows empty state when category has no active programs', function () {
    $category = ProgramCategory::factory()->create([
        'name' => 'Rehabilitation',
        'slug' => 'rehabilitation',
        'banner_image' => null,
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.category', $category->slug));

    $response->assertOk();
    $response->assertSee('Rehabilitation Programs');
    $response->assertSee('images/bredcrum.jpg', false);
    $response->assertSee('Programs Under Development');
    $response->assertSee('Browse All Programs');
});

test('master programs index page displays all categories and programs', function () {
    $category1 = ProgramCategory::factory()->create([
        'name' => 'Category One',
        'slug' => 'category-one',
        'is_active' => true,
    ]);
    $category2 = ProgramCategory::factory()->create([
        'name' => 'Category Two',
        'slug' => 'category-two',
        'is_active' => true,
    ]);

    $program1 = Program::factory()->create([
        'program_category_id' => $category1->id,
        'title' => 'Program In Category One',
        'slug' => 'program-one',
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.index'));

    $response->assertOk();
    $response->assertSee('Our Academic &amp; Inclusive Programs', false);
    $response->assertSee('Category One');
    $response->assertSee('Category Two');
    $response->assertSee('Program In Category One');
    $response->assertSee(route('programs.show', 'program-one'));
    $response->assertDontSee('highlight', false);
    $response->assertDontSee('Category Page');
});

test('program details page breadcrumb links back to category page', function () {
    $category = ProgramCategory::factory()->create([
        'name' => 'Early Childhood Development',
        'slug' => 'early-childhood-development',
        'is_active' => true,
    ]);
    $program = Program::factory()->create([
        'program_category_id' => $category->id,
        'title' => 'Montessori Program',
        'slug' => 'montessori-program',
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.show', $program->slug));

    $response->assertOk();
    $response->assertSee(route('programs.category', $category->slug));
});

test('program detail create page and relation manager include collapsible description tabs repeater', function () {
    $response = $this->actingAs($this->admin)->get('/cms_admin_access/program-details/create');

    $response->assertOk();
    $response->assertSee('Collapsible Description Tabs');
    $response->assertSee('Add Description Tab');

    $program = Program::factory()->create();

    Livewire::test(DetailsRelationManager::class, [
        'ownerRecord' => $program,
        'pageClass' => EditProgram::class,
    ])
        ->mountTableAction('create')
        ->assertTableActionMounted('create')
        ->assertFormFieldExists('description_items', fn ($field): bool => $field instanceof Repeater);
});

test('program detail description items cast to array and persist on edit', function () {
    $detail = ProgramDetail::factory()->create([
        'description_items' => [
            ['title' => 'Overview', 'content' => '<p>First tab description.</p>'],
            ['title' => 'Objectives', 'content' => '<ul><li>Build skills</li></ul>'],
        ],
    ]);

    $detail->refresh();

    expect($detail->description_items)->toBeArray()
        ->and($detail->description_items)->toHaveCount(2)
        ->and($detail->description_items[0]['title'])->toBe('Overview');

    $this->actingAs($this->admin);

    Livewire::test(EditProgramDetail::class, ['record' => $detail->getRouteKey()])
        ->assertSuccessful()
        ->assertSee('Overview')
        ->assertSee('Objectives');
});

test('program details page renders description items as single-open accordion tabs with unique ids', function () {
    $program = Program::factory()->create([
        'title' => 'Collapsible Detail Tabs Program',
        'slug' => 'collapsible-detail-tabs-program',
        'is_active' => true,
    ]);

    $detailOne = ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'First Detail Section',
        'content' => '<p>Intro one.</p>',
        'layout_style' => 'image_right',
        'description_items' => [
            ['title' => 'Admission Criteria', 'content' => '<p><strong>Age 3 to 6</strong> eligible.</p>'],
            ['title' => 'Learning Outcomes', 'content' => 'Plain line one'."\n".'Plain line two'],
        ],
        'display_order' => 1,
        'is_active' => true,
    ]);

    $detailTwo = ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'Second Detail Section',
        'content' => '<p>Intro two.</p>',
        'layout_style' => 'content_only',
        'description_items' => [
            ['title' => 'Schedule Details', 'content' => '<p>Monday to Friday.</p>'],
        ],
        'display_order' => 2,
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.show', $program->slug));

    $response->assertOk();
    $response->assertSee('Admission Criteria');
    $response->assertSee('<strong>Age 3 to 6</strong> eligible.', false);
    $response->assertSee('Learning Outcomes');
    $response->assertSee('Plain line one<br />', false);
    $response->assertSee('Schedule Details');
    $response->assertSee('Monday to Friday.');
    $response->assertSee('x-data="{ openIndex: null }"', false);
    $response->assertSee('openIndex = openIndex === 0 ? null : 0', false);
    $response->assertSee('openIndex = openIndex === 1 ? null : 1', false);
    $response->assertSee("id=\"program-detail-{$detailOne->id}-tab-trigger-0\"", false);
    $response->assertSee("id=\"program-detail-{$detailOne->id}-tab-trigger-1\"", false);
    $response->assertSee("id=\"program-detail-{$detailTwo->id}-tab-trigger-0\"", false);
    $response->assertSee('x-cloak', false);
});

test('program details page hides description tabs markup when detail has no valid items', function () {
    $program = Program::factory()->create([
        'title' => 'No Detail Tabs Program',
        'slug' => 'no-detail-tabs-program',
        'is_active' => true,
    ]);

    ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'Plain Detail Section',
        'content' => '<p>Just normal content.</p>',
        'description_items' => [
            ['title' => '', 'content' => ''],
        ],
        'is_active' => true,
    ]);

    $response = $this->get(route('programs.show', $program->slug));

    $response->assertOk();
    $response->assertSee('Just normal content.');
    $response->assertDontSee('tab-trigger-0', false);
});
