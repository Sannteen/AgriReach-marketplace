<?php
require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/Core/view.php';
require_once dirname(__DIR__) . '/Models/Product.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$farmer = $id ? ProductModel::publicFarmer($id) : false;
$activePage = 'marketplace';
if (!$farmer) {
    http_response_code(404);
    $pageTitle = 'Farmer Not Found';
    $products = [];
} else {
    $pageTitle = $farmer['farm_name'] ?: $farmer['full_name'];
    $products = ProductModel::publicFarmerProducts($id);
}
renderView('products/farmer', get_defined_vars());
