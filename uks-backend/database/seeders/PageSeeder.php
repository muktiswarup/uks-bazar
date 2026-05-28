<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Support\Str;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {

        $pages = [
            'About Us',
            'Privacy Policy',
            'Terms and Conditions',
            'Return Policy',
            'Shipping Policy'
        ];

        foreach ($pages as $page) {
            Page::create([
                'page_name' => $page,
                'slug' => Str::slug($page),
                'page_description' => '',
                'status' => 1
            ]);
        }
    }
}
