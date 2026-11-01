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
        Schema::table('volunteer_settings', function (Blueprint $table) {
            $table->boolean('turnstile_enabled')->default(false)->after('req_is_active');
            $table->string('turnstile_site_key')->nullable()->after('turnstile_enabled');
            $table->string('turnstile_secret_key')->nullable()->after('turnstile_site_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('volunteer_settings', function (Blueprint $table) {
            $table->dropColumn(['turnstile_enabled', 'turnstile_site_key', 'turnstile_secret_key']);
        });
    }
};
