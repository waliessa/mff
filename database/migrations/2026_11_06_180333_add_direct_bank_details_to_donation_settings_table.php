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
            $table->string('bank_name')->default('Soneri Bank Limited')->after('pakistan_description');
            $table->string('bank_details_heading')->default('MFF Bank Details')->after('bank_name');
            $table->string('account_title')->default('Mehnaz Fatima Foundation (MFF)')->after('bank_details_heading');
            $table->string('iban')->default('PK79SONE0001020006717811')->after('account_title');
            $table->string('account_number')->default('20006717811')->after('iban');
            $table->string('swift_code')->default('SONEPKKAGLH')->after('account_number');
            $table->string('qr_code_image')->nullable()->after('swift_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donation_settings', function (Blueprint $table) {
            $table->dropColumn([
                'bank_name',
                'bank_details_heading',
                'account_title',
                'iban',
                'account_number',
                'swift_code',
                'qr_code_image',
            ]);
        });
    }
};
