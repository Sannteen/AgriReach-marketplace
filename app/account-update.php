<?php
// Shared validation; only the profile owner can change their password.
require_once __DIR__ . '/farm-location.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $hash = null;
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = 'Enter a valid name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors[] = 'Enter a valid email.';
    if (strlen($phone) > 20) $errors[] = 'Phone number is too long.';
    if (!$isAdminEdit) {
        if (!password_verify((string)($_POST['current_password'] ?? ''), $account['password_hash'])) $errors[] = 'Current password is incorrect.';
        $password = (string)($_POST['new_password'] ?? '');
        if ($password !== '') {
            if (strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0") || $password !== ($_POST['confirm_password'] ?? '')) $errors[] = 'New passwords must match and contain 8–72 bytes.';
            else $hash = password_hash($password, PASSWORD_DEFAULT);
        }
    }
    $location = farmLocation($account['role'], $phone, $errors);
    if (!$errors) {
        try {
            db()->beginTransaction();
            UserModel::updateProfile((int)$account['id'], $name, $email, $phone, $hash, $location);
            if ($isAdminEdit) UserModel::setActive((int)$account['id'], isset($_POST['is_active']) ? 1 : 0);
            db()->commit();
            if (!$isAdminEdit) session_regenerate_id(true);
            flash('Account updated successfully.');
            header('Location: ' . ($isAdminEdit ? '/admin-user.php?id=' . (int)$account['id'] : '/profile.php')); exit;
        } catch (PDOException $ex) {
            if (db()->inTransaction()) db()->rollBack();
            $errors[] = $ex->getCode() === '23000' ? 'Email already in use.' : 'Unable to save account.';
        }
    }
}
