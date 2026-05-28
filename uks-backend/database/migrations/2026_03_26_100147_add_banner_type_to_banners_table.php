<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {

            $table->tinyInteger('banner_type')
                  ->default(1)
                  ->comment('1=Product Banner,2=Restaurant Banner,3=Product Offer Banner,4=Restaurant Offer Banner')
                  ->after('image');

        });
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {

            $table->dropColumn('banner_type');

        });
    }
};
