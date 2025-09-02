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
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('offertitle');
            $table->enum('discount_type', ['percentage', 'flat']);
            $table->decimal('discount', 8, 2);
            $table->date('fromDate');
            $table->date('toDate');
            $table->text('description');
            $table->text('terms');
            $table->boolean('live')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
