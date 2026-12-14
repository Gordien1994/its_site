<?php
require_once __DIR__ . '/includes/functions.php';
$base = '';
$page_title = t('nav_services');

$sections = get_content_all($pdo, 'services');
$image = get_page_image($pdo, 'services');

$service_pages = [
    ['slug' => 'service_maintenance',  'file' => 'service-maintenance-informatique.php', 'title' => 'Maintenance Informatique'],
    ['slug' => 'service_reseaux',      'file' => 'service-reseaux-informatiques.php',     'title' => 'Réseaux Informatiques'],
    ['slug' => 'service_electricite',  'file' => 'service-electricite-batiment.php',      'title' => 'Électricité Bâtiment'],
    ['slug' => 'service_electronique', 'file' => 'service-electronique.php',              'title' => 'Électronique'],
];

foreach ($service_pages as &$sp) {
    $intro = get_content($pdo, $sp['slug'], 'intro');
    if (!empty($intro['heading'])) $sp['title'] = $intro['heading'];
    $sp['teaser'] = $intro['content'] ?? '';
}
unset($sp);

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

<section class="block alt-bg">
    <div class="container">
        <div class="products-grid">
            <?php foreach ($service_pages as $sp): ?>
                <a href="<?= $sp['file'] ?>" class="product-card service-card">
                    <div class="product-body">
                        <div class="service-arrow" aria-hidden="true">&rsaquo;</div>
                        <h3><?= clean($sp['title']) ?></h3>
                        <p><?= clean($sp['teaser']) ?></p>
                        <span class="service-link"><?= t('service_learn_more') ?> &rarr;</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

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

<?php include __DIR__ . '/includes/footer.php'; ?>
