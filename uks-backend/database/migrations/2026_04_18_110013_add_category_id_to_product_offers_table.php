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
        Schema::table('product_offers', function (Blueprint $table) {
            $table->unsignedBigInteger('grocery_cat_id')->after('title')->nullable();
            $table->foreign('grocery_cat_id')->references('id')->on('grocery_cats')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_offers', function (Blueprint $table) {
            $table->dropForeign(['grocery_cat_id']);
            $table->dropColumn('grocery_cat_id');
        });
    }
};
