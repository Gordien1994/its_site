<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$active = 'registrations';
$per_page = 20;

$domains_list = [
    'maintenance_info'     => 'Maintenance informatique',
    'maintenance_reseau'   => 'Maintenance réseau',
    'maintenance_electro'  => 'Maintenance électroménager',
    'electricite_generale' => 'Électricité générale',
    'electronique'         => 'Électronique',
    'programmation_base'   => 'Programmation de base',
];

$education_levels = [
    'humaine_generale' => 'Humaine générale',
    'technique'         => 'Enseignement technique',
    'universitaire'     => 'Universitaire',
];

$status_labels = ['en_attente' => 'En attente', 'validee' => 'Validée', 'repondu' => 'Répondu', 'refusee' => 'Refusée'];

// Actions protégées (POST + CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);
    if ($_POST['action'] === 'delete') {
        $pdo->prepare("DELETE FROM registrations WHERE id = ?")->execute([$id]);
    }
    header('Location: registrations.php' . (!empty($_GET['q']) ? '?q=' . urlencode($_GET['q']) : ''));
    exit;
}

// Recherche
$q = trim($_GET['q'] ?? '');
$where = '';
$params = [];
if ($q !== '') {
    $where = "WHERE full_name LIKE ? OR email LIKE ? OR phone_number LIKE ?";
    $params = ["%$q%", "%$q%", "%$q%"];
}

// Filtre par statut
$status_filter = $_GET['status'] ?? '';
if ($status_filter !== '' && array_key_exists($status_filter, $status_labels)) {
    $where .= ($where === '' ? 'WHERE ' : ' AND ') . 'status = ?';
    $params[] = $status_filter;
}

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$total = $pdo->prepare("SELECT COUNT(*) FROM registrations $where");
$total->execute($params);
$total_count = (int)$total->fetchColumn();
$total_pages = max(1, (int)ceil($total_count / $per_page));
$page = min($page, $total_pages);
$offset = ($page - 1) * $per_page;

$sql = "SELECT * FROM registrations $where ORDER BY created_at DESC LIMIT $per_page OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$registrations = $stmt->fetchAll();

function qs2($extra = []) {
    $params = array_merge($_GET, $extra);
    return htmlspecialchars('?' . http_build_query($params));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscriptions Formations | Admin ITS</title>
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
        <h1>Inscriptions aux formations</h1>

        <div class="admin-toolbar">
            <form method="GET" action="registrations.php" class="search-form">
                <input type="text" name="q" placeholder="Rechercher par nom, e-mail, téléphone..." value="<?= htmlspecialchars($q) ?>">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <?php foreach ($status_labels as $key => $label): ?>
                        <option value="<?= $key ?>" <?= $status_filter === $key ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn">Rechercher</button>
                <?php if ($q !== '' || $status_filter !== ''): ?><a href="registrations.php" class="btn" style="background:#888;">Réinitialiser</a><?php endif; ?>
            </form>
            <a href="export_registrations.php?<?= http_build_query(['q' => $q, 'status' => $status_filter]) ?>" class="btn" style="background:#2e7d32;">⬇ Exporter en CSV</a>
        </div>

        <p class="hint"><?= $total_count ?> inscription(s)<?= $q !== '' ? ' trouvée(s) pour "' . htmlspecialchars($q) . '"' : '' ?>.</p>

        <?php if (empty($registrations)): ?>
            <p>Aucune inscription.</p>
        <?php else: ?>
        <table class="messages-table">
            <tr>
                <th>Date</th><th>Nom</th><th>Téléphone</th><th>Mail</th><th>Localisation</th><th>Âge</th>
                <th>Niveau / Établissement</th><th>Domaines</th><th>Engagé ?</th><th>Statut</th><th>Actions</th>
            </tr>
            <?php foreach ($registrations as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['created_at']) ?></td>
                <td><?= htmlspecialchars($r['full_name']) ?></td>
                <td><?= htmlspecialchars($r['phone_country']) ?> <?= htmlspecialchars($r['phone_number']) ?></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td>
                    <?= htmlspecialchars($r['province']) ?>
                    <?php if ($r['province'] === 'AUTRES'): ?>(<?= htmlspecialchars($r['country']) ?>)<?php else: ?> — <?= htmlspecialchars($r['commune']) ?><?php endif; ?>
                </td>
                <td><?= (int)$r['age'] ?> ans</td>
                <td><?= htmlspecialchars($education_levels[$r['education_level']] ?? $r['education_level']) ?><br><em><?= htmlspecialchars($r['institution']) ?></em></td>
                <td>
                    <?php
                        $keys = explode(',', $r['domains']);
                        $labels = array_map(function($k) use ($domains_list) { return $domains_list[$k] ?? $k; }, $keys);
                        echo htmlspecialchars(implode(', ', $labels));
                    ?>
                </td>
                <td>
                    <?= $r['engaged'] === 'oui' ? 'Oui' : 'Non' ?>
                    <?php if ($r['engaged'] === 'non' && !empty($r['reason'])): ?><br><em>Motif : <?= htmlspecialchars($r['reason']) ?></em><?php endif; ?>
                </td>
                <td>
                    <span class="status-badge status-<?= htmlspecialchars($r['status'] ?? 'en_attente') ?>">
                        <?= htmlspecialchars($status_labels[$r['status'] ?? 'en_attente'] ?? $r['status']) ?>
                    </span>
                </td>
                <td>
                    <a href="reply.php?type=registration&id=<?= $r['id'] ?>">Répondre / Valider</a><br>
                    <a href="student_card.php?id=<?= $r['id'] ?>">🪪 Carte étudiant</a><br>
                    <a href="student_card.php?id=<?= $r['id'] ?>&print=1" target="_blank">🖨 Imprimer la carte</a><br>
                    <form method="POST" action="registrations.php" class="inline-action-form" onsubmit="return confirm('Supprimer cette inscription ?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                        <button type="submit" class="link-btn link-btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                <a href="<?= qs2(['page' => $p]) ?>" class="<?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>

        <?php endif; ?>
    </div>
</div>

<script src="../assets/js/app.js" defer></script>
</body>
</html>
