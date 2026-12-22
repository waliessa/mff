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
            $table->boolean('stats_section_is_active')->default(true)->after('stats');
            $table->string('stats_section_kicker')->nullable()->default('Statistics')->after('stats_section_is_active');
            $table->string('stats_section_title')->nullable()->default('Some Statistics About MFF')->after('stats_section_kicker');
            $table->text('stats_section_description')->nullable()->after('stats_section_title');
        });

        // Initialize with default statistics matching the design
        DB::table('site_settings')->update([
            'stats_section_is_active' => true,
            'stats_section_kicker' => 'Statistics',
            'stats_section_title' => 'Some Statistics About MFF',
            'stats' => json_encode([
                [
                    'label' => 'Classrooms',
                    'value' => '30 +',
                    'icon' => 'building',
                    'icon_color' => '#EF7F2E',
                    'card_theme_color' => '#EF7F2E',
                    'card_bg_color' => '#ffffff',
                    'is_active' => true,
                ],
                [
                    'label' => 'Alumni',
                    'value' => '900 +',
                    'icon' => 'graduation-cap',
                    'icon_color' => '#EF7F2E',
                    'card_theme_color' => '#EF7F2E',
                    'card_bg_color' => '#ffffff',
                    'is_active' => true,
                ],
                [
                    'label' => 'Teachers',
                    'value' => '40+',
                    'icon' => 'teachers',
                    'icon_color' => '#EF7F2E',
                    'card_theme_color' => '#EF7F2E',
                    'card_bg_color' => '#ffffff',
                    'is_active' => true,
                ],
                [
                    'label' => 'Students',
                    'value' => '700+',
                    'icon' => 'students',
                    'icon_color' => '#EF7F2E',
                    'card_theme_color' => '#EF7F2E',
                    'card_bg_color' => '#ffffff',
                    'is_active' => true,
                ],
            ]),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'stats_section_is_active',
                'stats_section_kicker',
                'stats_section_title',
                'stats_section_description',
            ]);
        });
    }
};
