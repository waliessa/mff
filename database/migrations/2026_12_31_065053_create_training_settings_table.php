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
        Schema::create('training_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);

            // Hero & Breadcrumb Banner
            $table->string('hero_kicker')->nullable();
            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_breadcrumb_label')->nullable();
            $table->string('breadcrumb_image')->nullable();

            // Intro Section
            $table->boolean('intro_is_active')->default(true);
            $table->string('intro_kicker')->nullable();
            $table->string('intro_title')->nullable();
            $table->text('intro_description')->nullable();
            $table->json('intro_highlights')->nullable();

            // Section 1: Recent Sessions at MFF
            $table->boolean('recent_section_is_active')->default(true);
            $table->string('recent_section_kicker')->nullable();
            $table->string('recent_section_title')->nullable();
            $table->text('recent_section_subtitle')->nullable();

            // Section 2: Training Outside Gilgit (Past Years)
            $table->boolean('outside_section_is_active')->default(true);
            $table->string('outside_section_kicker')->nullable();
            $table->string('outside_section_title')->nullable();
            $table->text('outside_section_description')->nullable();
            $table->json('outside_highlights')->nullable();
            $table->string('long_programmes_title')->nullable();

            // Section 3: Teachers' Experiences: Internships at ISOI
            $table->boolean('internships_section_is_active')->default(true);
            $table->string('internships_section_kicker')->nullable();
            $table->string('internships_section_title')->nullable();
            $table->text('internships_section_description')->nullable();

            // Section 4: Early Training and Workshops in Gilgit
            $table->boolean('early_section_is_active')->default(true);
            $table->string('early_section_kicker')->nullable();
            $table->string('early_section_title')->nullable();
            $table->json('early_highlights')->nullable();
            $table->string('mfm_workshops_title')->nullable();
            $table->text('mfm_workshops_facilitators')->nullable();
            $table->json('mfm_workshops_batches')->nullable();

            // Section 5: Online Trainings & Sessions
            $table->boolean('online_section_is_active')->default(true);
            $table->string('online_section_kicker')->nullable();
            $table->string('online_section_title')->nullable();
            $table->text('online_section_subtitle')->nullable();
            $table->text('online_empty_message')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_settings');
    }
};
