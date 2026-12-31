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
        Schema::create('donor_feedback', function (Blueprint $table) {
            $table->id();
            $table->string('donor_name', 150)->nullable();
            $table->string('donor_email', 150)->nullable();
            $table->decimal('donation_amount', 12, 2)->nullable();
            $table->string('currency', 10)->default('PKR');
            $table->string('note', 150);
            $table->boolean('post_amount')->default(true);
            $table->boolean('post_name')->default(true);
            $table->string('tribute_type', 20)->nullable();
            $table->string('honoree_name', 150)->nullable();
            $table->string('honoree_relationship', 100)->nullable();
            $table->boolean('is_approved')->default(false);
            $table->boolean('is_read')->default(false);
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['is_approved', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donor_feedback');
    }
};
