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
            $table->string('updates_title')->nullable()->default('Latest Updates & Events')->after('insights_gallery_button_url');
            $table->text('updates_subtitle')->nullable()->after('updates_title');
            $table->string('updates_view_all_label')->nullable()->default('View All Updates')->after('updates_subtitle');
            $table->string('updates_view_all_url')->nullable()->after('updates_view_all_label');
        });

        DB::table('site_settings')->update([
            'updates_title' => 'Latest Updates & Events',
            'updates_subtitle' => 'Stay informed with the latest news, milestones, and upcoming events from Mehnaz Fatima Foundation.',
            'updates_view_all_label' => 'View All Updates',
            'updates_view_all_url' => '#',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'updates_title',
                'updates_subtitle',
                'updates_view_all_label',
                'updates_view_all_url',
            ]);
        });
    }
};
