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
        Schema::create('vision_mission', function (Blueprint $table) {
            $table->id();
            $table->string('badge_title')->default('Our Driving Purpose');
            $table->string('heading')->default('Transforming Education Through Accessibility & Excellence');
            $table->string('vision_title')->default('Our Vision');
            $table->text('vision_description');
            $table->string('vision_image')->nullable();
            $table->text('vision_points')->nullable();
            $table->string('mission_title')->default('Our Mission');
            $table->text('mission_description');
            $table->string('mission_image')->nullable();
            $table->text('mission_points')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vision_mission');
    }
};

