<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_ratings', function (Blueprint $table) {

            $table->id();

            // Customer
            $table->unsignedBigInteger('customer_id');

            // Product
            $table->unsignedBigInteger('grocery_id');

            // Rating (1 to 5)
            $table->tinyInteger('rating');

            // Review Text
            $table->text('review')->nullable();

            $table->timestamps();

            // Foreign Keys
            $table->foreign('customer_id')
                ->references('id')
                ->on('customer')
                ->onDelete('cascade');

            $table->foreign('grocery_id')
                ->references('id')
                ->on('groceries')
                ->onDelete('cascade');

            // Prevent duplicate rating
            $table->unique([
                'customer_id',
                'grocery_id'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_ratings');
    }
};
