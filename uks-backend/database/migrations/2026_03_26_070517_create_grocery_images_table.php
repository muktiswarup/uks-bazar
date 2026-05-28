<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grocery_images', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('grocery_variant_id');

            $table->string('image');

            $table->timestamps();

            $table->softDeletes();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grocery_images');
    }
};