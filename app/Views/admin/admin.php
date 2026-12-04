<?php // Render the admin page using the existing Bootstrap layout. ?>
<section class="page-banner"><div class="container"><span class="eyebrow">MARKETPLACE MANAGEMENT</span><h1>Admin Dashboard</h1><p>Review listings and remove inappropriate products.</p></div></section>
<section class="section-space"><div class="container">
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="stat-card"><span>Registered Users</span><strong><?= $usersCount ?></strong></div></div>
<div class="col-md-4"><div class="stat-card"><span>All Listings</span><strong><?= $productsCount ?></strong></div></div>
<div class="col-md-4"><div class="stat-card"><span>Available Listings</span><strong><?= $availableCount ?></strong></div></div>
</div>
<h2 class="h4">Pending farmer approvals</h2>
<?php foreach ($accounts as $a): if ($a['role'] !== 'farmer' || $a['approval_status'] !== 'pending') continue; ?>
<form method="post" class="border rounded p-3 mb-2"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><strong><?= e($a['full_name']) ?></strong> · <?= e($a['email']) ?> <a href="/admin-user.php?id=<?= (int)$a['id'] ?>">Review profile</a> <button class="btn btn-success btn-sm" name="decision" value="approved">Approve</button> <button class="btn btn-outline-danger btn-sm" name="decision" value="rejected">Reject</button></form>
<?php endforeach; ?>
<p><a href="/orders.php" class="btn btn-outline-success">View all orders</a> <a class="btn btn-outline-success" href="/profile.php">My Profile</a></p>
<h2 class="h4 mb-3">Manage users</h2>
<p>Farmers: <?= count(array_filter($accounts, fn($a) => $a['role'] === 'farmer')) ?> | Buyers: <?= count(array_filter($accounts, fn($a) => $a['role'] === 'buyer')) ?></p>
<div class="table-responsive"><table class="table bg-white"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Manage</th></tr></thead><tbody>
<?php foreach ($accounts as $account): ?>
<tr><td><?= e($account['full_name']) ?></td><td><?= e($account['email']) ?></td><td><?= e($account['role']) ?></td><td><?= $account['is_active'] ? 'Active' : 'Suspended' ?> · <?= e($account['approval_status']) ?></td><td>
<?php if ($account['role'] !== 'admin'): ?><a href="/admin-user.php?id=<?= (int)$account['id'] ?>" class="btn btn-sm btn-outline-success">Manage account</a><?php endif; ?>
</td></tr><?php endforeach; ?></tbody></table></div>
<h2 class="h4 mb-3">All Product Listings</h2>
<div class="table-responsive"><table class="table table-hover bg-white align-middle">
<thead><tr><th>Product</th><th>Farmer</th><th>Category</th><th>Price</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach ($products as $product): ?>
<tr><td><a href="/product.php?id=<?= (int)$product['id'] ?>"><?= e($product['name']) ?></a></td>
<td><?= e($product['farmer']) ?></td><td><?= e($product['category']) ?></td>
<td><?= priceJmd($product['price']) ?></td><td><?= e($product['status']) ?></td>
<td><a class="btn btn-sm btn-outline-success mb-1" href="/edit-product.php?id=<?= (int)$product['id'] ?>">Edit</a><form method="post" action="/admin-delete-product.php" onsubmit="return confirm('Remove this listing permanently?')">
<input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
<button class="btn btn-sm btn-outline-danger" type="submit">Remove</button></form></td></tr>
<?php endforeach; ?>
<?php if (!$products): ?><tr><td colspan="6" class="text-center py-4">No listings yet.</td></tr><?php endif; ?>
</tbody></table></div>
<p class="text-muted small">Showing all listings. Admin access is assigned manually; visitors cannot register as admins.</p>
</div></section>
