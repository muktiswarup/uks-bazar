<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Let's get the products for Vegetables & Fruits
$cat = \App\Models\GroceryCat::where('category', 'Vegetables & Fruits')->first();
if ($cat) {
    echo "Category: " . $cat->category . "\n";
    $groceries = \App\Models\Grocery::where('category_id', $cat->id)->get();
    foreach ($groceries as $grocery) {
        echo "Product: " . $grocery->product_name . " (admin_profit_percent: " . $grocery->admin_profit_percent . ")\n";
        $variants = \App\Models\GroceryVariant::where('grocery_id', $grocery->id)->get();
        foreach ($variants as $variant) {
            echo "  - Variant: " . $variant->id . " (" . $variant->quantity . " " . $variant->unit . ")\n";
        }
    }
}
