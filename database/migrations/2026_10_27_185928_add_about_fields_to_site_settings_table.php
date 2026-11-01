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
            // Our History section settings
            $table->string('about_history_kicker')->nullable()->default('OUR HISTORY');
            $table->string('about_history_title')->nullable()->default("Here's our story");
            $table->text('about_history_subtitle')->nullable();
            $table->boolean('about_history_is_active')->default(true);

            // Vision, Mission & Core Values section settings
            $table->string('about_values_kicker')->nullable()->default('Vision, Mission & Core Value');
            $table->string('about_values_title')->nullable()->default('Guiding Principles Behind Every Smile');
            $table->text('about_values_subtitle')->nullable();
            $table->boolean('about_values_is_active')->default(true);

            // Accreditations section settings
            $table->string('about_accreditations_kicker')->nullable()->default('OUR ACHIEVEMENTS & ACCREDITATIONS');
            $table->string('about_accreditations_title')->nullable()->default('Our Achievements & Accreditations');
            $table->text('about_accreditations_subtitle')->nullable();
            $table->boolean('about_accreditations_is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'about_history_kicker',
                'about_history_title',
                'about_history_subtitle',
                'about_history_is_active',
                'about_values_kicker',
                'about_values_title',
                'about_values_subtitle',
                'about_values_is_active',
                'about_accreditations_kicker',
                'about_accreditations_title',
                'about_accreditations_subtitle',
                'about_accreditations_is_active',
            ]);
        });
    }
};
