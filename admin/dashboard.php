<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$active = 'dashboard';

$msgCount = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$unreadCount = $pdo->query("SELECT COUNT(*) FROM messages WHERE is_read = 0")->fetchColumn();
$sectionsCount = $pdo->query("SELECT COUNT(*) FROM page_content")->fetchColumn();
$regCount = $pdo->query("SELECT COUNT(*) FROM registrations")->fetchColumn();
$pendingRegCount = $pdo->query("SELECT COUNT(*) FROM registrations WHERE status = 'en_attente'")->fetchColumn();
$productsCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tableau de bord | Admin ITS</title>
<link rel="stylesheet" href="../assets/css/style.css?v=15">
<link rel="icon" type="image/png" href="../assets/favicon.png?v=1">
<link rel="shortcut icon" href="../favicon.ico?v=1">
</head>
<body class="admin-body">

<div class="admin-topbar">
    <strong>Admin ITS</strong>
    <div>
        Connecté en tant que <?= htmlspecialchars($_SESSION['admin_username']) ?> —
        <a href="logout.php">Déconnexion</a>
    </div>
</div>

<div class="admin-wrap">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <div class="admin-content">
        <h1>Tableau de bord</h1>
        <p>Bienvenue dans l'espace d'administration du site ITS.</p>

        <div class="admin-card">
            <strong>Sections de contenu modifiables :</strong> <?= (int)$sectionsCount ?><br>
            <strong>Messages reçus :</strong> <?= (int)$msgCount ?> (<?= (int)$unreadCount ?> non lus)<br>
            <strong>Inscriptions formations :</strong> <?= (int)$regCount ?> (<?= (int)$pendingRegCount ?> en attente)<br>
            <strong>Produits publiés (Vendre) :</strong> <?= (int)$productsCount ?>
        </div>

        <div class="admin-card">
            <h3>Accès rapide</h3>
            <a class="btn" href="edit.php?page=home">Modifier la page Accueil</a>
            <a class="btn" href="edit.php?page=about">Modifier À propos</a>
            <a class="btn" href="edit.php?page=services">Modifier Services</a>
            <a class="btn" href="edit.php?page=formations">Modifier Formations</a>
            <a class="btn" href="edit.php?page=vendre">Modifier Vendre</a>
            <a class="btn" href="edit.php?page=contact">Modifier Contact</a>
            <a class="btn" href="products.php">Gérer les produits</a>
            <a class="btn" href="messages.php">Voir les messages</a>
            <a class="btn" href="registrations.php">Voir les inscriptions</a>
            <a class="btn" href="settings.php">Réglages (logo, e-mail, bandeau)</a>
        </div>
    </div>
</div>

<script src="../assets/js/app.js" defer></script>
</body>
</html>
