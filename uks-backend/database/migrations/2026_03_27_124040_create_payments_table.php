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
        Schema::create('payments', function (Blueprint $table) {

            $table->id();

            // Your Order
            $table->unsignedBigInteger('order_id');

            // Payment Mode
            $table->enum('payment_method', [
                'cod',
                'razorpay'
            ]);

            // Payment Status
            $table->enum('payment_status', [
                'pending',
                'success',
                'failed',
                'cancelled'
            ])->default('pending');

            // Razorpay Fields
            $table->string('razorpay_order_id')
                  ->nullable();

            $table->string('razorpay_payment_id')
                  ->nullable();

            $table->string('razorpay_signature')
                  ->nullable();

            // Transaction ID (common)
            $table->string('transaction_id')
                  ->nullable();

            // Payment Gateway Name
            $table->string('payment_gateway')
                  ->nullable(); // razorpay

            // Amount
            $table->decimal('amount', 10, 2);

            // Store Full Gateway Response
            $table->json('payment_response')
                  ->nullable();

            // Payment Date
            $table->timestamp('paid_at')
                  ->nullable();

            $table->timestamps();

            // Foreign Key
            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->onDelete('cascade');

        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
