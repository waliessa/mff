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
        Schema::create('alumni_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('age', 10);
            $table->string('gender', 20); // Male, Female, Other
            $table->string('region');
            $table->string('language');
            $table->string('current_occupation');
            $table->string('graduation_year', 30);
            $table->string('current_city');
            $table->string('phone', 50);
            $table->string('email');
            $table->string('field')->nullable();
            $table->boolean('volunteer_with_mff')->default(false);
            $table->boolean('publish_story_consent')->default(false);
            $table->text('story')->nullable();
            $table->string('photo')->nullable();
            $table->string('status', 30)->default('pending'); // pending, approved, archived
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('email');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni_registrations');
    }
};
