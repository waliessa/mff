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
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('insights_title')->nullable()->default('Latest Insights')->after('involved_subtitle');
            $table->text('insights_subtitle')->nullable()->after('insights_title');
            $table->string('insights_patron_title')->nullable()->default('Message from the Patron')->after('insights_subtitle');
            $table->text('insights_patron_body')->nullable()->after('insights_patron_title');
            $table->text('insights_patron_full_text')->nullable()->after('insights_patron_body');
            $table->string('insights_patron_video_url')->nullable()->default('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1')->after('insights_patron_full_text');
            $table->string('insights_patron_video_poster')->nullable()->after('insights_patron_video_url');
            $table->string('insights_patron_channel_name')->nullable()->default('Mehnaz Fatima Educational Welfare Organization')->after('insights_patron_video_poster');
            $table->string('insights_gallery_button_label')->nullable()->default('View Gallery')->after('insights_patron_channel_name');
            $table->string('insights_gallery_button_url')->nullable()->default('https://www.youtube.com')->after('insights_gallery_button_label');
        });

        DB::table('site_settings')->update([
            'insights_title' => 'Latest Insights',
            'insights_subtitle' => 'There are many ways to support our mission and make a meaningful impact in the lives of children in Gilgit-Baltistan. Join us in creating change.',
            'insights_patron_title' => 'Message from the Patron',
            'insights_patron_body' => 'As a young boy growing up in a small village in Pakistan, there were few schools to meet my educational needs so my mother started a Montessori School. My mother was also passionate about providing good learning opportunities for students with special needs because her younger sister has Down Syndrome so she started two more schools to meet this need. To accomplish her goals, she needed to spread awareness about the need for adequate education for young children and for children with disabilities. As a result of her efforts, I became interested in how an individual can successfully spread awareness about a cause he or she is passionate about',
            'insights_patron_full_text' => "As a young boy growing up in a small village in Pakistan, there were few schools to meet my educational needs so my mother started a Montessori School. My mother was also passionate about providing good learning opportunities for students with special needs because her younger sister has Down Syndrome so she started two more schools to meet this need. To accomplish her goals, she needed to spread awareness about the need for adequate education for young children and for children with disabilities. As a result of her efforts, I became interested in how an individual can successfully spread awareness about a cause he or she is passionate about.\n\nToday, Mehnaz Fatima Foundation continues that legacy by delivering inclusive education, therapeutic interventions, and vocational training across Gilgit-Baltistan.",
            'insights_patron_video_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
            'insights_patron_channel_name' => 'Mehnaz Fatima Educational Welfare Organization',
            'insights_gallery_button_label' => 'View Gallery',
            'insights_gallery_button_url' => 'https://www.youtube.com',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'insights_title',
                'insights_subtitle',
                'insights_patron_title',
                'insights_patron_body',
                'insights_patron_full_text',
                'insights_patron_video_url',
                'insights_patron_video_poster',
                'insights_patron_channel_name',
                'insights_gallery_button_label',
                'insights_gallery_button_url',
            ]);
        });
    }
};
