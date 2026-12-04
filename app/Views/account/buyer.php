<?php
require_once dirname(__DIR__, 2).'/Models/Order.php';
$unread = array_sum(OrderModel::unreadCounts($user));
?>
<section class="section-space"><div class="container"><h1>Buyer Dashboard</h1><p>Welcome, <?= e($user['full_name']) ?>.</p><a class="btn btn-success" href="/marketplace.php">Browse produce</a> <a class="btn btn-outline-success" href="/profile.php">My Profile</a> <a class="btn btn-outline-success" href="/cart.php">My Cart (<?= (int)array_sum($_SESSION['cart'] ?? []) ?>)</a> <a class="btn btn-outline-success" href="/orders.php">My Orders <?php if ($unread): ?><span class="badge bg-danger" aria-label="<?= (int)$unread ?> unread messages"><?= (int)$unread ?></span><?php endif; ?></a></div></section>