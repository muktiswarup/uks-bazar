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
        Schema::create('food_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('food_menu_id')->nullable();
            $table->unsignedBigInteger('vendor_id')->nullable();

            $table->string('name');
            $table->text('description')->nullable();

            $table->integer('min_qty')->default(1);
            $table->integer('max_qty')->default(10);

            $table->decimal('admin_profit_percent', 5, 2)->default(0);
            $table->decimal('offer_percent', 5, 2)->default(0);

            $table->boolean('status')->default(1);

            $table->timestamps();
            $table->softDeletes();

            // Foreign Keys
            $table->foreign('food_menu_id')
                  ->references('id')
                  ->on('food_menus')
                  ->onDelete('cascade');

            $table->foreign('vendor_id')
                  ->references('id')
                  ->on('vendors')
                  ->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_items');
    }
};
