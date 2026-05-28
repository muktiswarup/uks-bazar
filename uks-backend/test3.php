<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$cats = \App\Models\GroceryCat::all();
foreach ($cats as $cat) {
    echo $cat->category . "\n";
}
