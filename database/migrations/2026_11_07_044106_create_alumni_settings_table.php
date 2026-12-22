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
        Schema::create('alumni_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_breadcrumb_label')->nullable();
            $table->string('breadcrumb_image')->nullable();
            $table->string('hero_bg_image')->nullable();
            $table->string('registration_title')->nullable();
            $table->text('registration_description')->nullable();
            $table->string('registration_url')->nullable();
            $table->string('registration_button_text')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni_settings');
    }
};
