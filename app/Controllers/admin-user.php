<?php
require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/Core/view.php';
require_once dirname(__DIR__) . '/Models/User.php';
require_once dirname(__DIR__) . '/Models/Product.php';
$user = requireLogin();
if ($user['role'] !== 'admin') { http_response_code(403); exit('Administrator access required.'); }
$account = UserModel::byId(filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0);
if (!$account || $account['role'] === 'admin') { http_response_code(404); exit('Account not available.'); }
$isAdminEdit = true;
// Separate actions allow password resets even when older farmer profiles are incomplete.
$action = $_POST['action'] ?? 'profile';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action !== 'profile') {
    checkCsrf();
    $errors = [];
    if ($action === 'reset_password') {
        $password = $_POST['new_password'] ?? '';
        if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0") || $password !== ($_POST['confirm_password'] ?? null)) {
            $errors[] = 'Enter matching passwords of 8–72 bytes.';
        } elseif (UserModel::resetPassword((int)$account['id'], password_hash($password, PASSWORD_DEFAULT))) {
            flash('Password reset successfully.');
            header('Location: /admin-user.php?id=' . (int)$account['id']); exit;
        } else { $errors[] = 'Account cannot be deleted if it has order history. Suspend it instead.'; }
    } elseif ($action === 'delete_account') {
        if (($_POST['confirm_delete'] ?? '') !== 'DELETE') {
            $errors[] = 'Type DELETE to confirm permanent removal.';
        } elseif (UserModel::deleteAccount((int)$account['id'])) {
            // MySQL cascades listing deletion. Keep image files for manual cleanup on the host.
            flash('User and associated listings deleted.');
            header('Location: /admin.php'); exit;
        } else { $errors[] = 'Account cannot be deleted if it has order history. Suspend it instead.'; }
    } else { http_response_code(400); exit('Invalid action.'); }
} else {
    require dirname(__DIR__) . '/account-update.php';
}
$products = ProductModel::farmerProducts((int)$account['id']);
$pageTitle = 'Manage User';
renderView('account/profile', get_defined_vars());
