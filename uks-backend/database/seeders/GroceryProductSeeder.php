<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grocery;
use App\Models\GroceryVariant;
use App\Models\GroceryCat;
use App\Models\Vendor;
use App\Models\GroceryImage;
use Illuminate\Support\Facades\DB;

class GroceryProductSeeder extends Seeder
{
    public function run()
    {
        // 1. Ensure categories exist
        $categories = [
            ['category' => 'Vegetables & Fruits'],
            ['category' => 'Dairy & Eggs'],
            ['category' => 'Beverages'],
            ['category' => 'Snacks & Branded Foods'],
            ['category' => 'Bakery & Cakes'],
        ];

        foreach ($categories as $cat) {
            GroceryCat::firstOrCreate(['category' => $cat['category']], $cat);
        }

        $groceryCats = GroceryCat::all();
        $subcats = [];
        foreach ($groceryCats as $cat) {
            $subcats[$cat->category] = \App\Models\GrocerySubcat::firstOrCreate(
                ['category_id' => $cat->id, 'sub_category' => 'General'],
                ['category_id' => $cat->id, 'sub_category' => 'General']
            );
        }

        $vendor = Vendor::first() ?? Vendor::create([
            'shop' => 'UKS Store',
            'phone' => '1234567890',
            'email' => 'store@uks.com',
            'status' => 1
        ]);

        // 2. Define Sample Products
        $products = [
            [
                'name' => 'Fresh Red Onions',
                'category' => 'Vegetables & Fruits',
                'description' => 'Organic fresh red onions sourced from local farms.',
                'variants' => [
                    ['price' => 45, 'mrp' => 55, 'quantity' => 1, 'unit' => 'kg', 'stock' => 100],
                    ['price' => 210, 'mrp' => 250, 'quantity' => 5, 'unit' => 'kg', 'stock' => 50],
                ]
            ],
            [
                'name' => 'Farm Fresh Tomatoes',
                'category' => 'Vegetables & Fruits',
                'description' => 'Ripe and juicy tomatoes, perfect for salads and cooking.',
                'variants' => [
                    ['price' => 30, 'mrp' => 40, 'quantity' => 1, 'unit' => 'kg', 'stock' => 80],
                ]
            ],
            [
                'name' => 'Amul Taaza Milk',
                'category' => 'Dairy & Eggs',
                'description' => 'Fresh and pure milk, homogenized and pasteurized.',
                'variants' => [
                    ['price' => 26, 'mrp' => 28, 'quantity' => 500, 'unit' => 'ml', 'stock' => 200],
                    ['price' => 50, 'mrp' => 54, 'quantity' => 1, 'unit' => 'L', 'stock' => 150],
                ]
            ],
            [
                'name' => 'Coca-Cola Zero Sugar',
                'category' => 'Beverages',
                'description' => 'Zero sugar soft drink with the classic Coca-Cola taste.',
                'variants' => [
                    ['price' => 35, 'mrp' => 40, 'quantity' => 250, 'unit' => 'ml', 'stock' => 300],
                    ['price' => 85, 'mrp' => 95, 'quantity' => 1.25, 'unit' => 'L', 'stock' => 100],
                ]
            ],
            [
                'name' => 'Lay\'s Classic Salted',
                'category' => 'Snacks & Branded Foods',
                'description' => 'Classic salted potato chips, crispy and delicious.',
                'variants' => [
                    ['price' => 10, 'mrp' => 10, 'quantity' => 25, 'unit' => 'g', 'stock' => 500],
                    ['price' => 20, 'mrp' => 20, 'quantity' => 50, 'unit' => 'g', 'stock' => 400],
                ]
            ],
            [
                'name' => 'Farm Fresh Eggs',
                'category' => 'Dairy & Eggs',
                'description' => 'Fresh brown eggs from free-range chickens.',
                'variants' => [
                    ['price' => 45, 'mrp' => 50, 'quantity' => 6, 'unit' => 'pcs', 'stock' => 60],
                    ['price' => 85, 'mrp' => 95, 'quantity' => 12, 'unit' => 'pcs', 'stock' => 40],
                ]
            ],
            [
                'name' => 'Britannia Marie Gold',
                'category' => 'Bakery & Cakes',
                'description' => 'Healthy and crispy tea-time biscuits.',
                'variants' => [
                    ['price' => 25, 'mrp' => 30, 'quantity' => 250, 'unit' => 'g', 'stock' => 200],
                ]
            ],
            [
                'name' => 'Red Label Tea',
                'category' => 'Beverages',
                'description' => 'Brooke Bond Red Label Natural Care Tea.',
                'variants' => [
                    ['price' => 145, 'mrp' => 160, 'quantity' => 250, 'unit' => 'g', 'stock' => 120],
                    ['price' => 280, 'mrp' => 310, 'quantity' => 500, 'unit' => 'g', 'stock' => 80],
                ]
            ],
            [
                'name' => 'Maggi 2-Minute Noodles',
                'category' => 'Snacks & Branded Foods',
                'description' => 'Favorite instant noodles with the masala taste.',
                'variants' => [
                    ['price' => 12, 'mrp' => 14, 'quantity' => 70, 'unit' => 'g', 'stock' => 1000],
                    ['price' => 90, 'mrp' => 96, 'quantity' => 560, 'unit' => 'g', 'stock' => 150],
                ]
            ],
            [
                'name' => 'Organic Honey',
                'category' => 'Snacks & Branded Foods',
                'description' => 'Pure and organic honey collected from forests.',
                'variants' => [
                    ['price' => 199, 'mrp' => 250, 'quantity' => 250, 'unit' => 'g', 'stock' => 45],
                ]
            ],
            [
                'name' => 'Nescafé Classic Coffee',
                'category' => 'Beverages',
                'description' => 'Pure instant coffee for the perfect morning start.',
                'variants' => [
                    ['price' => 160, 'mrp' => 180, 'quantity' => 50, 'unit' => 'g', 'stock' => 100],
                ]
            ],
            [
                'name' => 'Pringles Potato Chips',
                'category' => 'Snacks & Branded Foods',
                'description' => 'Original flavored Pringles potato crisps.',
                'variants' => [
                    ['price' => 99, 'mrp' => 110, 'quantity' => 107, 'unit' => 'g', 'stock' => 90],
                ]
            ],
            [
                'name' => 'Brown Bread',
                'category' => 'Bakery & Cakes',
                'description' => 'Whole wheat healthy brown bread, baked fresh.',
                'variants' => [
                    ['price' => 40, 'mrp' => 45, 'quantity' => 400, 'unit' => 'g', 'stock' => 30],
                ]
            ],
            [
                'name' => 'Frozen Green Peas',
                'category' => 'Vegetables & Fruits',
                'description' => 'Individually quick frozen fresh green peas.',
                'variants' => [
                    ['price' => 60, 'mrp' => 75, 'quantity' => 500, 'unit' => 'g', 'stock' => 55],
                ]
            ],
            [
                'name' => 'Amul Butter',
                'category' => 'Dairy & Eggs',
                'description' => 'The utterly butterly delicious salted butter.',
                'variants' => [
                    ['price' => 52, 'mrp' => 54, 'quantity' => 100, 'unit' => 'g', 'stock' => 180],
                    ['price' => 255, 'mrp' => 265, 'quantity' => 500, 'unit' => 'g', 'stock' => 70],
                ]
            ]
        ];

        foreach ($products as $p) {
            $cat = $groceryCats->where('category', $p['category'])->first();
            $subcat = $subcats[$p['category']];
            
            $grocery = Grocery::create([
                'category_id' => $cat->id,
                'subcategory_id' => $subcat->id,
                'product_name' => $p['name'],
                'description' => $p['description'],
                'min_qty' => 1,
                'max_qty' => 10,
                'vendor_id' => $vendor->id,
                'admin_profit_percent' => 5.0, // Setting a profit so they appear in frontend
                'delivery_charge' => 0,
                'open_box_allowed' => 1,
            ]);

            foreach ($p['variants'] as $v) {
                GroceryVariant::create([
                    'grocery_id' => $grocery->id,
                    'price' => $v['price'],
                    'mrp' => $v['mrp'],
                    'quantity' => $v['quantity'],
                    'unit' => $v['unit'],
                    'stock' => $v['stock'],
                    'available' => 1,
                ]);
            }
        }
    }
}
