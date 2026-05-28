<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {

            $table->id();

            // Basic Info
            $table->string('category')->nullable();
            $table->string('name');

            // Login (Mobile + OTP)
            $table->string('contact', 12)->unique();
            $table->string('mail')->nullable()->unique();

            // Shop Info
            $table->string('shop')->nullable();
            $table->text('address')->nullable();

            // GST & Bank
            $table->string('gst')->nullable();
            $table->string('bank')->nullable();
            $table->string('ifsc')->nullable();

            // Personal
            $table->string('gender')->nullable();

            // Document Images
            $table->string('aadhar_image')->nullable();
            $table->string('pan_image')->nullable();
            $table->string('license_image')->nullable();
            $table->string('gst_doc')->nullable();

            // Authentication
            $table->string('password')->nullable();

            $table->string('otp')->nullable();
            $table->timestamp('otp_expire_at')->nullable();

            // Status
            $table->boolean('status')->default(1);

            // Location
            $table->string('state')->nullable();
            $table->string('district')->nullable();
            $table->string('pincode', 10)->nullable();

            // Availability
            $table->boolean('available')->default(1);
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};