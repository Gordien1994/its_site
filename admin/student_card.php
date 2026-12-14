<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM registrations WHERE id = ?");
$stmt->execute([$id]);
$r = $stmt->fetch();

if (!$r) {
    header('Location: registrations.php');
    exit;
}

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

$error = '';
$saved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    if (isset($_POST['remove_photo'])) {
        if ($r['photo_path']) @unlink(__DIR__ . '/../assets/uploads/' . $r['photo_path']);
        $pdo->prepare("UPDATE registrations SET photo_path = NULL WHERE id = ?")->execute([$id]);
        header('Location: student_card.php?id=' . $id);
        exit;
    }

    if (!empty($_FILES['photo_file']['name'])) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['photo_file']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_ext, true)) {
            $error = "Format de photo non autorisé (JPG, PNG ou WEBP uniquement).";
        } elseif ($_FILES['photo_file']['size'] > 4 * 1024 * 1024) {
            $error = "La photo dépasse 4 Mo.";
        } else {
            $uploadDir = __DIR__ . '/../assets/uploads';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $newFilename = 'etudiant_' . $id . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['photo_file']['tmp_name'], $uploadDir . '/' . $newFilename)) {
                if ($r['photo_path']) @unlink($uploadDir . '/' . $r['photo_path']);
                $pdo->prepare("UPDATE registrations SET photo_path = ? WHERE id = ?")->execute([$newFilename, $id]);
                $saved = true;
                $r['photo_path'] = $newFilename;
            } else {
                $error = "Échec de l'envoi de la photo.";
            }
        }
    }
}

// Numéro de carte : ITS-{année d'inscription}-{id sur 4 chiffres}
$card_number = 'ITS-' . date('Y', strtotime($r['created_at'])) . '-' . str_pad($r['id'], 4, '0', STR_PAD_LEFT);

$domain_keys = explode(',', $r['domains']);
$domain_labels = array_map(fn($k) => $domains_list[$k] ?? $k, $domain_keys);

$location = $r['province'] === 'AUTRES'
    ? ($r['country'] ?: '—')
    : $r['province'] . ($r['commune'] ? ', ' . $r['commune'] : '');

$logo = get_setting($pdo, 'logo_path', '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Carte étudiant — <?= htmlspecialchars($r['full_name']) ?> | Admin ITS</title>
<link rel="stylesheet" href="../assets/css/style.css?v=15">
<link rel="icon" type="image/png" href="../assets/favicon.png?v=1">
<link rel="shortcut icon" href="../favicon.ico?v=1">
</head>
<body class="admin-body">

<div class="admin-topbar no-print">
    <strong>Admin ITS</strong>
    <div>Connecté en tant que <?= htmlspecialchars($_SESSION['admin_username']) ?> — <a href="logout.php">Déconnexion</a></div>
</div>

<div class="admin-wrap">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <div class="admin-content">
        <p class="no-print"><a href="registrations.php">← Retour aux inscriptions</a></p>
        <h1 class="no-print">Carte d'étudiant numérique</h1>

        <?php if ($saved): ?><div class="alert alert-success no-print">Photo enregistrée.</div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error no-print"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <div class="admin-card no-print" style="max-width:400px;">
            <h3>Photo de l'étudiant</h3>
            <p style="color:#666;font-size:.9rem;">Optionnelle, mais recommandée pour la carte.</p>
            <form method="POST" action="student_card.php?id=<?= $id ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <label>Choisir une photo (JPG, PNG, WEBP — 4 Mo max)</label>
                <input type="file" name="photo_file" accept="image/*">
                <button type="submit" class="btn">Enregistrer la photo</button>
            </form>
            <?php if (!empty($r['photo_path'])): ?>
                <form method="POST" action="student_card.php?id=<?= $id ?>" style="margin-top:10px;" onsubmit="return confirm('Retirer la photo actuelle ?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="remove_photo" value="1">
                    <button type="submit" class="link-btn link-btn-danger">Retirer la photo actuelle</button>
                </form>
            <?php endif; ?>
        </div>

        <button onclick="window.print()" class="btn no-print" style="margin-bottom:20px;">🖨 Imprimer / Enregistrer en PDF</button>

        <div class="student-card">
            <div class="student-card-header">
                <?php if ($logo): ?>
                    <img src="../assets/uploads/<?= htmlspecialchars($logo) ?>" alt="ITS" class="student-card-logo">
                <?php else: ?>
                    <span class="student-card-logo-text">ITS</span>
                <?php endif; ?>
                <div class="student-card-title">
                    <strong>Carte d'étudiant</strong>
                    <span>Intelligent Technology Solution</span>
                </div>
            </div>

            <div class="student-card-body">
                <div class="student-card-photo">
                    <?php if (!empty($r['photo_path'])): ?>
                        <img src="../assets/uploads/<?= htmlspecialchars($r['photo_path']) ?>" alt="Photo">
                    <?php else: ?>
                        <span>Photo</span>
                    <?php endif; ?>
                </div>

                <div class="student-card-info">
                    <h2><?= htmlspecialchars($r['full_name']) ?></h2>
                    <table>
                        <tr><td>N° carte</td><td><?= htmlspecialchars($card_number) ?></td></tr>
                        <tr><td>Âge</td><td><?= (int)$r['age'] ?> ans</td></tr>
                        <tr><td>Téléphone</td><td><?= htmlspecialchars($r['phone_country']) ?> <?= htmlspecialchars($r['phone_number']) ?></td></tr>
                        <tr><td>E-mail</td><td><?= htmlspecialchars($r['email']) ?></td></tr>
                        <tr><td>Localisation</td><td><?= htmlspecialchars($location) ?></td></tr>
                        <tr><td>Niveau d'étude</td><td><?= htmlspecialchars($education_levels[$r['education_level']] ?? $r['education_level']) ?></td></tr>
                        <tr><td>Établissement</td><td><?= htmlspecialchars($r['institution']) ?></td></tr>
                        <tr><td>Formation</td><td><?= htmlspecialchars(implode(', ', $domain_labels)) ?></td></tr>
                    </table>
                </div>
            </div>

            <div class="student-card-footer">
                <span>Inscrit le <?= date('d/m/Y', strtotime($r['created_at'])) ?></span>
                <span class="status-badge status-<?= htmlspecialchars($r['status']) ?>">
                    <?= ['en_attente' => 'En attente', 'validee' => 'Validée', 'repondu' => 'Répondu', 'refusee' => 'Refusée'][$r['status']] ?? $r['status'] ?>
                </span>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/app.js" defer></script>
<?php if (($_GET['print'] ?? '') === '1'): ?>
<script>
window.addEventListener('load', function () {
    setTimeout(function () { window.print(); }, 300);
});
</script>
<?php endif; ?>
</body>
</html>
