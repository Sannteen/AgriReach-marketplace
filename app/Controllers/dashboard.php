<?php
// Only a logged-in farmer can view this dashboard.
require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/Core/view.php';
require_once dirname(__DIR__) . '/Models/Product.php';
$user = requireLogin();
if ($user['role'] === 'admin') { header('Location: /admin.php'); exit; }
if ($user['role'] === 'buyer') { $pageTitle = 'Buyer Dashboard'; renderView('account/buyer', get_defined_vars()); return; }
if ($user['approval_status'] !== 'approved') { $pageTitle = 'Farmer Application'; renderView('account/pending', get_defined_vars()); return; }
// Count this farmer's products to show real dashboard statistics.
$counts = ProductModel::farmerStats((int)$user['id']);
$products = ProductModel::farmerProducts((int)$user['id']);
$pageTitle = 'Farmer Dashboard'; $activePage = 'dashboard'; 


// Render the Bootstrap view after processing this request.
renderView('products/dashboard', get_defined_vars());
