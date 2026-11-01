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
            $table->string('impact_title')->nullable()->default('Our Impact')->after('map_embed_code');
            $table->text('impact_subtitle')->nullable()->after('impact_title');
            $table->json('impact_metrics')->nullable()->after('impact_subtitle');
        });

        // Initialize default impact values if a record exists
        $defaults = [
            'impact_title' => 'Our Impact',
            'impact_subtitle' => "For over 15 years, we've been transforming lives through education. Here's the measurable impact we've made in our communities.",
            'impact_metrics' => json_encode([
                [
                    'title' => 'Students Served',
                    'value' => '500+',
                    'description' => 'Children receiving quality education',
                    'icon' => 'users',
                    'color' => 'orange',
                    'is_active' => true,
                ],
                [
                    'title' => 'Graduates',
                    'value' => '250+',
                    'description' => 'Successfully completed Programs',
                    'icon' => 'certificate',
                    'color' => 'green',
                    'is_active' => true,
                ],
                [
                    'title' => 'Special Needs',
                    'value' => '50+',
                    'description' => 'Inclusive education support',
                    'icon' => 'heart',
                    'color' => 'orange',
                    'is_active' => true,
                ],
                [
                    'title' => 'Years of Excellence',
                    'value' => '15+',
                    'description' => 'Serving the community since 2008',
                    'icon' => 'award',
                    'color' => 'green',
                    'is_active' => true,
                ],
                [
                    'title' => 'Success Rate',
                    'value' => '95%',
                    'description' => 'Students showing improvement',
                    'icon' => 'trending-up',
                    'color' => 'orange',
                    'is_active' => true,
                ],
                [
                    'title' => 'Locations',
                    'value' => '3',
                    'description' => 'Across Gilgit-Baltistan',
                    'icon' => 'map-pin',
                    'color' => 'green',
                    'is_active' => true,
                ],
            ]),
        ];

        DB::table('site_settings')->update($defaults);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['impact_title', 'impact_subtitle', 'impact_metrics']);
        });
    }
};
