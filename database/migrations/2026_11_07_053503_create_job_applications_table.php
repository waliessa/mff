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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_listing_id')->nullable()->constrained('job_listings')->nullOnDelete();
            $table->string('applicant_name');
            $table->string('email');
            $table->string('phone', 50);
            $table->string('city')->nullable();
            $table->string('current_position')->nullable();
            $table->string('experience_years', 50)->nullable();
            $table->text('cover_letter')->nullable();
            $table->string('resume_path');
            $table->string('status', 30)->default('pending'); // pending, reviewed, shortlisted, rejected
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['job_listing_id', 'status']);
            $table->index('email');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
