<!DOCTYPE html>
<html lang="<?= $GLOBALS['__lang'] ?? 'fr' ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? clean($page_title) . ' | ITS' : 'ITS' ?></title>
<link rel="stylesheet" href="<?= $base ?? '' ?>assets/css/style.css?v=15">
<link rel="icon" type="image/png" href="<?= $base ?? '' ?>assets/favicon.png?v=1">
<link rel="shortcut icon" href="<?= $base ?? '' ?>favicon.ico?v=1">
</head>
<body>

<?php
$__ticker = get_setting($pdo, 'ticker_text', 'Excellence • Innovation • Confiance — ITS (Intelligent Technology Solution) — 📍 Bujumbura, Burundi');
if (!empty(trim($__ticker))):
?>
<div class="ticker-bar">
    <div class="ticker-track">
        <span class="ticker-item"><?= clean($__ticker) ?></span>
        <span class="ticker-item"><?= clean($__ticker) ?></span>
    </div>
</div>
<?php endif; ?>

<header class="site-header">
    <div class="header-topbar">
        <div class="container topbar-inner">
            <form action="<?= $base ?? '' ?>search.php" method="GET" class="site-search-form">
                <input type="text" name="q" placeholder="<?= clean(t('search_placeholder')) ?>" value="<?= clean($_GET['q'] ?? '') ?>" aria-label="<?= clean(t('search_placeholder')) ?>">
                <button type="submit" aria-label="<?= clean(t('search_placeholder')) ?>">🔍</button>
            </form>
            <div class="lang-dropdown" id="langDropdown">
                <button type="button" class="lang-dropdown-trigger" id="langCaret" aria-expanded="false">
                    <?= flag_svg($GLOBALS['__lang'] ?? 'fr') ?> <?= ($GLOBALS['__lang'] ?? 'fr') === 'en' ? 'EN' : 'FR' ?> <span class="lang-caret">▾</span>
                </button>
                <div class="lang-dropdown-menu">
                    <a href="<?= lang_url('fr') ?>" class="<?= ($GLOBALS['__lang'] ?? 'fr') === 'fr' ? 'active' : '' ?>"><?= flag_svg('fr') ?> Français</a>
                    <a href="<?= lang_url('en') ?>" class="<?= ($GLOBALS['__lang'] ?? 'fr') === 'en' ? 'active' : '' ?>"><?= flag_svg('en') ?> English</a>
                </div>
            </div>
        </div>
    </div>
    <div class="container header-inner">
        <a href="<?= $base ?? '' ?>index.php" class="logo-area">
            <?php $__logo = get_setting($pdo, 'logo_path', ''); ?>
            <?php if (!empty($__logo)): ?>
                <img src="<?= $base ?? '' ?>assets/uploads/<?= clean($__logo) ?>" alt="Logo ITS" class="site-logo-img">
            <?php else: ?>
                <span class="logo">ITS</span>
            <?php endif; ?>
        </a>

        <nav class="main-nav" id="mainNav">
            <a href="<?= $base ?? '' ?>index.php"><?= t('nav_home') ?></a>
            <a href="<?= $base ?? '' ?>about.php"><?= t('nav_about') ?></a>

            <div class="nav-dropdown" id="servicesDropdown">
                <span class="nav-dropdown-trigger">
                    <a href="<?= $base ?? '' ?>services.php"><?= t('nav_services') ?></a>
                    <button type="button" class="dropdown-caret" id="servicesCaret" aria-label="Sous-menu Services" aria-expanded="false">▾</button>
                </span>
                <div class="dropdown-menu">
                    <?php
                        $__service_links = [
                            'service_maintenance'  => ['file' => 'service-maintenance-informatique.php', 'default' => 'Maintenance Informatique'],
                            'service_reseaux'      => ['file' => 'service-reseaux-informatiques.php',     'default' => 'Réseaux Informatiques'],
                            'service_electricite'  => ['file' => 'service-electricite-batiment.php',      'default' => 'Électricité Bâtiment'],
                            'service_electronique' => ['file' => 'service-electronique.php',              'default' => 'Électronique'],
                        ];
                        foreach ($__service_links as $__slug => $__sl):
                            $__intro = get_content($pdo, $__slug, 'intro');
                            $__label = !empty($__intro['heading']) ? $__intro['heading'] : $__sl['default'];
                    ?>
                        <a href="<?= $base ?? '' ?><?= $__sl['file'] ?>"><?= clean($__label) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <a href="<?= $base ?? '' ?>formations.php"><?= t('nav_formations') ?></a>
            <a href="<?= $base ?? '' ?>vendre.php"><?= t('nav_vendre') ?></a>
            <a href="<?= $base ?? '' ?>contact.php"><?= t('nav_contact') ?></a>
        </nav>

        <button type="button" class="hamburger-btn" id="hamburgerBtn" aria-label="Menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
<main>
