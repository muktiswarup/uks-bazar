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
        Schema::create('delivery_fee_slabs', function (Blueprint $table) {
            $table->id();
            $table->decimal('min_distance_km',10,2)->default(0);
            $table->decimal('max_distance_km',10,2)->default(0);
            $table->decimal('fee_amount',10,2)->default(0);
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_fee_slabs');
    }
};
