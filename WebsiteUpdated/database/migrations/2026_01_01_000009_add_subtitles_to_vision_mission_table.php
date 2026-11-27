<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vision_mission', function (Blueprint $table) {
            $table->string('subheading')->nullable()->after('heading');
            $table->string('vision_subtitle')->nullable()->after('vision_title');
            $table->string('mission_subtitle')->nullable()->after('mission_title');
        });
    }

    public function down(): void
    {
        Schema::table('vision_mission', function (Blueprint $table) {
            $table->dropColumn(['subheading', 'vision_subtitle', 'mission_subtitle']);
        });
    }
};

