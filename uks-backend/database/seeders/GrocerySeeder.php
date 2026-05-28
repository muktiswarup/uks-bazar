<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grocery;
use App\Models\GroceryVariant;
use App\Models\GroceryImage;

class GrocerySeeder extends Seeder
{
    public function run(): void
    {
        // Grocery Product
        $grocery=Grocery::create([

            'category_id'=>1,
            'subcategory_id'=>1,
            'product_name'=>'Grocery Product 2',
            'description'=>'Sample grocery description',

            'min_qty'=>1,
            'max_qty'=>10,

            'vendor_id'=>1,

            'admin_profit_percent'=>25,
            'offer_percent'=>0,

            'delivery_charge'=>25,

            'open_box_allowed'=>1

        ]);
        // Variant 1
        $variant1=GroceryVariant::create([

            'grocery_id'=>$grocery->id,

            'price'=>100,
            'mrp'=>120,

            'quantity'=>1,
            'unit'=>'1 Kg',

            'available'=>'Available',

            'no_return'=>1,

            'stock'=>50,

            'stockout_date'=>null

        ]);

        // Images for Variant 1
        GroceryImage::create([
            'grocery_variant_id'=>$variant1->id,
            'image'=>'groceries/sample1.jpg'
        ]);

        GroceryImage::create([
            'grocery_variant_id'=>$variant1->id,
            'image'=>'groceries/sample2.jpg'
        ]);



        // Variant 2
        $variant2=GroceryVariant::create([

            'grocery_id'=>$grocery->id,

            'price'=>750,
            'mrp'=>1000,

            'quantity'=>2,
            'unit'=>'2 Kg',

            'available'=>'Available',

            'no_return'=>1,

            'stock'=>25,

            'stockout_date'=>null

        ]);


        // Images for Variant 2
        GroceryImage::create([
            'grocery_variant_id'=>$variant2->id,
            'image'=>'groceries/sample3.jpg'
        ]);

        GroceryImage::create([
            'grocery_variant_id'=>$variant2->id,
            'image'=>'groceries/sample4.jpg'
        ]);



        // Grocery Product
        $grocery=Grocery::create([

            'category_id'=>1,
            'subcategory_id'=>1,
            'product_name'=>'Grocery Product 3',
            'description'=>'Sample grocery description',

            'min_qty'=>1,
            'max_qty'=>10,

            'vendor_id'=>1,

            'admin_profit_percent'=>25,
            'offer_percent'=>0,

            'delivery_charge'=>25,

            'open_box_allowed'=>1

        ]);
        // Variant 1
        $variant1=GroceryVariant::create([

            'grocery_id'=>$grocery->id,

            'price'=>100,
            'mrp'=>120,

            'quantity'=>1,
            'unit'=>'1 Kg',

            'available'=>'Available',

            'no_return'=>1,

            'stock'=>50,

            'stockout_date'=>null

        ]);

        // Images for Variant 1
        GroceryImage::create([
            'grocery_variant_id'=>$variant1->id,
            'image'=>'groceries/sample1.jpg'
        ]);

        GroceryImage::create([
            'grocery_variant_id'=>$variant1->id,
            'image'=>'groceries/sample2.jpg'
        ]);



        // Variant 2
        $variant2=GroceryVariant::create([

            'grocery_id'=>$grocery->id,

            'price'=>750,
            'mrp'=>1000,

            'quantity'=>2,
            'unit'=>'2 Kg',

            'available'=>'Available',

            'no_return'=>1,

            'stock'=>25,

            'stockout_date'=>null

        ]);


        // Images for Variant 2
        GroceryImage::create([
            'grocery_variant_id'=>$variant2->id,
            'image'=>'groceries/sample3.jpg'
        ]);

        GroceryImage::create([
            'grocery_variant_id'=>$variant2->id,
            'image'=>'groceries/sample4.jpg'
        ]);



        // Grocery Product
        $grocery=Grocery::create([

            'category_id'=>1,
            'subcategory_id'=>1,
            'product_name'=>'Grocery Product 3',
            'description'=>'Sample grocery description',

            'min_qty'=>1,
            'max_qty'=>10,

            'vendor_id'=>1,

            'admin_profit_percent'=>25,
            'offer_percent'=>0,

            'delivery_charge'=>25,

            'open_box_allowed'=>1

        ]);
        // Variant 1
        $variant1=GroceryVariant::create([

            'grocery_id'=>$grocery->id,

            'price'=>100,
            'mrp'=>120,

            'quantity'=>1,
            'unit'=>'1 Kg',

            'available'=>'Available',

            'no_return'=>1,

            'stock'=>50,

            'stockout_date'=>null

        ]);

        // Images for Variant 1
        GroceryImage::create([
            'grocery_variant_id'=>$variant1->id,
            'image'=>'groceries/sample1.jpg'
        ]);

        GroceryImage::create([
            'grocery_variant_id'=>$variant1->id,
            'image'=>'groceries/sample2.jpg'
        ]);



        // Variant 2
        $variant2=GroceryVariant::create([

            'grocery_id'=>$grocery->id,

            'price'=>750,
            'mrp'=>1000,

            'quantity'=>2,
            'unit'=>'2 Kg',

            'available'=>'Available',

            'no_return'=>1,

            'stock'=>25,

            'stockout_date'=>null

        ]);


        // Images for Variant 2
        GroceryImage::create([
            'grocery_variant_id'=>$variant2->id,
            'image'=>'groceries/sample3.jpg'
        ]);

        GroceryImage::create([
            'grocery_variant_id'=>$variant2->id,
            'image'=>'groceries/sample4.jpg'
        ]);

    }
}