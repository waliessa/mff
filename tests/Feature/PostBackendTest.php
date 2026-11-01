<?php

use App\Filament\Resources\PostCategories\Pages\CreatePostCategory;
use App\Filament\Resources\PostCategories\Pages\EditPostCategory;
use App\Filament\Resources\PostCategories\Pages\ListPostCategories;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('admin can access post categories list in filament', function () {
    $this->actingAs($this->admin);

    $category = PostCategory::factory()->create([
        'title' => 'Inclusive Pedagogy',
        'subtitle' => 'Modern learning approaches for all children',
    ]);

    Livewire::test(ListPostCategories::class)
        ->assertSuccessful()
        ->assertSee('Inclusive Pedagogy')
        ->assertSee('Modern learning approaches for all children');
});

test('admin can create a post category with all required and optional fields', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreatePostCategory::class)
        ->fillForm([
            'title' => 'Special Therapy Initiatives',
            'slug' => 'special-therapy-initiatives',
            'subtitle' => 'Speech, physical and occupational therapy milestones',
            'description' => 'Comprehensive therapy programs tailored for developmental progression.',
            'date' => '2026-03-15',
            'is_active' => true,
            'sort_order' => 1,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('post_categories', [
        'title' => 'Special Therapy Initiatives',
        'slug' => 'special-therapy-initiatives',
        'subtitle' => 'Speech, physical and occupational therapy milestones',
        'description' => 'Comprehensive therapy programs tailored for developmental progression.',
        'date' => '2026-03-15 00:00:00',
        'is_active' => true,
        'sort_order' => 1,
    ]);
});

test('admin can edit an existing post category', function () {
    $this->actingAs($this->admin);

    $category = PostCategory::factory()->create([
        'title' => 'Old Category Title',
        'subtitle' => 'Old Subtitle',
    ]);

    Livewire::test(EditPostCategory::class, ['record' => $category->getKey()])
        ->fillForm([
            'title' => 'Updated Category Title',
            'subtitle' => 'Updated Subtitle',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('post_categories', [
        'id' => $category->id,
        'title' => 'Updated Category Title',
        'subtitle' => 'Updated Subtitle',
    ]);
});

test('admin can access posts list in filament', function () {
    $this->actingAs($this->admin);

    $post = Post::factory()->create([
        'title' => 'Annual Inclusive Sports Day 2026',
        'subtitle' => 'Students celebrate unity and sportsmanship',
    ]);

    Livewire::test(ListPosts::class)
        ->assertSuccessful()
        ->assertSee('Annual Inclusive Sports Day 2026');
});

test('admin can create a post with title subtitle description image date and breadcrumb image', function () {
    $this->actingAs($this->admin);

    $category = PostCategory::factory()->create([
        'title' => 'Campus Life',
    ]);

    Livewire::test(CreatePost::class)
        ->fillForm([
            'post_category_id' => $category->id,
            'title' => 'Pioneering Assistive Tech in Gilgit',
            'slug' => 'pioneering-assistive-tech-in-gilgit',
            'subtitle' => 'New braille displays and screen readers empower visually impaired learners',
            'description' => '<p>New digital braille displays have arrived, helping students independently access curriculum materials.</p>',
            'date' => '2026-04-20',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('posts', [
        'post_category_id' => $category->id,
        'title' => 'Pioneering Assistive Tech in Gilgit',
        'slug' => 'pioneering-assistive-tech-in-gilgit',
        'subtitle' => 'New braille displays and screen readers empower visually impaired learners',
        'date' => '2026-04-20 00:00:00',
        'is_featured' => true,
        'is_active' => true,
        'sort_order' => 1,
    ]);
});

test('admin can edit an existing post in filament', function () {
    $this->actingAs($this->admin);

    $post = Post::factory()->create([
        'title' => 'Draft Announcement Title',
        'subtitle' => 'Draft Subtitle',
    ]);

    Livewire::test(EditPost::class, ['record' => $post->getKey()])
        ->fillForm([
            'title' => 'Published Announcement Title',
            'subtitle' => 'Finalized Subtitle',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'title' => 'Published Announcement Title',
        'subtitle' => 'Finalized Subtitle',
    ]);
});

test('post requires a title and unique slug', function () {
    $this->actingAs($this->admin);

    $existing = Post::factory()->create([
        'title' => 'Existing Unique Post',
        'slug' => 'existing-unique-post',
    ]);

    Livewire::test(CreatePost::class)
        ->fillForm([
            'title' => null,
            'slug' => 'existing-unique-post',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'title' => 'required',
            'slug' => 'unique',
        ]);
});

test('admin can delete an existing post in filament', function () {
    $this->actingAs($this->admin);

    $post = Post::factory()->create([
        'title' => 'Post to be deleted',
    ]);

    Livewire::test(EditPost::class, ['record' => $post->getKey()])
        ->callAction('delete')
        ->assertHasNoActionErrors();

    $this->assertDatabaseMissing('posts', [
        'id' => $post->id,
    ]);
});

test('admin can delete an existing post category in filament', function () {
    $this->actingAs($this->admin);

    $category = PostCategory::factory()->create([
        'title' => 'Category to be deleted',
    ]);

    Livewire::test(EditPostCategory::class, ['record' => $category->getKey()])
        ->callAction('delete')
        ->assertHasNoActionErrors();

    $this->assertDatabaseMissing('post_categories', [
        'id' => $category->id,
    ]);
});

test('admin can upload cover and breadcrumb banner images via form', function () {
    Storage::fake('public');
    $this->actingAs($this->admin);

    $cover = UploadedFile::fake()->image('cover.jpg');
    $breadcrumb = UploadedFile::fake()->image('breadcrumb.jpg');

    Livewire::test(CreatePost::class)
        ->fillForm([
            'title' => 'Article with Real Uploaded Images',
            'slug' => 'article-with-real-uploaded-images',
            'image' => $cover,
            'breadcrumb_image' => $breadcrumb,
            'date' => '2026-05-01',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $post = Post::where('slug', 'article-with-real-uploaded-images')->first();
    expect($post)->not->toBeNull();
    expect($post->image)->not->toBeNull();
    expect($post->breadcrumb_image)->not->toBeNull();
    Storage::disk('public')->assertExists($post->image);
    Storage::disk('public')->assertExists($post->breadcrumb_image);
});

test('post image and breadcrumb accessors resolve properly with category fallback', function () {
    $category = PostCategory::factory()->create([
        'breadcrumb_image' => 'https://example.com/category-hero.jpg',
    ]);

    // Post without breadcrumb image inherits category breadcrumb image
    $postInheriting = Post::factory()->create([
        'post_category_id' => $category->id,
        'breadcrumb_image' => null,
        'image' => 'https://example.com/post-thumb.jpg',
    ]);

    $postInheriting->load('category');

    expect($postInheriting->breadcrumb_image_url)->toBe('https://example.com/category-hero.jpg');
    expect($postInheriting->image_url)->toBe('https://example.com/post-thumb.jpg');

    // Post with its own breadcrumb image uses its own
    $postCustom = Post::factory()->create([
        'post_category_id' => $category->id,
        'breadcrumb_image' => 'https://example.com/custom-post-hero.jpg',
    ]);

    $postCustom->load('category');

    expect($postCustom->breadcrumb_image_url)->toBe('https://example.com/custom-post-hero.jpg');
});
