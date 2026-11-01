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
        Schema::create('organogram_nodes', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('tier')->default(1)->comment('1: Patrons, 2: BoDs, 3: CEO, 4: Management/HR, 5: Departments');
            $table->string('tier_name', 100)->nullable();
            $table->string('role', 150)->comment('e.g. Patron, Board of Director, CEO, HR, Academics');
            $table->string('name', 200)->nullable()->comment('Leader or Faculty/Staff name');
            $table->string('subtitle', 255)->nullable()->comment('Optional secondary title or department note');
            $table->string('avatar')->nullable()->comment('Profile picture file path');
            $table->foreignId('parent_id')->nullable()->constrained('organogram_nodes')->nullOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organogram_nodes');
    }
};
