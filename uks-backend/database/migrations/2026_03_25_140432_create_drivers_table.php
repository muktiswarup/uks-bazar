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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact', 12);
            $table->string('mail')->unique();
            $table->text('address')->nullable();
            // Bank Details
            $table->string('bank')->nullable();
            $table->string('ifsc')->nullable();
            // Personal Details
            $table->string('gender')->nullable();
            // Document Images
            $table->string('aadhar_image')->nullable();
            $table->string('pan_image')->nullable();
            $table->string('dl_image')->nullable();
            // Authentication
            $table->string('password');
            $table->string('otp')->nullable();
            $table->boolean('status')->default(1);
            // Location
            $table->string('state')->nullable();
            $table->string('district')->nullable();
            $table->string('pincode', 10)->nullable();
            // Remember Token
            $table->rememberToken();
            $table->timestamps();
            // Soft Delete
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
