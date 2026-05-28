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
        Schema::table('order_item_deliveries', function (Blueprint $table) {
            $table->json('cancel_images')->nullable();
            $table->string('cancel_video')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_item_deliveries', function (Blueprint $table) {
            $table->dropColumn(['cancel_images', 'cancel_video']);
        });
    }
};
