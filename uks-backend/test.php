<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$cats = \App\Models\GroceryCat::withCount(['variants' => function ($query) {
    $query->where('groceries.admin_profit_percent', '>', 0);
}])->get();

foreach ($cats as $cat) {
    echo $cat->category . " - Variants: " . $cat->variants_count . "\n";
}
