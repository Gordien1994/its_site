<?php
require_once __DIR__ . '/includes/functions.php';
$base = '';

$sections = get_content_all($pdo, 'service_electronique');
$image = get_page_image($pdo, 'service_electronique');
$page_title = $sections[0]['heading'] ?? t('nav_services');

include __DIR__ . '/includes/header.php';
?>

<section class="block">
    <div class="container">
        <p><a href="services.php">&larr; <?= t('service_back') ?></a></p>

        <?php foreach ($sections as $i => $section): ?>
            <?php if (!empty($section['heading'])): ?><h2><?= clean($section['heading']) ?></h2><?php endif; ?>
            <p style="white-space:pre-line;"><?= render_content($section['content']) ?></p>
        <?php endforeach; ?>

        <?php if ($image): ?>
            <div class="page-image-block" style="margin-top:30px;">
                <img src="assets/uploads/<?= clean($image['image_path']) ?>" alt="<?= clean($image['title']) ?>">
                <?php if (!empty($image['title'])): ?><h3><?= clean($image['title']) ?></h3><?php endif; ?>
                <?php if (!empty($image['text'])): ?><p><?= render_content($image['text']) ?></p><?php endif; ?>
            </div>
        <?php endif; ?>

        <p style="margin-top:30px;"><a href="services.php">&larr; <?= t('service_back') ?></a></p>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
