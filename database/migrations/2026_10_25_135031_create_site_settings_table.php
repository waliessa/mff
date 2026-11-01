<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('school_name')->nullable()->default('Mehnaz Fatima Foundation');
            $table->string('school_tagline')->nullable()->default('Quality Education • Inclusive Rehabilitation');
            $table->string('logo')->nullable();
            $table->string('logo_alt')->nullable()->default('Mehnaz Fatima Foundation Logo');
            $table->string('footer_logo')->nullable();
            $table->string('footer_logo_alt')->nullable()->default('Mehnaz Fatima Foundation Footer Logo');
            $table->string('phone')->nullable()->default('+92 (5811) 455-200');
            $table->string('email')->nullable()->default('info@mehnazfatima.org');
            $table->text('address')->nullable();
            $table->string('office_hours')->nullable()->default('Mon – Fri 8:00 AM – 3:00 PM');
            $table->text('map_embed_code')->nullable();
            $table->json('social_links')->nullable();
            $table->json('stats')->nullable();
            $table->boolean('turnstile_enabled')->default(false);
            $table->string('turnstile_site_key')->nullable();
            $table->string('turnstile_secret_key')->nullable();
            $table->timestamps();
        });

        DB::table('site_settings')->insert([
            'school_name' => 'Mehnaz Fatima Foundation',
            'school_tagline' => 'Quality Education • Inclusive Rehabilitation',
            'logo' => null,
            'logo_alt' => 'Mehnaz Fatima Foundation Logo',
            'footer_logo' => null,
            'footer_logo_alt' => 'Mehnaz Fatima Foundation Footer Logo',
            'phone' => '+92 (5811) 455-200',
            'email' => 'info@mehnazfatima.org',
            'address' => 'Mehnaz Fatima Foundation Complex, Near Serena Hotel, Jutial, Gilgit, Pakistan',
            'office_hours' => 'Mon – Fri 8:00 AM – 3:00 PM',
            'map_embed_code' => null,
            'social_links' => json_encode([
                ['platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com', 'is_active' => true],
                ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com', 'is_active' => true],
                ['platform' => 'linkedin', 'label' => 'LinkedIn', 'url' => 'https://linkedin.com', 'is_active' => true],
                ['platform' => 'youtube', 'label' => 'YouTube', 'url' => 'https://youtube.com', 'is_active' => true],
            ]),
            'stats' => json_encode([
                ['label' => 'Students Enrolled', 'value' => '1,500+'],
                ['label' => 'Children Supported', 'value' => '3,200+'],
                ['label' => 'Years of Service', 'value' => '25+'],
                ['label' => 'Educators & Therapists', 'value' => '120+'],
            ]),
            'turnstile_enabled' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
