<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $tableName = 'product_ratings';
        
        // 1. Check current state outside Schema::table if needed, or inside
        Schema::table($tableName, function (Blueprint $table) use ($tableName) {
            $indexes = Schema::getIndexes($tableName);
            $indexNames = array_map(fn($idx) => $idx['name'], $indexes);
            
            // Drop old unique if exists
            if (in_array('product_ratings_customer_id_grocery_id_unique', $indexNames)) {
                $table->dropUnique(['customer_id', 'grocery_id']);
            }

            if (!Schema::hasColumn($tableName, 'food_item_id')) {
                $table->unsignedBigInteger('food_item_id')->nullable()->after('grocery_id');
            }
            
            if (!Schema::hasColumn($tableName, 'type')) {
                $table->enum('type', ['ecommerce', 'food'])->default('ecommerce')->after('food_item_id');
            }

            // New unique
            if (!in_array('customer_product_rating_unique', $indexNames)) {
                $table->unique(['customer_id', 'grocery_id', 'food_item_id', 'type'], 'customer_product_rating_unique');
            }

            // Re-add foreign keys if they are missing
            $foreignKeys = Schema::getForeignKeys($tableName);
            $fkNames = array_map(fn($fk) => $fk['name'], $foreignKeys);

            if (!in_array('product_ratings_grocery_id_foreign', $fkNames)) {
                $table->foreign('grocery_id')
                    ->references('id')
                    ->on('groceries')
                    ->onDelete('cascade');
            }

            if (!in_array('product_ratings_food_item_id_foreign', $fkNames)) {
                $table->foreign('food_item_id')
                    ->references('id')
                    ->on('food_items')
                    ->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
    }
};
