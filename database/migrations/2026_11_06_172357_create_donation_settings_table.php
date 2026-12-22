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
        Schema::create('donation_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title')->default('Empower Every Child Through Education & Care');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_breadcrumb_label')->default('Donate');
            $table->string('hero_button_label')->default('View Bank Accounts & QR Codes');
            $table->string('hero_button_url')->default('#donation-accounts');
            $table->string('breadcrumb_image')->nullable();
            $table->string('hero_bg_image')->nullable();
            $table->string('kicker')->default('WAYS TO GIVE');
            $table->string('intro_heading')->default('Transparent, Direct & Impactful Giving');
            $table->longText('intro_description')->nullable();
            $table->string('impact_image')->nullable();
            $table->string('tax_exemption_title')->default('Tax Exemption & Certifications');
            $table->text('tax_exemption_description')->nullable();
            $table->string('tax_certificate_file')->nullable();
            $table->text('receipt_instructions')->nullable();
            $table->string('receipt_whatsapp')->nullable();
            $table->string('receipt_email')->nullable();
            $table->json('causes')->nullable();
            $table->json('faqs')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donation_settings');
    }
};
