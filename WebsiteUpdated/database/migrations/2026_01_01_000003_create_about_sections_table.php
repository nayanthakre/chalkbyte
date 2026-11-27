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
        Schema::create('about_sections', function (Blueprint $table) {
            $table->id();
            $table->string('badge_title')->default('About Chalkbyte');
            $table->string('heading')->default('Next-Generation Educational Platform Designed for Modern Mastery');
            $table->text('description');
            $table->text('secondary_description')->nullable();
            $table->string('image')->nullable();
            $table->string('stat_1_number')->default('15K+');
            $table->string('stat_1_label')->default('Enrolled Students');
            $table->string('stat_2_number')->default('250+');
            $table->string('stat_2_label')->default('Expert Courses');
            $table->string('stat_3_number')->default('98%');
            $table->string('stat_3_label')->default('Success Rate');
            $table->string('stat_4_number')->default('50K+');
            $table->string('stat_4_label')->default('Learning Hours');
            $table->text('highlights')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_sections');
    }
};

