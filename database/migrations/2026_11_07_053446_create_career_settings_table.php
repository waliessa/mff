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
        Schema::create('career_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title')->default('Careers at Mehnaz Fatima Foundation');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_breadcrumb_label')->default('Careers');
            $table->string('breadcrumb_image')->nullable();
            $table->string('hr_email')->default('hro@mff.org.pk');
            $table->string('hr_phone')->default('+92-5811 454966');
            $table->text('general_instructions')->nullable();
            $table->boolean('show_archived_jobs')->default(true);
            $table->boolean('auto_archive_expired')->default(true);
            $table->boolean('turnstile_enabled')->default(false);
            $table->string('turnstile_site_key')->nullable();
            $table->string('turnstile_secret_key')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('career_settings');
    }
};
