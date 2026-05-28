<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'name'  => 'Test Customer',
            'mail'  => 'customer@test.com',
            'pass'  => Hash::make('123456'),
            'phone' => '9876543210',
            'address' => 'Bhubaneswar, Odisha',
            'city'  => 'Bhubaneswar',
            'state' => 'Odisha',
            'pin'   => '751001',
            'otp'   => null
        ]);

        Customer::create([
            'name'  => 'Demo Customer',
            'mail'  => 'demo@test.com',
            'pass'  => Hash::make('123456'),
            'phone' => '9999999999',
            'address' => 'Cuttack, Odisha',
            'city'  => 'Cuttack',
            'state' => 'Odisha',
            'pin'   => '753001',
            'otp'   => null
        ]);
    }
}
