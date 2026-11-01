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
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique()->nullable();
            $table->string('category')->default('board_members')->index()->comment('Primary group: patrons, board_members, founding_members, leadership, faculty, staff');
            $table->json('categories')->nullable()->comment('Additional groups for members who belong to multiple sections');
            $table->string('designation')->comment('e.g. Patron, Chairperson, Director, Founding member');
            $table->json('role_badges')->nullable()->comment('Category-specific titles e.g. {"patrons": "Patron", "board_members": "Chairperson"}');
            $table->string('department')->nullable();
            $table->string('photo')->nullable();
            $table->text('summary')->nullable()->comment('Short bio preview shown on card');
            $table->longText('bio')->nullable()->comment('Full profile biography displayed in modal');
            $table->string('qualifications')->nullable()->comment('e.g. MD Pediatrics, Harvard Medical School');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('website_url')->nullable();
            $table->json('expertise_areas')->nullable()->comment('Array of tags / areas of expertise');
            $table->json('achievements')->nullable()->comment('Array of career milestones / achievements');
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
