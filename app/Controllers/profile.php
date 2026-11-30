<?php
require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/Core/view.php';
require_once dirname(__DIR__) . '/Models/User.php';
$user = requireLogin();
$account = UserModel::byId((int)$user['id']);
$isAdminEdit = false;
require dirname(__DIR__) . '/account-update.php';
$pageTitle = 'My Profile';
renderView('account/profile', get_defined_vars());
