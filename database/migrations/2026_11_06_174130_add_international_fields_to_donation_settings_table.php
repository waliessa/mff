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
        Schema::table('donation_settings', function (Blueprint $table) {
            $table->string('pakistan_heading')->default('Donations within Pakistan')->after('intro_description');
            $table->text('pakistan_description')->nullable()->after('pakistan_heading');
            $table->string('international_heading')->default('Donations outside of Pakistan')->after('pakistan_description');
            $table->text('international_description')->nullable()->after('international_heading');
            $table->string('international_url')->default('https://zauqitrust.networkforgood.com')->after('international_description');
            $table->string('international_button_label')->default('Donate via Zauqi Charitable and Educational Trust')->after('international_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donation_settings', function (Blueprint $table) {
            $table->dropColumn([
                'pakistan_heading',
                'pakistan_description',
                'international_heading',
                'international_description',
                'international_url',
                'international_button_label',
            ]);
        });
    }
};
