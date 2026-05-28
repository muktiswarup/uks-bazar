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
        Schema::create('orders', function (Blueprint $table) {

            $table->id();

            // Order Number
            $table->string('order_no')->unique();

            // Customer
            $table->unsignedBigInteger('customer_id');

            // Use Existing Address
            $table->unsignedBigInteger('address_id');

            // Price Details
            $table->decimal('sub_total', 10, 2)->default(0);

            $table->decimal('delivery_charge', 10, 2)->default(0);

            $table->decimal('discount_amount', 10, 2)->default(0);

            $table->decimal('total_amount', 10, 2);

            // Offer
            $table->unsignedBigInteger('offer_id')->nullable();

            // Payment Method
            $table->enum('payment_method', [
                'cod',
                'online'
            ]);

            // Order Status
            $table->string('order_status')
                ->default('pending');

            $table->timestamps();

            // Foreign Keys
            $table->foreign('customer_id')
                ->references('id')
                ->on('customer')
                ->onDelete('cascade');

            $table->foreign('address_id')
                ->references('id')
                ->on('addresses')
                ->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
