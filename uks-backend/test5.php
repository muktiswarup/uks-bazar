<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$request = Illuminate\Http\Request::create('/api/categoryList?type=ecommerce', 'GET');
$controller = new \App\Http\Controllers\UserApi\UserController();
$response = $controller->categoryList($request);

echo $response->getContent();
