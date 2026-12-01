<?php

require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Auth::loginUsingId(1);
$controller = app(ProductController::class);

$p = App\Models\Product::with(['categories', 'description', 'overview', 'specials', 'freeDelivery'])->find(3);

$descInfo = $p->description ?: (object)[];

$form = [
    'name' => $p->name,
    'slug' => $p->slug,
    'model' => $p->model,
    'product_code' => $p->product_code,
    'brand_id' => $p->brand_id,
    'price' => $p->price,
    'quantity' => $p->quantity,
    'weight' => $p->weight,
    'length' => $p->length,
    'width' => $p->width,
    'height' => $p->height,
    'status' => $p->status,
    'featured' => $p->featured,
    'sort_order' => $p->sort_order,
    'date_available' => $p->date_available ? substr($p->date_available, 0, 10) : '',

    'specs_badge' => $descInfo->specs_badge ?? '',
    'specs_title' => $descInfo->specs_title ?? '',
    'specs_description' => $descInfo->specs_description ?? '',
    'spec1_icon' => $descInfo->spec1_icon ?? 'bi bi-shield-check',
    'spec1_badge' => $descInfo->spec1_badge ?? 'FILTRATION',
    'spec1_value' => $descInfo->spec1_value ?? '',
    'spec1_unit' => $descInfo->spec1_unit ?? '',
    'spec1_desc' => $descInfo->spec1_desc ?? '',
    'spec2_icon' => $descInfo->spec2_icon ?? 'bi bi-wind',
    'spec2_badge' => $descInfo->spec2_badge ?? 'VELOCITY',
    'spec2_value' => $descInfo->spec2_value ?? '',
    'spec2_unit' => $descInfo->spec2_unit ?? '',
    'spec2_desc' => $descInfo->spec2_desc ?? '',
    'spec3_icon' => $descInfo->spec3_icon ?? 'bi bi-battery-charging',
    'spec3_badge' => $descInfo->spec3_badge ?? 'ENDURANCE',
    'spec3_value' => $descInfo->spec3_value ?? '',
    'spec3_unit' => $descInfo->spec3_unit ?? '',
    'spec3_desc' => $descInfo->spec3_desc ?? '',
    'spec4_icon' => $descInfo->spec4_icon ?? 'bi bi-box-seam',
    'spec4_badge' => $descInfo->spec4_badge ?? 'MASS',
    'spec4_value' => $descInfo->spec4_value ?? '',
    'spec4_unit' => $descInfo->spec4_unit ?? '',
    'spec4_desc' => $descInfo->spec4_desc ?? '',

    'features_badge' => $descInfo->features_badge ?? '',
    'features_title' => $descInfo->features_title ?? '',
    'features_description' => $descInfo->features_description ?? '',
    'feature1_icon' => $descInfo->feature1_icon ?? 'bi bi-shield-lock',
    'feature1_title' => $descInfo->feature1_title ?? '',
    'feature1_desc' => $descInfo->feature1_desc ?? '',
    'feature2_icon' => $descInfo->feature2_icon ?? 'bi bi-lightbulb',
    'feature2_title' => $descInfo->feature2_title ?? '',
    'feature2_desc' => $descInfo->feature2_desc ?? '',
    'feature3_icon' => $descInfo->feature3_icon ?? 'bi bi-funnel',
    'feature3_title' => $descInfo->feature3_title ?? '',
    'feature3_desc' => $descInfo->feature3_desc ?? '',

    'applications_title' => $descInfo->applications_title ?? '',
    'applications_description' => $descInfo->applications_description ?? '',

    'technology_badge' => $descInfo->technology_badge ?? '',
    'technology_title' => $descInfo->technology_title ?? '',
    'technology_description' => $descInfo->technology_description ?? '',
    'technology_card_title' => $descInfo->technology_card_title ?? '',
    'technology_card_description' => $descInfo->technology_card_description ?? '',
    'tech_feature1_title' => $descInfo->tech_feature1_title ?? '',
    'tech_feature1_desc' => $descInfo->tech_feature1_desc ?? '',
    'tech_feature2_title' => $descInfo->tech_feature2_title ?? '',
    'tech_feature2_desc' => $descInfo->tech_feature2_desc ?? '',
    'tech_feature3_title' => $descInfo->tech_feature3_title ?? '',
    'tech_feature3_desc' => $descInfo->tech_feature3_desc ?? '',

    'overview_title' => ($p->overview ? $p->overview->title : '') ?? '',
    'overview_description' => ($p->overview ? $p->overview->description : '') ?? '',
    'overview_feature1_icon' => ($p->overview ? $p->overview->feature1_icon : '') ?: 'bi bi-shield-check',
    'overview_feature1_title' => ($p->overview ? $p->overview->feature1_title : '') ?? '',
    'overview_feature1_desc' => ($p->overview ? $p->overview->feature1_desc : '') ?? '',
    'overview_feature2_icon' => ($p->overview ? $p->overview->feature2_icon : '') ?: 'bi bi-buildings',
    'overview_feature2_title' => ($p->overview ? $p->overview->feature2_title : '') ?? '',
    'overview_feature2_desc' => ($p->overview ? $p->overview->feature2_desc : '') ?? '',

    'description' => $descInfo->description ?? '',
    'tag' => $descInfo->tag ?? '',
    'meta_title' => $descInfo->meta_title ?? '',
    'meta_description' => $descInfo->meta_description ?? '',
    'meta_keyword' => $descInfo->meta_keyword ?? '',
    'video' => $descInfo->video ?? '',

    'special_price' => '',
    'special_start_date' => '',
    'special_end_date' => '',
    'product_free_delivery' => 0,

    'category_ids' => [1],
    'related_ids' => [],
    'bought_together_ids' => [],
    'options' => [],
    'filter_options' => [],
    'attributes' => [],
    'faqs' => [],
    'applications' => []
];

// Replicate FormData building in UpdateProduct.vue
$postData = [];
foreach ($form as $key => $val) {
    if (in_array($key, ['options', 'filter_options', 'attributes', 'category_ids', 'related_ids', 'bought_together_ids'])) {
        $postData[$key] = json_encode($val);
    } elseif (in_array($key, ['faqs', 'applications'])) {
        // Not appended if empty
    } else {
        if ($val !== null && $val !== '') {
            $postData[$key] = (string)$val;
        }
    }
}
$postData['landing_enabled'] = '1';
$postData['landing_hero_tag'] = 'Test Tag';
$postData['landing_hero_title'] = 'Test Title';
$postData['landing_hero_description'] = 'Test Desc';

$request = Request::create('/api/products/3', 'POST', $postData);

try {
    $res = $controller->update($request, 3);
    $data = $res->getData();
    if (isset($data->success) && $data->success) {
        echo "SUCCESS: " . $data->message . PHP_EOL;
    } else {
        echo "FAIL RESPONSE: " . json_encode($data, JSON_PRETTY_PRINT) . PHP_EOL;
    }
} catch (\Throwable $e) {
    echo "THROWN: " . $e->getMessage() . PHP_EOL;
}
