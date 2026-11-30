<?php require_once dirname(__DIR__, 2) . '/farm-location.php'; ?>
<div class="col-12"><h2 class="h5 mt-3">Farm location (farmers only)</h2><p class="small text-muted">Farm name, community and parish appear on listings. The detailed address is private.</p></div>
<?php foreach (['farm_name'=>'Farm/business name (optional)','community'=>'Community or town','farm_address'=>'Farm address (optional, private)'] as $field=>$label): ?>
<div class="col-12"><label class="form-label mt-2" for="<?= e($field) ?>"><?= e($label) ?></label><input class="form-control" id="<?= e($field) ?>" name="<?= e($field) ?>" maxlength="<?= ['farm_name'=>150,'community'=>100,'farm_address'=>255][$field] ?>" value="<?= e($_POST[$field] ?? $account[$field] ?? '') ?>"></div>
<?php endforeach; ?>
<div class="col-12"><label class="form-label mt-2" for="parish">Parish</label><select class="form-select" name="parish" id="parish"><option value="">Choose parish</option><?php foreach (jamaicanParishes() as $item): ?><option value="<?= e($item) ?>" <?= ($_POST['parish'] ?? $account['parish'] ?? '') === $item ? 'selected' : '' ?>><?= e($item) ?></option><?php endforeach; ?></select></div>
