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
        Schema::create('hero_banners', function (Blueprint $table) {
            $table->id();
            $table->string('badge_text')->default('Leading LMS & Tech Education Platform');
            $table->string('heading')->default('Learn Smarter. Build Your Future.');
            $table->string('subheading')->nullable()->default('Empowering modern learners with industry-aligned curriculum, interactive live mentors, and career-accelerating certifications.');
            $table->text('description')->nullable();
            $table->string('primary_btn_text')->default('Get Started');
            $table->string('primary_btn_url')->default('#contact');
            $table->string('secondary_btn_text')->default('Explore More');
            $table->string('secondary_btn_url')->default('#why-us');
            $table->string('image')->nullable();
            $table->string('stat_badge_1_value')->default('15,000+');
            $table->string('stat_badge_1_label')->default('Active Learners');
            $table->string('stat_badge_2_value')->default('4.9/5');
            $table->string('stat_badge_2_label')->default('Student Rating');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_banners');
    }
};

