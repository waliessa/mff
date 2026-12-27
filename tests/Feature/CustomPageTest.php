<?php

use App\Filament\Resources\CustomPages\Pages\CreateCustomPage;
use App\Filament\Resources\CustomPages\Pages\EditCustomPage;
use App\Filament\Resources\CustomPages\Pages\ListCustomPages;
use App\Filament\Resources\CustomPages\Pages\ViewCustomPage;
use App\Models\CustomPage;
use App\Models\ImpactMetric;
use App\Models\LatestUpdate;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('public page can be viewed with full-page template', function () {
    $page = CustomPage::factory()->create([
        'title' => 'Strategic Roadmap 2030',
        'slug' => 'strategic-roadmap-2030',
        'subtitle' => 'Guiding our decade of growth and regional outreach.',
        'content' => '<p>MFF is architecting inclusive regional hubs across Gilgit-Baltistan.</p>',
        'template' => 'full-page',
        'is_published' => true,
    ]);

    $response = $this->get('/pages/strategic-roadmap-2030');

    $response->assertOk()
        ->assertSee('Strategic Roadmap 2030')
        ->assertSee('Guiding our decade of growth and regional outreach.')
        ->assertSee('MFF is architecting inclusive regional hubs across Gilgit-Baltistan.', false);
});

test('public page can be viewed with left-sidebar template and custom sidebar content', function () {
    $page = CustomPage::factory()->create([
        'title' => 'Child Safeguarding Policy',
        'slug' => 'child-safeguarding-policy',
        'template' => 'left-sidebar',
        'content' => '<p>Zero tolerance policy against abuse and discrimination.</p>',
        'sidebar_content' => '<p>Confidential Reporting Desk: safeguard@mehnazfatima.org</p>',
        'sidebar_widgets' => ['contact_card'],
        'is_published' => true,
    ]);

    $response = $this->get('/pages/child-safeguarding-policy');

    $response->assertOk()
        ->assertSee('Child Safeguarding Policy')
        ->assertSee('Zero tolerance policy against abuse and discrimination.', false)
        ->assertSee('Confidential Reporting Desk: safeguard@mehnazfatima.org', false)
        ->assertSee('Contact &amp; Inquiries', false);
});

test('public page can be viewed with right-sidebar template and recent updates widget', function () {
    LatestUpdate::factory()->create([
        'title' => 'Sidebar Widget News Announcement',
        'is_active' => true,
    ]);

    $page = CustomPage::factory()->create([
        'title' => 'Admissions Guidelines',
        'slug' => 'admissions-guidelines',
        'template' => 'right-sidebar',
        'content' => '<p>Comprehensive admissions criteria for specialized inclusive streams.</p>',
        'sidebar_widgets' => ['recent_updates'],
        'is_published' => true,
    ]);

    $response = $this->get('/pages/admissions-guidelines');

    $response->assertOk()
        ->assertSee('Admissions Guidelines')
        ->assertSee('Comprehensive admissions criteria for specialized inclusive streams.', false)
        ->assertSee('Recent News &amp; Events', false)
        ->assertSee('Sidebar Widget News Announcement');
});

test('public page renders downloadable file attachment and custom label', function () {
    $page = CustomPage::factory()->create([
        'title' => 'Downloadable Prospectus Page',
        'slug' => 'downloadable-prospectus-page',
        'template' => 'full-page',
        'file_attachment' => 'https://example.com/forms/prospectus.pdf',
        'file_attachment_label' => 'Download Official 2026 Prospectus (PDF)',
        'is_published' => true,
    ]);

    $response = $this->get('/pages/downloadable-prospectus-page');

    $response->assertOk()
        ->assertSee('Download Official 2026 Prospectus (PDF)')
        ->assertSee('https://example.com/forms/prospectus.pdf');
});

test('public page does not render download box when no file is attached', function () {
    // Full-page template without file attachment
    $fullPage = CustomPage::factory()->create([
        'title' => 'No Attachment Full Page',
        'slug' => 'no-attachment-full-page',
        'template' => 'full-page',
        'file_attachment' => null,
        'file_attachment_label' => null,
        'is_published' => true,
    ]);

    $response = $this->get('/pages/no-attachment-full-page');
    $response->assertOk()
        ->assertDontSee('Official Document / Attachment')
        ->assertDontSee('Download File');

    // Sidebar template without file attachment
    $sidebarPage = CustomPage::factory()->create([
        'title' => 'No Attachment Sidebar Page',
        'slug' => 'no-attachment-sidebar-page',
        'template' => 'right-sidebar',
        'sidebar_widgets' => ['file_download', 'contact_card'],
        'file_attachment' => null,
        'file_attachment_label' => null,
        'is_published' => true,
    ]);

    $responseSidebar = $this->get('/pages/no-attachment-sidebar-page');
    $responseSidebar->assertOk()
        ->assertDontSee('Download Attachment')
        ->assertDontSee('Download File');
});

