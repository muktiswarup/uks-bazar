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
        Schema::create('order_item_deliveries', function (Blueprint $table) {
            $table->id();

            // 🔗 Relations
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->nullOnDelete();

            // 📦 Delivery Info
            $table->decimal('distance_km', 8, 2)->nullable();
            $table->decimal('delivery_fee', 10, 2)->default(0);

            // 🚚 Status Tracking
            $table->enum('status', [
                'pending',     // not yet assigned
                'assigned',
                'picked',
                'out_for_delivery',
                'delivered',
                'cancelled'
            ])->default('pending');

            // ❌ Cancellation Tracking
            $table->enum('cancelled_by', [
                'driver',
                'vendor',
                'admin',
                'customer'
            ])->nullable();

            $table->text('cancel_reason')->nullable();

            // ⏱ Lifecycle timestamps
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('picked_at')->nullable();
            $table->timestamp('out_for_delivery_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            // 💰 Payment (per item delivery if needed)
            $table->enum('payment_status', [
                'pending',
                'paid'
            ])->default('pending');

            $table->string('payment_reference')->nullable(); // Razorpay payment id / UTR

            $table->timestamps();

            // ⚡ Indexes (performance)
            $table->index(['driver_id', 'status']);
            $table->index(['vendor_id']);
            $table->index(['order_id']);
            $table->index(['order_item_id']);

            // 🚫 Prevent duplicate assignment
            $table->unique(['order_item_id', 'vendor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_item_deliveries');
    }
};