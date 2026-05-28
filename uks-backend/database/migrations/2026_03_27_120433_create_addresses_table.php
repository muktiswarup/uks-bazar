<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {

            $table->id();

            // Customer Relation
            $table->unsignedBigInteger('customer_id');

            // Receiver Info
            $table->string('full_name');

            $table->string('phone', 15);

            // Address
            $table->text('street_address');

            $table->string('city');

            $table->string('state');

            $table->string('zip_code', 10);

            // Address Type
            $table->enum('address_type', [
                'home',
                'work',
                'other'
            ])->default('home');

            // Default Address
            $table->boolean('is_default')
                  ->default(0);

            $table->timestamps();

            // Foreign Key
            $table->foreign('customer_id')
                ->references('id')
                ->on('customer')
                ->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
