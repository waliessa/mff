<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            // Hero & Breadcrumb Banner
            $table->string('about_hero_title')->nullable()->default('Shaping the Future of Young Minds');
            $table->text('about_hero_subtitle')->nullable();
            $table->string('about_hero_breadcrumb_label')->nullable()->default('Introduction');
            $table->string('about_hero_bg_image')->nullable();

            // Introduction Section
            $table->string('about_intro_kicker')->nullable()->default('INTRODUCTION');
            $table->string('about_intro_title')->nullable()->default('About Mehnaz Fatima Foundation (MFF)');
            $table->text('about_intro_paragraph_1')->nullable();
            $table->text('about_intro_paragraph_2')->nullable();
            $table->string('about_intro_badge_1_value')->nullable()->default('Over 25 years');
            $table->string('about_intro_badge_1_label')->nullable()->default('of continuous impact');
            $table->string('about_intro_badge_2_value')->nullable()->default('750+ Educated');
            $table->string('about_intro_badge_2_label')->nullable()->default('students empowered');
            $table->string('about_intro_badge_3_value')->nullable()->default('State-of-the-Art');
            $table->string('about_intro_badge_3_label')->nullable()->default('Rehabilitation Centre');
            $table->string('about_intro_image')->nullable();
            $table->string('about_intro_image_badge')->nullable()->default('Registered Non-Profit • SECP Sec. 42');
            $table->boolean('about_intro_is_active')->default(true);

            // Our Story / Journey Section
            $table->string('about_story_kicker')->nullable()->default('OUR STORY / JOURNEY');
            $table->string('about_story_title')->nullable()->default('From a Small Montessori to a Regional Movement');
            $table->string('about_story_image')->nullable();
            $table->string('about_story_image_badge')->nullable()->default('Est. 1998 • Gilgit, Gilgit-Baltistan');
            $table->json('about_story_milestones')->nullable();
            $table->boolean('about_story_is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'about_hero_title',
                'about_hero_subtitle',
                'about_hero_breadcrumb_label',
                'about_hero_bg_image',
                'about_intro_kicker',
                'about_intro_title',
                'about_intro_paragraph_1',
                'about_intro_paragraph_2',
                'about_intro_badge_1_value',
                'about_intro_badge_1_label',
                'about_intro_badge_2_value',
                'about_intro_badge_2_label',
                'about_intro_badge_3_value',
                'about_intro_badge_3_label',
                'about_intro_image',
                'about_intro_image_badge',
                'about_intro_is_active',
                'about_story_kicker',
                'about_story_title',
                'about_story_image',
                'about_story_image_badge',
                'about_story_milestones',
                'about_story_is_active',
            ]);
        });
    }
};
