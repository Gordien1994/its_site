<?php
require_once __DIR__ . '/includes/functions.php';
$base = '';
$page_title = t('nav_formations');

$sections = get_content_all($pdo, 'formations');
$image = get_page_image($pdo, 'formations');

include __DIR__ . '/includes/header.php';
?>

<?php foreach ($sections as $i => $section): ?>
<section class="block <?= $i % 2 === 1 ? 'alt-bg' : '' ?>">
    <div class="container">
        <?php if (!empty($section['heading'])): ?><h2><?= clean($section['heading']) ?></h2><?php endif; ?>
        <p><?= render_content($section['content']) ?></p>
    </div>
</section>
<?php endforeach; ?>

<?php if ($image): ?>
<section class="block">
    <div class="container">
        <div class="page-image-block">
            <img src="assets/uploads/<?= clean($image['image_path']) ?>" alt="<?= clean($image['title']) ?>">
            <?php if (!empty($image['title'])): ?><h3><?= clean($image['title']) ?></h3><?php endif; ?>
            <?php if (!empty($image['text'])): ?><p><?= render_content($image['text']) ?></p><?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<div class="formation-cta">
    <a href="formations-inscription.php" class="btn"><?= t('formations_cta') ?></a>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
