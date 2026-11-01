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
            $table->string('team_hero_title')->nullable()->default('Our team');
            $table->string('team_hero_subtitle')->nullable()->default('The People Behind MFF');
            $table->text('team_hero_description')->nullable();
            $table->string('team_hero_bg_image')->nullable();
            $table->string('team_patrons_title')->nullable()->default('Patrons');
            $table->text('team_patrons_subtitle')->nullable();
            $table->string('team_board_title')->nullable()->default('Board members');
            $table->text('team_board_subtitle')->nullable();
            $table->string('team_founding_title')->nullable()->default('Founding member');
            $table->text('team_founding_subtitle')->nullable();
            $table->boolean('team_show_patrons')->default(true);
            $table->boolean('team_show_board')->default(true);
            $table->boolean('team_show_founding')->default(true);
            $table->boolean('team_show_organogram')->default(true)->comment('Toggle to add/remove Organogram on Team page');
            $table->boolean('team_show_annual_reports')->default(true)->comment('Toggle to add/remove Annual Reports on Team page');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'team_hero_title',
                'team_hero_subtitle',
                'team_hero_description',
                'team_hero_bg_image',
                'team_patrons_title',
                'team_patrons_subtitle',
                'team_board_title',
                'team_board_subtitle',
                'team_founding_title',
                'team_founding_subtitle',
                'team_show_patrons',
                'team_show_board',
                'team_show_founding',
                'team_show_organogram',
                'team_show_annual_reports',
            ]);
        });
    }
};
