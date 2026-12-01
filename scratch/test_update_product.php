<?php

require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Login as user 1
Auth::loginUsingId(1);

$controller = app(ProductController::class);

// Build request exactly as UpdateProduct.vue builds it for product 3
$data = [
    'name' => 'Dell XPS 13 Laptop',
    'slug' => 'dell-xps-13-laptop',
    'model' => 'XPS-13-9315',
    'product_code' => 'DELLXPS001',
    'brand_id' => 1,
    'price' => '999.99',
    'quantity' => 23,
    'weight' => '1.2000',
    'length' => '29.6000',
    'width' => '19.9000',
    'height' => '1.5000',
    'status' => 1,
    'featured' => 0,
    'sort_order' => 3,
    'date_available' => '2026-10-31',
    'category_ids' => json_encode([1]),
    'options' => json_encode([]),
    'filter_options' => json_encode([]),
    'attributes' => json_encode([]),
    'related_ids' => json_encode([]),
    'bought_together_ids' => json_encode([]),
    'landing_enabled' => 0,
];

$request = Request::create('/api/products/3', 'POST', $data);

try {
    $res = $controller->update($request, 3);
    echo "Result: " . json_encode($res->getData(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Throwable $e) {
    echo "Exception: " . $e->getMessage() . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
}