test('attached file can be downloaded via dedicated download route with correct headers', function () {
    Storage::fake('public');
    $content = '%PDF-1.4 test dummy content';
    Storage::disk('public')->put('pages/attachments/sample-form.pdf', $content);

    $page = CustomPage::factory()->create([
        'title' => 'Enrollment Form Page',
        'slug' => 'enrollment-form-page',
        'template' => 'full-page',
        'file_attachment' => 'pages/attachments/sample-form.pdf',
        'file_attachment_label' => 'Download Admissions Application (PDF)',
        'is_published' => true,
    ]);

    // Check link on page
    $pageResponse = $this->get('/pages/enrollment-form-page');
    $pageResponse->assertOk()
        ->assertSee(route('pages.download', 'enrollment-form-page'))
        ->assertSee('Download Admissions Application (PDF)');

    // Check download response
    $downloadResponse = $this->get(route('pages.download', 'enrollment-form-page'));
    $downloadResponse->assertOk()
        ->assertHeader('Content-Disposition');
});

test('attached file can be downloaded via sidebar template when widget enabled', function () {
    Storage::fake('public');
    $content = '%PDF-1.4 test dummy content';
    Storage::disk('public')->put('pages/attachments/sample-form.pdf', $content);

    $page = CustomPage::factory()->create([
        'title' => 'Sidebar Enrollment Form Page',
        'slug' => 'sidebar-enrollment-form-page',
        'template' => 'right-sidebar',
        'sidebar_widgets' => ['file_download', 'contact_card'],
        'file_attachment' => 'pages/attachments/sample-form.pdf',
        'file_attachment_label' => 'Download Sidebar Application (PDF)',
        'is_published' => true,
    ]);

    // Check link on page
    $pageResponse = $this->get('/pages/sidebar-enrollment-form-page');
    $pageResponse->assertOk()
        ->assertSee(route('pages.download', 'sidebar-enrollment-form-page'))
        ->assertSee('Download Sidebar Application (PDF)');

    // Check download response
    $downloadResponse = $this->get(route('pages.download', 'sidebar-enrollment-form-page'));
    $downloadResponse->assertOk()
        ->assertHeader('Content-Disposition');
});

test('download route returns 404 when page has no attachment', function () {
    $page = CustomPage::factory()->create([
        'title' => 'Empty Attachment Page',
        'slug' => 'empty-attachment-page',
        'file_attachment' => null,
        'is_published' => true,
    ]);

    $response = $this->get(route('pages.download', 'empty-attachment-page'));
    $response->assertNotFound();
});

test('public page renders custom breadcrumb background image', function () {
    $page = CustomPage::factory()->create([
        'title' => 'Custom Breadcrumb Banner Page',
        'slug' => 'custom-breadcrumb-banner-page',
        'breadcrumb_image' => 'https://example.com/banners/custom-hero.jpg',
        'is_published' => true,
    ]);

    $response = $this->get('/pages/custom-breadcrumb-banner-page');

    $response->assertOk()
        ->assertSee('https://example.com/banners/custom-hero.jpg');
});

test('public page dynamically renders appended components selected from dropdown', function () {
    ImpactMetric::factory()->create([
        'title' => 'Empowered Students Metric',
        'value' => '999+',
        'is_active' => true,
    ]);

    $page = CustomPage::factory()->create([
        'title' => 'Dynamic Components Showcase Page',
        'slug' => 'dynamic-components-showcase-page',
        'content' => '<p>Page main content body.</p>',
        'appended_components' => ['impact_metrics', 'newsletter', 'contact_form'],
        'is_published' => true,
    ]);

    $response = $this->get('/pages/dynamic-components-showcase-page');

    $response->assertOk()
        ->assertSee('Dynamic Components Showcase Page')
        ->assertSee('Page main content body.', false)
        // Impact Metrics component rendered
        ->assertSee('Our Collective Impact')
        ->assertSee('Empowered Students Metric')
        ->assertSee('999+')
        // Newsletter component rendered
        ->assertSee('Stay Updated on Our Journey')
        ->assertSee(route('newsletter.subscribe'))
        // Contact form component rendered
        ->assertSee('Get In Touch With Us')
        ->assertSee(route('contact.submit'));
});

test('unpublished page returns 404', function () {
    $page = CustomPage::factory()->unpublished()->create([
        'slug' => 'secret-draft-page',
    ]);

    $this->get('/pages/secret-draft-page')
        ->assertNotFound();
});

test('convenience redirect route /page/{slug} resolves to /pages/{slug}', function () {
    $page = CustomPage::factory()->create([
        'slug' => 'redirect-alias-page',
        'is_published' => true,
    ]);

    $this->get('/page/redirect-alias-page')
        ->assertRedirect('/pages/redirect-alias-page');

    $this->get('/p/redirect-alias-page')
        ->assertRedirect('/pages/redirect-alias-page');
});

test('admin can access filament dynamic pages list', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListCustomPages::class)
        ->assertSuccessful();
});

