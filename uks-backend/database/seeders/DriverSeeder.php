<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Driver;
use Illuminate\Support\Facades\Hash;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Driver::create([
            'name'      => 'Demo Driver One',
            'contact'   => '9876543210',
            'mail'      => 'driver1@test.com',
            'address'   => 'Bhubaneswar, Odisha',
            'bank'      => 'State Bank of India',
            'ifsc'      => 'SBIN0001234',
            'gender'    => 'Male',
            'aadhar_image' => 'drivers/aadhar/sample-aadhar.png',
            'pan_image'     => 'drivers/pan/sample-pan.png',
            'dl_image'      => 'drivers/dl/sample-dl.png',
            'password'  => Hash::make('123456'),
            'otp'       => null,
            'status'    => 1,
            'state'     => 'Odisha',
            'district'  => 'Khordha',
            'pincode'   => '751001'
        ]);


        Driver::create([
            'name'      => 'Demo Driver Two',
            'contact'   => '9123456789',
            'mail'      => 'driver2@test.com',
            'address'   => 'Cuttack, Odisha',
            'bank'      => 'Punjab National Bank',
            'ifsc'      => 'PUNB0005678',
            'gender'    => 'Male',
            'aadhar_image' => 'drivers/aadhar/sample-aadhar.png',
            'pan_image'     => 'drivers/pan/sample-pan.png',
            'dl_image'      => 'drivers/dl/sample-dl.png',
            'password'  => Hash::make('123456'),
            'otp'       => null,
            'status'    => 0,
            'state'     => 'Odisha',
            'district'  => 'Cuttack',
            'pincode'   => '753001'
        ]);
    }
}
