<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_offers', function (Blueprint $table) {

            $table->id();

            // Offer Title
            $table->string('title');

            // Minimum Cart Amount
            $table->decimal('min_amount', 10, 2);

            // Free Product ID
            $table->unsignedBigInteger('free_grocery_id');

            // Free Variant ID
            $table->unsignedBigInteger('free_variant_id');

            // Free Quantity
            $table->integer('free_quantity')
                ->default(1);

            // Status
            $table->boolean('status')
                ->default(1);

            $table->timestamps();

            // Foreign Keys
            $table->foreign('free_grocery_id')
                ->references('id')
                ->on('groceries')
                ->onDelete('cascade');

            $table->foreign('free_variant_id')
                ->references('id')
                ->on('grocery_variants')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_offers');
    }
};