test('admin can create a dynamic page with template and appended components via filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateCustomPage::class)
        ->fillForm([
            'title' => 'Career Opportunities at MFF',
            'slug' => 'career-opportunities',
            'subtitle' => 'Join our passionate team of educators, speech pathologists, and therapists.',
            'template' => 'right-sidebar',
            'content' => '<p>Current faculty and administrative vacancies.</p>',
            'appended_components' => ['impact_metrics', 'contact_form'],
            'is_published' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('custom_pages', [
        'title' => 'Career Opportunities at MFF',
        'slug' => 'career-opportunities',
        'template' => 'right-sidebar',
        'is_published' => true,
    ]);
});

test('admin can edit a dynamic page via filament', function () {
    $this->actingAs($this->admin);

    $page = CustomPage::factory()->create([
        'title' => 'Old Title Before Edit',
        'template' => 'full-page',
    ]);

    Livewire::test(EditCustomPage::class, ['record' => $page->getRouteKey()])
        ->fillForm([
            'title' => 'Updated Title After Edit',
            'template' => 'left-sidebar',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('custom_pages', [
        'id' => $page->id,
        'title' => 'Updated Title After Edit',
        'template' => 'left-sidebar',
    ]);
});

test('admin can view dynamic page infolist via filament', function () {
    $this->actingAs($this->admin);

    $page = CustomPage::factory()->create([
        'title' => 'Infolist View Test Page',
        'template' => 'right-sidebar',
        'appended_components' => ['impact_metrics', 'newsletter'],
    ]);

    Livewire::test(ViewCustomPage::class, ['record' => $page->getRouteKey()])
        ->assertSuccessful()
        ->assertSee('Infolist View Test Page')
        ->assertSee('Right Sidebar');
});

test('empty or tag-only sidebar content does not render a blank sidebar card', function () {
    $page = CustomPage::factory()->create([
        'title' => 'Empty Sidebar Content Page',
        'slug' => 'empty-sidebar-content-page',
        'template' => 'right-sidebar',
        'content' => '<p>This is the main article content.</p>',
        'sidebar_content' => '<p></p>',
        'sidebar_widgets' => [],
        'is_published' => true,
    ]);

    $response = $this->get('/pages/empty-sidebar-content-page');

    $response->assertOk()
        ->assertSee('This is the main article content.', false)
        ->assertDontSee('<aside', false);
});

test('unselected sidebar widgets are not rendered on frontend', function () {
    $page = CustomPage::factory()->create([
        'title' => 'Widget Filtering Test Page',
        'slug' => 'widget-filtering-test-page',
        'template' => 'right-sidebar',
        'content' => '<p>Main content here.</p>',
        'sidebar_content' => '<p>Important sidebar note here.</p>',
        'sidebar_widgets' => ['quick_links'], // contact_card and file_download are NOT selected
        'file_attachment' => 'https://example.com/forms/doc.pdf',
        'file_attachment_label' => 'Hidden Download Form',
        'is_published' => true,
    ]);

    $response = $this->get('/pages/widget-filtering-test-page');

    $response->assertOk()
        ->assertSee('Important sidebar note here.', false)
        ->assertSee('Quick Help &amp; Resources', false)
        ->assertDontSee('Contact &amp; Inquiries', false)
        ->assertDontSee('Hidden Download Form');
});

test('admin can open create and edit custom page routes and dynamically switch to sidebar template with rich sidebar content', function () {
    $this->actingAs($this->admin);

    $this->get('/cms_admin_access/custom-pages/create')
        ->assertOk();

    Livewire::test(CreateCustomPage::class)
        ->assertFormFieldIsHidden('sidebar_content')
        ->set('data.template', 'right-sidebar')
        ->assertFormFieldIsVisible('sidebar_content')
        ->fillForm([
            'title' => 'Rich Sidebar Dynamic Page',
            'slug' => 'rich-sidebar-dynamic-page',
            'template' => 'right-sidebar',
            'content' => '<h2>Main Section</h2><p>Rich main content body.</p>',
            'sidebar_content' => '<h3>Office Hours</h3><ul><li>Mon–Fri: 8am–2pm</li></ul>',
            'is_published' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $page = CustomPage::where('slug', 'rich-sidebar-dynamic-page')->firstOrFail();

    $this->get("/cms_admin_access/custom-pages/{$page->getRouteKey()}/edit")
        ->assertOk();

    $this->get('/pages/rich-sidebar-dynamic-page')
        ->assertOk()
        ->assertSee('<h3>Office Hours</h3>', false)
        ->assertSee('<ul', false)
        ->assertSee('Mon–Fri: 8am–2pm');
});

test('image-only custom sidebar content is preserved and rendered', function () {
    $page = CustomPage::factory()->create([
        'title' => 'Image Sidebar Page',
        'slug' => 'image-sidebar-page',
        'template' => 'left-sidebar',
        'content' => '<p>Main body content.</p>',
        'sidebar_content' => '<p><img src="https://example.com/sidebar-banner.jpg" alt="Sidebar Banner"></p>',
        'sidebar_widgets' => [],
        'is_published' => true,
    ]);

    expect($page->sidebar_content)->not->toBeNull()
        ->and($page->has_sidebar_content)->toBeTrue();

    $this->get('/pages/image-sidebar-page')
        ->assertOk()
        ->assertSee('https://example.com/sidebar-banner.jpg');
});
