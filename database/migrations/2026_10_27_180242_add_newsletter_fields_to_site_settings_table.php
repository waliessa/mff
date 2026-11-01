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
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('newsletter_title')->nullable()->default('Stay Updated on Our Impact');
            $table->text('newsletter_subtitle')->nullable();
            $table->string('newsletter_button_label')->nullable()->default('Subscribe');
            $table->boolean('newsletter_is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'newsletter_title',
                'newsletter_subtitle',
                'newsletter_button_label',
                'newsletter_is_active',
            ]);
        });
    }
};
