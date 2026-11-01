<?php

use App\Filament\Pages\ManageBlogPage;
use App\Models\Post;
use App\Models\PostCategory;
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

test('public blogs page returns 200 and renders breadcrumb and section content', function () {
    $category = PostCategory::factory()->create([
        'title' => 'Student Achievements',
        'slug' => 'student-achievements',
    ]);

    $post = Post::factory()->create([
        'post_category_id' => $category->id,
        'title' => 'Proud Achievement Alert!',
        'slug' => 'proud-achievement-alert',
        'subtitle' => 'Securing prestigious merit admission through dedicated perseverance.',
        'description' => '<p>We are delighted to share that Ayima Ikram has secured a provisional admission.</p>',
        'is_active' => true,
    ]);

    $response = $this->get('/blogs');

    $response->assertSuccessful()
        ->assertSee('Home')
        ->assertSee('Blogs')
        ->assertSee('Articles')
        ->assertSee('Our Blogs &amp; Articles', false)
        ->assertSee('Proud Achievement Alert!')
        ->assertSee('Student Achievements')
        ->assertSee('Read more')
        ->assertSee(route('blogs.show', 'proud-achievement-alert'));
});

test('blogs page renders mobile category filter and visible search form', function () {
    PostCategory::factory()->create([
        'title' => 'Inclusive Pedagogy',
        'slug' => 'inclusive-pedagogy',
    ]);

    $response = $this->get('/blogs');

    $response->assertSuccessful()
        ->assertSee('id="mobile-category-select"', false)
        ->assertSee('Filter by Category')
        ->assertSee('Inclusive Pedagogy')
        ->assertSee('placeholder="Search articles by title or keyword..."', false)
        ->assertSee('Search');
});

test('blogs page supports filtering by category slug', function () {
    $cat1 = PostCategory::factory()->create([
        'title' => 'Inclusive Education',
        'slug' => 'inclusive-education',
    ]);

    $cat2 = PostCategory::factory()->create([
        'title' => 'Sports & PE',
        'slug' => 'sports-pe',
    ]);

    $post1 = Post::factory()->create([
        'post_category_id' => $cat1->id,
        'title' => 'Inclusive Classrooms in Mountain Valleys',
        'is_active' => true,
    ]);

    $post2 = Post::factory()->create([
        'post_category_id' => $cat2->id,
        'title' => 'Sports Day Victory in Hunza',
        'is_active' => true,
    ]);

    $response = $this->get('/blogs?category=inclusive-education');

    $response->assertSuccessful()
        ->assertSee('Inclusive Classrooms in Mountain Valleys')
        ->assertDontSee('Sports Day Victory in Hunza');
});

test('blogs page supports keyword searching', function () {
    $post1 = Post::factory()->create([
        'title' => 'Robotics Championship Triumph',
        'is_active' => true,
    ]);

    $post2 = Post::factory()->create([
        'title' => 'Clean Water Well Inauguration',
        'is_active' => true,
    ]);

    $response = $this->get('/blogs?search=Robotics');

    $response->assertSuccessful()
        ->assertSee('Robotics Championship Triumph')
        ->assertDontSee('Clean Water Well Inauguration');
});

test('public post details page renders full article with breadcrumbs and related posts', function () {
    $category = PostCategory::factory()->create([
        'title' => 'Student Achievements',
        'slug' => 'student-achievements',
    ]);

    $post = Post::factory()->create([
        'post_category_id' => $category->id,
        'title' => 'Proud Achievement Alert!',
        'slug' => 'proud-achievement-alert-ayima',
        'subtitle' => 'Securing prestigious merit admission through dedicated perseverance.',
        'description' => '<p>We are delighted to share that Ayima Ikram has secured a provisional admission.</p>',
        'is_active' => true,
    ]);

    $related = Post::factory()->create([
        'post_category_id' => $category->id,
        'title' => 'Related Inclusive Debating Win',
        'slug' => 'related-inclusive-debating-win',
        'is_active' => true,
    ]);

    $response = $this->get('/blogs/proud-achievement-alert-ayima');

    $response->assertSuccessful()
        ->assertSee('Proud Achievement Alert!')
        ->assertSee('Securing prestigious merit admission through dedicated perseverance.')
        ->assertSee('We are delighted to share that Ayima Ikram has secured a provisional admission.', false)
        ->assertSee('Student Achievements')
        ->assertSee('Related Inclusive Debating Win')
        ->assertSee(route('blogs.show', 'related-inclusive-debating-win'))
        ->assertSee('Share this story:')
        ->assertSee('copyLink()', false)
        ->assertSee('Copy Link');
});

test('inactive post details returns 404', function () {
    $post = Post::factory()->create([
        'title' => 'Unpublished Draft Article',
        'slug' => 'unpublished-draft-article',
        'is_active' => false,
    ]);

    $this->get('/blogs/unpublished-draft-article')
        ->assertNotFound();
});

test('convenience redirect routes resolve to /blogs', function () {
    $this->get('/blog')->assertRedirect('/blogs');
    $this->get('/articles')->assertRedirect('/blogs');
    $this->get('/posts')->assertRedirect('/blogs');
    $this->get('/our-blogs')->assertRedirect('/blogs');

    $post = Post::factory()->create([
        'slug' => 'redirect-test-post',
        'is_active' => true,
    ]);

    $this->get('/posts/redirect-test-post')
        ->assertRedirect(route('blogs.show', 'redirect-test-post'));
});

test('blog hero background image option resolves dynamically from site settings', function () {
    $setting = SiteSetting::current();
    $setting->update([
        'blog_hero_title' => 'Transformative Learning & Community Stories',
        'blog_hero_subtitle' => 'Insights into neurodiverse education and therapy across Gilgit-Baltistan.',
        'blog_hero_bg_image' => 'https://example.com/custom-blog-hero.jpg',
    ]);

    expect($setting->blog_hero_bg_image_url)->toBe('https://example.com/custom-blog-hero.jpg');

    $response = $this->get('/blogs');
    $response->assertSuccessful()
        ->assertSee('Transformative Learning &amp; Community Stories', false)
        ->assertSee('https://example.com/custom-blog-hero.jpg');
});

test('admin can manage blog page settings via filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageBlogPage::class)
        ->assertSuccessful()
        ->fillForm([
            'blog_hero_title' => 'Stories of Hope & Inclusion',
            'blog_hero_subtitle' => 'Custom subtitle updated by administrator.',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('site_settings', [
        'blog_hero_title' => 'Stories of Hope & Inclusion',
        'blog_hero_subtitle' => 'Custom subtitle updated by administrator.',
    ]);
});
