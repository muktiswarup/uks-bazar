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
        Schema::create('food_variants', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('food_id');

            $table->decimal('price', 10, 2);
            $table->decimal('mrp', 10, 2)->nullable();

            $table->integer('quantity');
            $table->string('unit');

            $table->integer('stock')->default(0);

            $table->enum('available', ['Available', 'Out of Stock'])
                  ->default('Available');

            $table->timestamps();
            $table->softDeletes();

            // Foreign Key
            $table->foreign('food_id')
                  ->references('id')
                  ->on('food_items')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_variants');
    }
};
