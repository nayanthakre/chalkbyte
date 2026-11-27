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
        if (!Schema::hasTable('why_choose_us_sections')) {
            Schema::create('why_choose_us_sections', function (Blueprint $table) {
                $table->id();
                $table->string('badge_title')->default('Why Choose Us');
                $table->string('heading')->default('Why Chalkbyte?');
                $table->text('description')->nullable();
                $table->string('image')->nullable()->default('images/why_choose_bulb_transparent.png');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('faq_sections')) {
            Schema::create('faq_sections', function (Blueprint $table) {
                $table->id();
                $table->string('badge_title')->default('FREQUENTLY ASKED QUESTIONS');
                $table->string('heading')->default('Got Questions? We Have Answers.');
                $table->text('subheading')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('why_choose_us_sections');
        Schema::dropIfExists('faq_sections');
    }
};
