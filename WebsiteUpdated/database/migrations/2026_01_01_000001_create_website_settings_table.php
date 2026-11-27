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
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('Chalkbyte');
            $table->string('tagline')->nullable()->default('Learn Smarter. Build Your Future.');
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('primary_color')->default('#1456A0');
            $table->string('secondary_color')->default('#2475D5');
            $table->string('email')->default('info@chalkbyte.tech');
            $table->string('phone')->default('+1 (800) 242-5529');
            $table->string('address')->default('750 Tech Boulevard, Suite 500, Innovation District, CA 94043');
            $table->text('map_iframe')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->text('footer_text')->nullable();
            $table->string('meta_title')->default('Chalkbyte - Modern Learning Management System');
            $table->text('meta_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_settings');
    }
};

