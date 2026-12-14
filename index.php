<?php
require_once __DIR__ . '/includes/functions.php';
$base = '';
$page_title = 'Accueil';

$hero_title = get_content($pdo, 'home', 'hero_title');
$hero_text  = get_content($pdo, 'home', 'hero_text');
$sections   = get_content_all($pdo, 'home', ['hero_title', 'hero_text']);
$image      = get_page_image($pdo, 'home');
$testimonials = get_testimonials($pdo);

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <h1><?= render_content($hero_title['content']) ?></h1>
</section>

<?php foreach ($sections as $i => $section): ?>
<section class="block <?= $i % 2 === 0 ? 'alt-bg' : '' ?>">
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

<?php if (!empty($testimonials)): ?>
<section class="block alt-bg">
    <div class="container">
        <h2><?= t('testimonials_heading') ?></h2>
        <div class="testimonials-grid">
            <?php foreach ($testimonials as $tm): ?>
                <div class="testimonial-card">
                    <p class="testimonial-text">« <?= clean($tm['testimonial_text']) ?> »</p>
                    <div class="testimonial-author">
                        <?php if (!empty($tm['photo_path'])): ?>
                            <img src="assets/uploads/<?= clean($tm['photo_path']) ?>" alt="<?= clean($tm['client_name']) ?>" class="testimonial-photo">
                        <?php else: ?>
                            <div class="testimonial-photo-placeholder"><?= clean(mb_substr($tm['client_name'], 0, 1)) ?></div>
                        <?php endif; ?>
                        <div>
                            <strong><?= clean($tm['client_name']) ?></strong>
                            <?php if (!empty($tm['client_role'])): ?><span><?= clean($tm['client_role']) ?></span><?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
