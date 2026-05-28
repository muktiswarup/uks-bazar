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
        Schema::create('food_addon_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->string('name');
            // Example:
            // Soft Drinks
            // Sauces
            // Extras
            $table->integer('min_select')->default(0);
            // Example: minimum 1 required
            $table->integer('max_select')->default(5);
            // Example: max 5 selection
            $table->boolean('status')->default(1);
            $table->timestamps();
            // Foreign Key
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_addon_categories');
    }
};
