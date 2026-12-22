<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('team_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('team_category_team_member', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_category_id')->constrained('team_categories')->cascadeOnDelete();
            $table->foreignId('team_member_id')->constrained('team_members')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['team_category_id', 'team_member_id']);
        });

        $this->backfillExistingTeamCategories();

        Schema::table('team_members', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropColumn(['category', 'categories', 'department', 'role_badges']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->string('category')->default('board_members')->index()->after('slug');
            $table->json('categories')->nullable()->after('category');
            $table->json('role_badges')->nullable()->after('designation');
            $table->string('department')->nullable()->after('role_badges');
        });

        Schema::dropIfExists('team_category_team_member');
        Schema::dropIfExists('team_categories');
    }

    private function backfillExistingTeamCategories(): void
    {
        $members = DB::table('team_members')->get(['id', 'category', 'categories']);

        if ($members->isEmpty()) {
            return;
        }

        $defaults = [
            'patrons' => [
                'name' => 'Patrons',
                'slug' => 'patrons',
                'description' => 'With their vision and support, our Patrons help Mehnaz Fatima Foundation grow as a beacon of hope and inclusive learning in Gilgit-Baltistan.',
                'sort_order' => 1,
            ],
            'board_members' => [
                'name' => 'Board Members',
                'slug' => 'board-members',
                'description' => 'MFF’s Board Members play a vital role in shaping our vision, upholding our values, and leading the foundation with integrity and purpose.',
                'sort_order' => 2,
            ],
            'founding_members' => [
                'name' => 'Founding Members',
                'slug' => 'founding-members',
                'description' => 'MFF’s Founding Members envisioned a future of inclusion and education for all, establishing the foundation’s enduring legacy of service and growth.',
                'sort_order' => 3,
            ],
            'leadership' => [
                'name' => 'Executive Leadership & Management',
                'slug' => 'executive-leadership-management',
                'description' => 'Guiding day-to-day operations, pedagogical innovation, clinical programs, and community expansion.',
                'sort_order' => 4,
            ],
            'faculty' => [
                'name' => 'Academic Faculty',
                'slug' => 'academic-faculty',
                'description' => 'Our master educators, speech pathologists, occupational therapists, and special pedagogues.',
                'sort_order' => 5,
            ],
            'staff' => [
                'name' => 'Clinical Therapists & Support Staff',
                'slug' => 'clinical-therapists-support-staff',
                'description' => 'Dedicated specialists and operational staff empowering every learner daily.',
                'sort_order' => 6,
            ],
        ];

        $categoryIdsByKey = [];
        $now = now();

        foreach ($members as $member) {
            $keys = [];

            if (is_string($member->category) && $member->category !== '') {
                $keys[] = $member->category;
            }

            if (is_string($member->categories) && $member->categories !== '') {
                $decoded = json_decode($member->categories, true);
                if (is_array($decoded)) {
                    foreach ($decoded as $key) {
                        if (is_string($key) && $key !== '') {
                            $keys[] = $key;
                        }
                    }
                }
            }

            $keys = array_values(array_unique($keys));

            foreach ($keys as $key) {
                if (! isset($categoryIdsByKey[$key])) {
                    $meta = $defaults[$key] ?? [
                        'name' => Str::headline($key),
                        'slug' => Str::slug($key) ?: 'category-'.count($categoryIdsByKey),
                        'description' => null,
                        'sort_order' => 50 + count($categoryIdsByKey),
                    ];

                    $existing = DB::table('team_categories')->where('slug', $meta['slug'])->first();

                    if ($existing) {
                        $categoryIdsByKey[$key] = $existing->id;
                    } else {
                        $categoryIdsByKey[$key] = DB::table('team_categories')->insertGetId([
                            'name' => $meta['name'],
                            'slug' => $meta['slug'],
                            'description' => $meta['description'],
                            'sort_order' => $meta['sort_order'],
                            'is_active' => true,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }

                DB::table('team_category_team_member')->insertOrIgnore([
                    'team_category_id' => $categoryIdsByKey[$key],
                    'team_member_id' => $member->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
};
