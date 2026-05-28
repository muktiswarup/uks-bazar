<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Vendor::create([

            'category' => 'Grocery',

            'name' => 'Demo Vendor One',

            'contact' => '9000000001',

            'mail' => 'vendor1@test.com',

            'shop' => 'Demo Grocery Shop',

            'address' => 'Bhubaneswar, Odisha',

            'gst' => 'GST123456',

            'bank' => 'State Bank of India',

            'ifsc' => 'SBIN0001234',

            'gender' => 'Male',

            'aadhar_image' => 'vendors/aadhar/sample-aadhar.png',

            'pan_image' => 'vendors/pan/sample-pan.png',

            'license_image' => 'vendors/license/sample-license.png',

            'gst_doc' => 'vendors/gst/sample-gst.png',

            'password' => Hash::make('123456'),

            'otp' => null,

            'otp_expire_at' => null,

            'status' => 1,

            'state' => 'Odisha',

            'district' => 'Khordha',

            'pincode' => '751001',

            'available' => 1

        ]);


        Vendor::create([

            'category' => 'Grocery',

            'name' => 'Demo Vendor Two',

            'contact' => '9000000002',

            'mail' => 'vendor2@test.com',

            'shop' => 'Mobile Grocery Shop',

            'address' => 'Cuttack, Odisha',

            'gst' => 'GST654321',

            'bank' => 'Punjab National Bank',

            'ifsc' => 'PUNB0005678',

            'gender' => 'Female',

            'aadhar_image' => 'vendors/aadhar/sample-aadhar.png',

            'pan_image' => 'vendors/pan/sample-pan.png',

            'license_image' => 'vendors/license/sample-license.png',

            'gst_doc' => 'vendors/gst/sample-gst.png',

            'password' => Hash::make('123456'),

            'otp' => null,

            'otp_expire_at' => null,

            'status' => 1,

            'state' => 'Odisha',

            'district' => 'Cuttack',

            'pincode' => '753001',

            'available' => 0

        ]);

        Vendor::create([

            'category' => 'Grocery',

            'name' => 'Demo Vendor One',

            'contact' => '9000000011',

            'mail' => 'vendor12@test.com',

            'shop' => 'Demo Grocery Shop',

            'address' => 'Bhubaneswar, Odisha',

            'gst' => 'GST123456',

            'bank' => 'State Bank of India',

            'ifsc' => 'SBIN0001234',

            'gender' => 'Male',

            'aadhar_image' => 'vendors/aadhar/sample-aadhar.png',

            'pan_image' => 'vendors/pan/sample-pan.png',

            'license_image' => 'vendors/license/sample-license.png',

            'gst_doc' => 'vendors/gst/sample-gst.png',

            'password' => Hash::make('123456'),

            'otp' => null,

            'otp_expire_at' => null,

            'status' => 1,

            'state' => 'Odisha',

            'district' => 'Khordha',

            'pincode' => '751001',

            'available' => 1

        ]);


        Vendor::create([

            'category' => 'Grocery',

            'name' => 'Demo Vendor Two',

            'contact' => '9000000022',

            'mail' => 'vendor3@test.com',

            'shop' => 'Mobile Grocery Shop',

            'address' => 'Cuttack, Odisha',

            'gst' => 'GST654321',

            'bank' => 'Punjab National Bank',

            'ifsc' => 'PUNB0005678',

            'gender' => 'Female',

            'aadhar_image' => 'vendors/aadhar/sample-aadhar.png',

            'pan_image' => 'vendors/pan/sample-pan.png',

            'license_image' => 'vendors/license/sample-license.png',

            'gst_doc' => 'vendors/gst/sample-gst.png',

            'password' => Hash::make('123456'),

            'otp' => null,

            'otp_expire_at' => null,

            'status' => 1,

            'state' => 'Odisha',

            'district' => 'Cuttack',

            'pincode' => '753001',

            'available' => 0

        ]);



    }
}
