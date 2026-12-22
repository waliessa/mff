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
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('department'); // Special Education, Rehabilitation, ECD, Admin & Finance
            $table->string('employment_type')->default('Full-time'); // Full-time, Part-time, Contract, Visiting
            $table->string('location')->default('Gilgit, Gilgit-Baltistan');
            $table->string('experience_level')->default('1-2 Years');
            $table->string('salary_range')->nullable();
            $table->unsignedInteger('positions_count')->default(1);
            $table->longText('description');
            $table->longText('responsibilities')->nullable();
            $table->longText('requirements')->nullable();
            $table->text('benefits')->nullable();
            $table->text('how_to_apply')->nullable();
            $table->string('application_email')->default('hro@mff.org.pk');
            $table->string('attachment_form_url')->nullable();
            $table->date('posted_date');
            $table->date('closing_date');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->string('status', 30)->default('open'); // open, closed, archived
            $table->boolean('auto_archive_on_close')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'status']);
            $table->index('closing_date');
            $table->index('department');
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
