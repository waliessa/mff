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
            $table->string('involved_title')->nullable()->default('Get Involved')->after('stories_subtitle');
            $table->text('involved_subtitle')->nullable()->after('involved_title');
        });

        DB::table('site_settings')->update([
            'involved_title' => 'Get Involved',
            'involved_subtitle' => 'There are many ways to support our mission and make a meaningful impact in the lives of children in Gilgit-Baltistan. Join us in creating change.',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['involved_title', 'involved_subtitle']);
        });
    }
};
