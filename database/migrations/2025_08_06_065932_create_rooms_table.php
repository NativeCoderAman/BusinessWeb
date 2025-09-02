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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('property_id')->nullable();
            $table->string('room_number');
            $table->string('room_type');
            $table->integer('total_beds');
            $table->integer('booked_beds')->default(0);
            $table->json('images')->nullable();
 $table->decimal('monthly_rent', 10, 2)->nullable();
        $table->decimal('annual_rent', 10, 2)->nullable();
            $table->decimal('food_charge_monthly', 8, 2)->nullable();
            $table->decimal('per_day_bed_charge', 8, 2)->nullable();
            $table->text('description')->nullable();
            $table->json('amenities')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
