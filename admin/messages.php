<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$active = 'messages';
$per_page = 20;

// Actions protégées (POST + CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);
    if ($_POST['action'] === 'read') {
        $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?")->execute([$id]);
    } elseif ($_POST['action'] === 'delete') {
        $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([$id]);
    }
    header('Location: messages.php' . (!empty($_GET['q']) ? '?q=' . urlencode($_GET['q']) : ''));
    exit;
}

// Recherche
$q = trim($_GET['q'] ?? '');
$where = '';
$params = [];
if ($q !== '') {
    $where = "WHERE name LIKE ? OR email LIKE ? OR subject LIKE ?";
    $params = ["%$q%", "%$q%", "%$q%"];
}

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$total = $pdo->prepare("SELECT COUNT(*) FROM messages $where");
$total->execute($params);
$total_count = (int)$total->fetchColumn();
$total_pages = max(1, (int)ceil($total_count / $per_page));
$page = min($page, $total_pages);
$offset = ($page - 1) * $per_page;

$sql = "SELECT * FROM messages $where ORDER BY created_at DESC LIMIT $per_page OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$messages = $stmt->fetchAll();

function qs($extra = []) {
    $params = array_merge($_GET, $extra);
    return htmlspecialchars('?' . http_build_query($params));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Messages | Admin ITS</title>
<link rel="stylesheet" href="../assets/css/style.css?v=15">
<link rel="icon" type="image/png" href="../assets/favicon.png?v=1">
<link rel="shortcut icon" href="../favicon.ico?v=1">
</head>
<body class="admin-body">

<div class="admin-topbar">
    <strong>Admin ITS</strong>
    <div>Connecté en tant que <?= htmlspecialchars($_SESSION['admin_username']) ?> — <a href="logout.php">Déconnexion</a></div>
</div>

<div class="admin-wrap">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <div class="admin-content">
        <h1>Messages reçus</h1>

        <div class="admin-toolbar">
            <form method="GET" action="messages.php" class="search-form">
                <input type="text" name="q" placeholder="Rechercher par nom, e-mail, sujet..." value="<?= htmlspecialchars($q) ?>">
                <button type="submit" class="btn">Rechercher</button>
                <?php if ($q !== ''): ?><a href="messages.php" class="btn" style="background:#888;">Réinitialiser</a><?php endif; ?>
            </form>
            <a href="export_messages.php<?= $q !== '' ? '?q=' . urlencode($q) : '' ?>" class="btn" style="background:#2e7d32;">⬇ Exporter en CSV</a>
        </div>

        <p class="hint"><?= $total_count ?> message(s)<?= $q !== '' ? ' trouvé(s) pour "' . htmlspecialchars($q) . '"' : '' ?>.</p>

        <?php if (empty($messages)): ?>
            <p>Aucun message.</p>
        <?php else: ?>
        <table class="messages-table">
            <tr>
                <th>Date</th><th>Nom</th><th>E-mail</th><th>Sujet</th><th>Message</th><th>Statut</th><th>Actions</th>
            </tr>
            <?php foreach ($messages as $m): ?>
            <tr style="<?= $m['is_read'] ? '' : 'font-weight:bold;background:#fffbe6;' ?>">
                <td><?= htmlspecialchars($m['created_at']) ?></td>
                <td><?= htmlspecialchars($m['name']) ?></td>
                <td><?= htmlspecialchars($m['email']) ?></td>
                <td><?= htmlspecialchars($m['subject']) ?></td>
                <td><?= nl2br(htmlspecialchars($m['message'])) ?></td>
                <td><span class="status-badge status-<?= htmlspecialchars($m['status'] ?? 'non_traite') ?>"><?= ($m['status'] ?? 'non_traite') === 'repondu' ? 'Répondu' : 'Non traité' ?></span></td>
                <td>
                    <a href="reply.php?type=message&id=<?= $m['id'] ?>">Répondre</a><br>
                    <?php if (!$m['is_read']): ?>
                    <form method="POST" action="messages.php" class="inline-action-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="read">
                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                        <button type="submit" class="link-btn">Marquer lu</button>
                    </form>
                    <?php endif; ?>
                    <form method="POST" action="messages.php" class="inline-action-form" onsubmit="return confirm('Supprimer ce message ?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                        <button type="submit" class="link-btn link-btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                <a href="<?= qs(['page' => $p]) ?>" class="<?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>

        <?php endif; ?>
    </div>
</div>

<script src="../assets/js/app.js" defer></script>
</body>
</html>
