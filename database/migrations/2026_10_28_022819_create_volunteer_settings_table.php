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
        Schema::create('volunteer_settings', function (Blueprint $table) {
            $table->id();

            // Hero & Breadcrumb
            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_breadcrumb_label')->nullable();
            $table->string('hero_bg_image')->nullable();
            $table->string('hero_button_label')->nullable();
            $table->string('hero_button_url')->nullable();

            // Section 1: Why Volunteer (Purpose & Impact)
            $table->string('why_kicker')->nullable();
            $table->string('why_title')->nullable();
            $table->text('why_description')->nullable();
            $table->string('why_button_label')->nullable();
            $table->string('why_button_url')->nullable();
            $table->json('why_points')->nullable();
            $table->boolean('why_is_active')->default(true);

            // Section 2: How It Works
            $table->string('process_kicker')->nullable();
            $table->string('process_title')->nullable();
            $table->text('process_subtitle')->nullable();
            $table->json('process_steps')->nullable();
            $table->string('process_button_label')->nullable();
            $table->string('process_button_url')->nullable();
            $table->boolean('process_is_active')->default(true);

            // Section 3: Volunteer Roles Section
            $table->string('roles_kicker')->nullable();
            $table->string('roles_title')->nullable();
            $table->text('roles_subtitle')->nullable();
            $table->string('roles_button_label')->nullable();
            $table->string('roles_button_url')->nullable();
            $table->boolean('roles_is_active')->default(true);

            // Section 4: Requirements & Benefits
            $table->string('req_kicker')->nullable();
            $table->string('req_title')->nullable();
            $table->string('requirements_title')->nullable();
            $table->json('requirements_list')->nullable();
            $table->string('benefits_title')->nullable();
            $table->json('benefits_list')->nullable();
            $table->string('req_button_label')->nullable();
            $table->string('req_button_url')->nullable();
            $table->boolean('req_is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_settings');
    }
};
