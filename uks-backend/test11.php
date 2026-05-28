<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$controller = new \App\Http\Controllers\UserApi\UserController();

$request = Illuminate\Http\Request::create('/api/product-list?type=ecommerce&page=1', 'GET');
$response = $controller->productList($request);
$data = json_decode($response->getContent(), true);
$v1 = count($data['data']);

$request = Illuminate\Http\Request::create('/api/product-list?type=ecommerce&page=2', 'GET');
$response = $controller->productList($request);
$data = json_decode($response->getContent(), true);
$v2 = count($data['data']);

$request = Illuminate\Http\Request::create('/api/product-list?type=ecommerce&page=3', 'GET');
$response = $controller->productList($request);
$data = json_decode($response->getContent(), true);
$v3 = count($data['data']);

echo "Page 1 variants: " . $v1 . "\n";
echo "Page 2 variants: " . $v2 . "\n";
echo "Page 3 variants: " . $v3 . "\n";
