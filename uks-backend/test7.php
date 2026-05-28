<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$cats = \App\Models\GroceryCat::withCount([
    'variants' => function ($query) {
        $query->where('groceries.admin_profit_percent', '>', 0);
    }
])->get();

$total_variants = 0;
$total_products = 0;

foreach ($cats as $cat) {
    $products = \App\Models\Grocery::where('category_id', $cat->id)
        ->where('admin_profit_percent', '>', 0)
        ->get();
    
    $variants_in_cat = 0;
    foreach ($products as $p) {
        $variants_in_cat += $p->variants()->count();
    }
    
    echo $cat->category . " - products: " . $products->count() . ", variants_in_cat: " . $variants_in_cat . ", withCount returns: " . $cat->variants_count . "\n";
    $total_variants += $variants_in_cat;
    $total_products += $products->count();
}

echo "TOTAL PRODUCTS: " . $total_products . "\n";
echo "TOTAL VARIANTS: " . $total_variants . "\n";

// Also let's see how many variants the frontend would show if it sums categories:
$frontend_sum = 0;
foreach ($cats as $cat) {
    $frontend_sum += $cat->variants_count;
}
echo "FRONTEND SUM OF WITHCOUNT: " . $frontend_sum . "\n";
