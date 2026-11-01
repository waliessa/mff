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
            $table->string('blog_hero_title')->nullable()->default('Our Blogs & Articles');
            $table->text('blog_hero_subtitle')->nullable();
            $table->string('blog_hero_bg_image')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'blog_hero_title',
                'blog_hero_subtitle',
                'blog_hero_bg_image',
            ]);
        });
    }
};
