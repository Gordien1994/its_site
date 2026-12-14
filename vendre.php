<?php
require_once __DIR__ . '/includes/functions.php';
$base = '';
$page_title = t('nav_vendre');

$intro = get_content($pdo, 'vendre', 'intro');
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="block">
    <div class="container">
        <h2><?= clean($intro['heading']) ?></h2>
        <p><?= render_content($intro['content']) ?></p>

        <?php if (!empty($products)): ?>
            <p class="hint" style="margin-bottom:10px;"><?= t('vendre_order_hint') ?></p>
        <?php endif; ?>

        <?php if (empty($products)): ?>
            <p style="margin-top:20px;color:#666;"><?= t('vendre_empty') ?></p>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $p): ?>
                    <div class="product-card">
                        <?php if (!empty($p['image_path'])): ?>
                            <img src="assets/uploads/<?= clean($p['image_path']) ?>" alt="<?= clean($p['name']) ?>">
                        <?php endif; ?>
                        <div class="product-body">
                            <h3><?= clean($p['name']) ?></h3>
                            <?php if (!empty($p['price'])): ?><div class="price"><?= clean($p['price']) ?></div><?php endif; ?>
                            <p><?= render_content($p['description']) ?></p>
                            <a href="contact.php?message=<?= urlencode(t('vendre_order_message') . ' ' . $p['name']) ?>" class="btn" style="text-align:center;margin-top:auto;"><?= t('vendre_order_btn') ?></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
