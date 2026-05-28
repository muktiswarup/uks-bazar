<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grocery_variants', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('grocery_id');

            $table->decimal('price',10,2);

            $table->decimal('mrp',10,2);

            $table->integer('quantity');

            $table->string('unit')->nullable();

            $table->enum('available',['Available','Out of Stock'])
                  ->default('Available');

            $table->boolean('no_return')->default(1);

            $table->integer('stock')->nullable();

            $table->date('stockout_date')->nullable();

            $table->timestamps();

            $table->softDeletes();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grocery_variants');
    }
};