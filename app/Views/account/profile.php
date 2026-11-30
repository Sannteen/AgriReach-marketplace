<section class="section-space"><div class="container" style="max-width:850px">
<?php if ($isAdminEdit): ?><a href="/admin.php">Back to administration</a><?php endif; ?>
<h1><?= e($pageTitle) ?></h1><p>Account type: <?= e(ucfirst($account['role'])) ?></p>
<?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" class="bg-white rounded p-4 shadow-sm">
<input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<?php foreach (['full_name'=>'Full name','email'=>'Email','phone'=>'Phone'] as $key=>$label): ?>
<label class="form-label mt-2" for="<?= e($key) ?>"><?= e($label) ?></label><input class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" type="<?= $key === 'email' ? 'email' : 'text' ?>" value="<?= e($_POST[$key] ?? $account[$key]) ?>" <?= $key !== 'phone' ? 'required' : '' ?>>
<?php endforeach; ?>
<?php if ($account['role'] === 'farmer') include dirname(__DIR__) . '/components/farm-fields.php'; ?>
<?php if ($isAdminEdit): ?>
<label class="mt-3"><input type="checkbox" name="is_active" value="1" <?= $account['is_active'] ? 'checked' : '' ?>> Active account</label>
<?php else: ?>
<?php foreach (['current_password'=>'Current password (required to save)','new_password'=>'New password (optional)','confirm_password'=>'Confirm new password'] as $key=>$label): ?>
<label class="form-label mt-2" for="<?= e($key) ?>"><?= e($label) ?></label><input class="form-control" type="password" id="<?= e($key) ?>" name="<?= e($key) ?>" autocomplete="<?= $key === 'current_password' ? 'current-password' : 'new-password' ?>" <?= $key === 'current_password' ? 'required' : '' ?>>
<?php endforeach; endif; ?>
<div><button class="btn btn-success mt-3">Save changes</button></div></form>
<?php if ($isAdminEdit && $account['role'] === 'farmer'): ?><h2 class="h4 mt-4">Farmer dashboard: <?= count($products) ?> listings</h2><table class="table"><thead><tr><th>Product</th><th>Status</th><th>Action</th></tr></thead><tbody><?php foreach ($products as $product): ?><tr><td><?= e($product['name']) ?></td><td><?= e($product['status']) ?></td><td><a href="/edit-product.php?id=<?= (int)$product['id'] ?>">Edit</a></td></tr><?php endforeach; ?></tbody></table><?php endif; ?>
<?php if ($isAdminEdit): ?>
<h2 class="h4 mt-4">Reset password</h2>
<form method="post" class="bg-white rounded p-4 shadow-sm">
<input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="reset_password">
<label for="reset_password" class="form-label">New password</label>
<input id="reset_password" name="new_password" type="password" class="form-control" minlength="8" maxlength="72" autocomplete="new-password" required>
<label for="reset_confirm" class="form-label mt-2">Confirm new password</label>
<input id="reset_confirm" name="confirm_password" type="password" class="form-control" minlength="8" maxlength="72" autocomplete="new-password" required>
<button class="btn btn-success mt-3">Reset password</button>
</form>
<h2 class="h4 mt-4 text-danger">Delete account</h2>
<form method="post" class="border border-danger rounded p-4" onsubmit="return confirm('Permanently delete this account and all its listings?')">
<input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="delete_account">
<p>This permanently deletes the account and all associated product listings. This cannot be undone.</p>
<label for="confirm_delete" class="form-label">Type DELETE to confirm</label>
<input id="confirm_delete" name="confirm_delete" class="form-control" required autocomplete="off" pattern="DELETE">
<button class="btn btn-danger mt-3">Delete account</button>
</form>
<?php endif; ?>
</div></section>