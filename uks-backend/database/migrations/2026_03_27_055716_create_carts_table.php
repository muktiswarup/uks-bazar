<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {

            $table->id();

            // Customer
            $table->unsignedBigInteger('customer_id');

            // Product
            $table->unsignedBigInteger('grocery_id');

            // Variant
            $table->unsignedBigInteger('variant_id');

            // Quantity
            $table->integer('quantity')->default(1);

            // Pricing
            $table->decimal('price', 10, 2);

            $table->decimal('total_price', 10, 2);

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

            $table->foreign('variant_id')
                ->references('id')
                ->on('grocery_variants')
                ->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
