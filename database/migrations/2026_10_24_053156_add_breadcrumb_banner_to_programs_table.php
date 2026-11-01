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
        Schema::table('programs', function (Blueprint $table) {
            $table->boolean('show_breadcrumb_banner')->default(true)->after('summary')->index();
            $table->string('breadcrumb_banner_image')->nullable()->after('show_breadcrumb_banner');
            $table->string('breadcrumb_banner_title')->nullable()->after('breadcrumb_banner_image');
            $table->string('breadcrumb_banner_subtitle')->nullable()->after('breadcrumb_banner_title');
            $table->string('breadcrumb_banner_overlay')->default('dark')->after('breadcrumb_banner_subtitle');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn([
                'show_breadcrumb_banner',
                'breadcrumb_banner_image',
                'breadcrumb_banner_title',
                'breadcrumb_banner_subtitle',
                'breadcrumb_banner_overlay',
            ]);
        });
    }
};
