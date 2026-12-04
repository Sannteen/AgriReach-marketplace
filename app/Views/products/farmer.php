<?php /** @var array|false $farmer */ /** @var array $products */ ?>
<section class="page-banner"><div class="container">
    <span class="eyebrow">AGRIREACH FARMERS</span>
    <h1><?= e($pageTitle) ?></h1>
    <?php if ($farmer): ?>
        <p><?= e($farmer['full_name']) ?> · Approved farmer</p>
        <p><?= e(implode(', ', array_filter([$farmer['community'], $farmer['parish']]))) ?></p>
    <?php else: ?><p>This farmer is not currently available.</p><?php endif; ?>
</div></section>
<section class="section-space"><div class="container">
    <a class="text-success" href="/marketplace.php">← Back to Marketplace</a>
    <?php if ($farmer): ?>
        <h2 class="h4 my-4">Available produce (<?= count($products) ?>)</h2>
        <?php if ($products): ?><div class="row g-4">
            <?php foreach ($products as $product): include dirname(__DIR__) . '/components/product-card.php'; endforeach; ?>
        </div><?php else: ?><div class="empty-state"><h3>No produce available</h3><p>Check back for new listings.</p></div><?php endif; ?>
    <?php endif; ?>
</div></section>
