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
            $table->string('impact_hero_title')->nullable()->default('Our Impact');
            $table->text('impact_hero_subtitle')->nullable();
            $table->string('impact_hero_bg_image')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['impact_hero_title', 'impact_hero_subtitle', 'impact_hero_bg_image']);
        });
    }
};
