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
        Schema::create('food_images', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('food_variant_id');

            $table->string('image');

            $table->timestamps();

            // Foreign Key
            $table->foreign('food_variant_id')
                  ->references('id')
                  ->on('food_variants')
                  ->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_images');
    }
};
