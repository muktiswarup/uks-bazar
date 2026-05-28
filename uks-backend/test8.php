<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$request = Illuminate\Http\Request::create('/api/product-list?type=ecommerce', 'GET');
$controller = new \App\Http\Controllers\UserApi\UserController();
$response = $controller->productList($request);

$data = json_decode($response->getContent(), true);
echo "Total cards in product-list: " . count($data['data']) . "\n";
