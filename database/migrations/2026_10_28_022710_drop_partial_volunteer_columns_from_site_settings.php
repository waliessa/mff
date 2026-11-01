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
            $cols = [
                'volunteer_hero_title',
                'volunteer_hero_subtitle',
                'volunteer_hero_breadcrumb_label',
                'volunteer_hero_bg_image',
                'volunteer_hero_button_label',
                'volunteer_hero_button_url',
                'volunteer_why_kicker',
                'volunteer_why_title',
                'volunteer_why_description',
                'volunteer_why_button_label',
                'volunteer_why_button_url',
                'volunteer_why_points',
                'volunteer_why_is_active',
                'volunteer_process_kicker',
                'volunteer_process_title',
                'volunteer_process_subtitle',
                'volunteer_process_steps',
                'volunteer_process_button_label',
                'volunteer_process_button_url',
                'volunteer_process_is_active',
            ];

            foreach ($cols as $col) {
                if (Schema::hasColumn('site_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op
    }
};
