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
        Schema::table('alumni_settings', function (Blueprint $table) {
            $table->boolean('turnstile_enabled')->default(false)->after('is_active');
            $table->string('turnstile_site_key')->nullable()->after('turnstile_enabled');
            $table->string('turnstile_secret_key')->nullable()->after('turnstile_site_key');
            $table->string('registration_page_title')->nullable()->after('turnstile_secret_key');
            $table->text('registration_page_subtitle')->nullable()->after('registration_page_title');
            $table->text('registration_success_message')->nullable()->after('registration_page_subtitle');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alumni_settings', function (Blueprint $table) {
            $table->dropColumn([
                'turnstile_enabled',
                'turnstile_site_key',
                'turnstile_secret_key',
                'registration_page_title',
                'registration_page_subtitle',
                'registration_success_message',
            ]);
        });
    }
};
