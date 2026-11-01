<?php

use App\Filament\Resources\Programs\Pages\EditProgram;
use App\Filament\Resources\Programs\RelationManagers\DetailsRelationManager;
use App\Models\Program;
use App\Models\ProgramCategory;
use App\Models\ProgramDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('homepage displays active educational programs dynamically', function () {
    $category = ProgramCategory::factory()->create(['name' => 'General Education']);
    $program = Program::factory()->create([
        'program_category_id' => $category->id,
        'title' => 'Health & Physical Education',
        'slug' => 'health-physical-education',
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Health &amp; Physical Education', false);
    $response->assertSee(route('programs.show', 'health-physical-education'));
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
    $response = $this->actingAs($this->admin)->get('/admin/program-categories');

    $response->assertOk();
});

test('authorized admin can access programs management in filament', function () {
    $response = $this->actingAs($this->admin)->get('/admin/programs');

    $response->assertOk();
});

test('authorized admin can access program details management in filament', function () {
    $response = $this->actingAs($this->admin)->get('/admin/program-details');

    $response->assertOk();
});

test('authorized admin can access program details create page with program dropdown and rich editor', function () {
    $response = $this->actingAs($this->admin)->get('/admin/program-details/create');

    $response->assertOk();
    $response->assertSee('Select Program');
    $response->assertSee('Image Presentation Style');
    $response->assertSee('Detailed Content');
    $response->assertSee('Badges List');
});

test('program details form rich editor exposes all features and tools', function () {
    $response = $this->actingAs($this->admin)->get('/admin/program-details/create');

    $response->assertOk();
    $response->assertSee('Detailed Content');
    // Verify rich editor toolbar configuration attributes/tools rendered in HTML/JS
    $response->assertSee('h1');
    $response->assertSee('h2');
    $response->assertSee('table');
    $response->assertSee('grid');
    $response->assertSee('details');
});

test('program edit page includes program modules and details relation manager', function () {
    $category = ProgramCategory::factory()->create();
    $program = Program::factory()->create(['program_category_id' => $category->id]);
    ProgramDetail::factory()->create([
        'program_id' => $program->id,
        'title' => 'Sample Module Title',
        'content' => '<p>Sample module curriculum details</p>',
    ]);

    $this->actingAs($this->admin);

    Livewire::test(DetailsRelationManager::class, [
        'ownerRecord' => $program,
        'pageClass' => EditProgram::class,
    ])
        ->assertSuccessful()
        ->assertSee('Sample Module Title')
        ->assertTableActionExists('create');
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
    $response = $this->actingAs($this->admin)->get('/admin/programs/create');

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
