<?php
require_once __DIR__ . '/includes/functions.php';
$base = '';
$page_title = t('search_page_title');

$q = trim($_GET['q'] ?? '');
$results = [];

// Correspondance page_slug -> fichier public + titre par défaut
$page_files = [
    'home'                 => ['file' => 'index.php',      'label' => 'Accueil'],
    'about'                => ['file' => 'about.php',      'label' => 'À propos'],
    'services'             => ['file' => 'services.php',   'label' => 'Services'],
    'service_maintenance'  => ['file' => 'service-maintenance-informatique.php', 'label' => 'Maintenance Informatique'],
    'service_reseaux'      => ['file' => 'service-reseaux-informatiques.php',    'label' => 'Réseaux Informatiques'],
    'service_electricite'  => ['file' => 'service-electricite-batiment.php',     'label' => 'Électricité Bâtiment'],
    'service_electronique' => ['file' => 'service-electronique.php',            'label' => 'Électronique'],
    'formations'           => ['file' => 'formations.php', 'label' => 'Formations'],
    'vendre'               => ['file' => 'vendre.php',     'label' => 'Vendre'],
    'contact'              => ['file' => 'contact.php',    'label' => 'Contact'],
];

if ($q !== '') {
    // Recherche dans le contenu des pages
    $stmt = $pdo->prepare("SELECT * FROM page_content WHERE heading LIKE ? OR content LIKE ? ORDER BY page_slug");
    $like = '%' . $q . '%';
    $stmt->execute([$like, $like]);
    foreach ($stmt->fetchAll() as $row) {
        if (!isset($page_files[$row['page_slug']])) continue;
        $results[] = [
            'type'    => 'page',
            'title'   => $row['heading'] ?: $page_files[$row['page_slug']]['label'],
            'excerpt' => mb_strimwidth(strip_tags($row['content']), 0, 160, '…'),
            'url'     => $page_files[$row['page_slug']]['file'],
        ];
    }

    // Recherche dans les produits (page Vendre)
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?");
    $stmt->execute([$like, $like]);
    foreach ($stmt->fetchAll() as $row) {
        $results[] = [
            'type'    => 'product',
            'title'   => $row['name'],
            'excerpt' => mb_strimwidth(strip_tags($row['description']), 0, 160, '…'),
            'url'     => 'vendre.php',
        ];
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="block">
    <div class="container">
        <h2><?= t('search_page_title') ?></h2>
        <?php if ($q !== ''): ?>
            <p style="color:#666;margin-bottom:20px;"><?= t('search_results_for') ?> « <?= clean($q) ?> » — <?= count($results) ?></p>
        <?php endif; ?>

        <?php if ($q !== '' && empty($results)): ?>
            <p><?= t('search_no_results') ?></p>
        <?php elseif (!empty($results)): ?>
            <div class="search-results">
                <?php foreach ($results as $r): ?>
                    <a href="<?= clean($r['url']) ?>" class="search-result-item">
                        <h3><?= clean($r['title']) ?></h3>
                        <p><?= clean($r['excerpt']) ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
