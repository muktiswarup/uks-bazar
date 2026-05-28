<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$cats = \App\Models\FoodMenu::withCount([
    'variants' => function ($query) {
        $query->where('food_items.admin_profit_percent', '>', 0)
              ->where('food_items.status', 1);
    }
])->get();

$total_variants = 0;
$total_products = 0;

foreach ($cats as $cat) {
    $products = \App\Models\FoodItem::where('food_menu_id', $cat->id)
        ->where('admin_profit_percent', '>', 0)
        ->where('status', 1)
        ->get();
    
    $variants_in_cat = 0;
    foreach ($products as $p) {
        $variants_in_cat += $p->variants()->count();
    }
    
    echo $cat->name . " - products: " . $products->count() . ", variants_in_cat: " . $variants_in_cat . ", withCount returns: " . $cat->variants_count . "\n";
    $total_variants += $variants_in_cat;
    $total_products += $products->count();
}

echo "TOTAL PRODUCTS: " . $total_products . "\n";
echo "TOTAL VARIANTS: " . $total_variants . "\n";
