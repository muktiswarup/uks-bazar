<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$controller = new \App\Http\Controllers\UserApi\UserController();

$page = 1;
$total_variants = 0;
while (true) {
    $request = Illuminate\Http\Request::create('/api/product-list?type=ecommerce&page=' . $page, 'GET');
    $response = $controller->productList($request);
    $data = json_decode($response->getContent(), true);
    
    $variants_in_page = count($data['data']);
    $total_variants += $variants_in_page;
    
    if ($page >= $data['last_page']) {
        break;
    }
    $page++;
}

echo "Total variants across all pages in productList: " . $total_variants . "\n";
