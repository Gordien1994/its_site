<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$active = 'testimonials';
$error = '';
$editing = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    csrf_verify();
    $del_id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT photo_path FROM testimonials WHERE id = ?");
    $stmt->execute([$del_id]);
    $row = $stmt->fetch();
    if ($row && $row['photo_path']) {
        @unlink(__DIR__ . '/../assets/uploads/' . $row['photo_path']);
    }
    $pdo->prepare("DELETE FROM testimonials WHERE id = ?")->execute([$del_id]);
    header('Location: testimonials.php');
    exit;
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editing = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') !== 'delete') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);
    $client_name = trim($_POST['client_name'] ?? '');
    $client_role = trim($_POST['client_role'] ?? '');
    $testimonial_text = trim($_POST['testimonial_text'] ?? '');

    if ($client_name === '' || $testimonial_text === '') {
        $error = "Le nom du client et le témoignage sont obligatoires.";
    } else {
        $photo_path = null;
        if ($id > 0) {
            $cur = $pdo->prepare("SELECT photo_path FROM testimonials WHERE id = ?");
            $cur->execute([$id]);
            $photo_path = $cur->fetchColumn() ?: null;
        }

        if (!empty($_FILES['photo_file']['name'])) {
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['photo_file']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_ext, true)) {
                $error = "Format de photo non autorisé.";
            } elseif ($_FILES['photo_file']['size'] > 5 * 1024 * 1024) {
                $error = "La photo dépasse 5 Mo.";
            } else {
                $uploadDir = __DIR__ . '/../assets/uploads';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $newFilename = 'temoin_' . time() . '_' . substr(md5(uniqid('', true)), 0, 6) . '.' . $ext;
                if (move_uploaded_file($_FILES['photo_file']['tmp_name'], $uploadDir . '/' . $newFilename)) {
                    if ($photo_path) @unlink($uploadDir . '/' . $photo_path);
                    $photo_path = $newFilename;
                } else {
                    $error = "Échec de l'envoi de la photo.";
                }
            }
        }

        if ($error === '') {
            if ($id > 0) {
                $stmt = $pdo->prepare("UPDATE testimonials SET client_name=?, client_role=?, testimonial_text=?, photo_path=? WHERE id=?");
                $stmt->execute([$client_name, $client_role, $testimonial_text, $photo_path, $id]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO testimonials (client_name, client_role, testimonial_text, photo_path) VALUES (?, ?, ?, ?)");
                $stmt->execute([$client_name, $client_role, $testimonial_text, $photo_path]);
            }
            header('Location: testimonials.php');
            exit;
        }
    }
}

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE client_name LIKE ? OR testimonial_text LIKE ? ORDER BY created_at DESC");
    $stmt->execute(["%$q%", "%$q%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC");
}
$testimonials = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Témoignages | Admin ITS</title>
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
        <h1>Témoignages clients</h1>
        <p style="color:#666;">Ces témoignages s'affichent sur la page d'accueil du site. Ajoute le nom du client, éventuellement sa fonction/entreprise, son témoignage, et une photo si tu en as une (optionnelle).</p>

        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <div class="admin-card">
            <h3><?= $editing ? 'Modifier le témoignage' : 'Ajouter un témoignage' ?></h3>
            <form method="POST" action="testimonials.php" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $editing['id'] ?? 0 ?>">

                <label>Nom du client *</label>
                <input type="text" name="client_name" required value="<?= htmlspecialchars($editing['client_name'] ?? '') ?>">

                <label>Fonction / Entreprise (optionnel)</label>
                <input type="text" name="client_role" value="<?= htmlspecialchars($editing['client_role'] ?? '') ?>" placeholder="Ex : Gérant, Boutique X">

                <label>Témoignage *</label>
                <textarea name="testimonial_text" required><?= htmlspecialchars($editing['testimonial_text'] ?? '') ?></textarea>

                <?php if (!empty($editing['photo_path'])): ?>
                    <img src="../assets/uploads/<?= htmlspecialchars($editing['photo_path']) ?>" style="width:70px;height:70px;object-fit:cover;border-radius:50%;margin-top:10px;display:block;">
                <?php endif; ?>

                <label>Photo du client (optionnel)</label>
                <input type="file" name="photo_file" accept="image/*">

                <button type="submit" class="btn"><?= $editing ? 'Enregistrer les modifications' : 'Ajouter le témoignage' ?></button>
                <?php if ($editing): ?> <a href="testimonials.php" class="btn" style="background:#888;">Annuler</a><?php endif; ?>
            </form>
        </div>

        <h2 style="margin-top:30px;">Témoignages publiés</h2>
        <div class="admin-toolbar">
            <form method="GET" action="testimonials.php" class="search-form">
                <input type="text" name="q" placeholder="Rechercher un témoignage..." value="<?= htmlspecialchars($q) ?>">
                <button type="submit" class="btn">Rechercher</button>
                <?php if ($q !== ''): ?><a href="testimonials.php" class="btn" style="background:#888;">Réinitialiser</a><?php endif; ?>
            </form>
        </div>
        <?php if (empty($testimonials)): ?>
            <p>Aucun témoignage trouvé.</p>
        <?php else: ?>
        <table class="messages-table">
            <tr><th>Photo</th><th>Nom</th><th>Fonction</th><th>Témoignage</th><th>Actions</th></tr>
            <?php foreach ($testimonials as $t): ?>
            <tr>
                <td><?php if ($t['photo_path']): ?><img src="../assets/uploads/<?= htmlspecialchars($t['photo_path']) ?>" style="width:50px;height:50px;object-fit:cover;border-radius:50%;"><?php endif; ?></td>
                <td><?= htmlspecialchars($t['client_name']) ?></td>
                <td><?= htmlspecialchars($t['client_role']) ?></td>
                <td><?= htmlspecialchars(mb_strimwidth($t['testimonial_text'], 0, 80, '...')) ?></td>
                <td>
                    <a href="testimonials.php?edit=<?= $t['id'] ?>">Modifier</a> |
                    <form method="POST" action="testimonials.php" class="inline-action-form" onsubmit="return confirm('Supprimer ce témoignage ?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                        <button type="submit" class="link-btn link-btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>

<script src="../assets/js/app.js" defer></script>
</body>
</html>
