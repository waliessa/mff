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
            $table->text('video_gallery_hero_bg_image')->nullable()->after('insights_patron_video_poster');
            $table->text('gallery_hero_bg_image')->nullable()->after('video_gallery_hero_bg_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['video_gallery_hero_bg_image', 'gallery_hero_bg_image']);
        });
    }
};
