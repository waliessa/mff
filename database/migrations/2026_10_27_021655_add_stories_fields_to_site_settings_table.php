<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('stories_title')->nullable()->default('Stories of Impact')->after('impact_footer_text');
            $table->text('stories_subtitle')->nullable()->after('stories_title');
        });

        DB::table('site_settings')->update([
            'stories_title' => 'Stories of Impact',
            'stories_subtitle' => 'There are many ways to support our mission and make a meaningful impact in the lives of children in Gilgit-Baltistan. Join us in creating change.',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['stories_title', 'stories_subtitle']);
        });
    }
};
