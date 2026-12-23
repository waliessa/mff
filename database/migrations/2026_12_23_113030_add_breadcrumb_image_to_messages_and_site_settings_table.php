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
        Schema::table('messages', function (Blueprint $table) {
            $table->string('breadcrumb_image')->nullable()->after('image');
        });

        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('messages_hero_bg_image')->nullable()->after('team_hero_bg_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('breadcrumb_image');
        });

        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('messages_hero_bg_image');
        });
    }
};
