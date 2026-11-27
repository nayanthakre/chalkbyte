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
        Schema::create('plots', function (Blueprint $table) {
            $table->id();
            $table->string('plot_no')->unique();
            $table->string('phase')->nullable();
            $table->decimal('area_sqft', 10, 2)->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->enum('status', ['available', 'booked', 'sold'])->default('available');
            $table->string('buyer_name')->nullable();
            $table->text('address')->nullable();
            $table->date('booking_date')->nullable();
            $table->text('notes')->nullable();
            $table->json('map_coords')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plots');
    }
};

