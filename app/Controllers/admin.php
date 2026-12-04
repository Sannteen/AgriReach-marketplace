<?php
// Restrict the administration dashboard to existing admin accounts.
require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/Core/view.php';
require_once dirname(__DIR__) . '/Models/Product.php';
require_once dirname(__DIR__) . '/Models/User.php';
$user = requireLogin();
if ($user['role'] !== 'admin') { http_response_code(403); exit('Administrator access required.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $decision = $_POST['decision'] ?? '';
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id || !in_array($decision, ['approved','rejected'], true)) { http_response_code(400); exit('Invalid decision.'); }
    db()->prepare("UPDATE users SET approval_status=? WHERE id=? AND role='farmer' AND approval_status='pending'")->execute([$decision,$id]);
    flash('Application decision saved.'); header('Location: /admin.php'); exit;
}
// Count users and listings to provide an overview of the marketplace.
$usersCount = UserModel::countAll();
$accounts = UserModel::all();
$adminCounts = ProductModel::adminCounts();
$productsCount = $adminCounts['products'];
$availableCount = $adminCounts['available'];
$products = ProductModel::adminRecent();
$pageTitle = 'Admin Dashboard';
$activePage = 'admin';



// Render the Bootstrap view after processing this request.
renderView('admin/admin', get_defined_vars());
