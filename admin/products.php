<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$active = 'products';
$error = '';
$editing = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    csrf_verify();
    $del_id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT image_path FROM products WHERE id = ?");
    $stmt->execute([$del_id]);
    $row = $stmt->fetch();
    if ($row && $row['image_path']) {
        @unlink(__DIR__ . '/../assets/uploads/' . $row['image_path']);
    }
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$del_id]);
    header('Location: products.php');
    exit;
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editing = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') !== 'delete') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $error = "Le nom du produit est obligatoire.";
    } else {
        $image_path = null;
        if ($id > 0) {
            $cur = $pdo->prepare("SELECT image_path FROM products WHERE id = ?");
            $cur->execute([$id]);
            $image_path = $cur->fetchColumn() ?: null;
        }

        if (!empty($_FILES['image_file']['name'])) {
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_ext, true)) {
                $error = "Format d'image non autorise.";
            } elseif ($_FILES['image_file']['size'] > 5 * 1024 * 1024) {
                $error = "L'image depasse 5 Mo.";
            } else {
                $uploadDir = __DIR__ . '/../assets/uploads';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $newFilename = 'produit_' . time() . '_' . substr(md5(uniqid('', true)), 0, 6) . '.' . $ext;
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $uploadDir . '/' . $newFilename)) {
                    if ($image_path) @unlink($uploadDir . '/' . $image_path);
                    $image_path = $newFilename;
                } else {
                    $error = "Echec de l'envoi de l'image.";
                }
            }
        }

        if ($error === '') {
            if ($id > 0) {
                $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, description=?, image_path=? WHERE id=?");
                $stmt->execute([$name, $price, $description, $image_path, $id]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO products (name, price, description, image_path) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $price, $description, $image_path]);
            }
            header('Location: products.php');
            exit;
        }
    }
}

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY created_at DESC");
    $stmt->execute(["%$q%", "%$q%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
}
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produits (Vendre) | Admin ITS</title>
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
        <h1>Produits — Page Vendre</h1>
        <p style="color:#666;">Le texte d'introduction de la page Vendre se modifie depuis <a href="edit.php?page=vendre">Page Vendre</a>. Ici, gère la liste des marchandises publiées.</p>

        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <div class="admin-card">
            <h3><?= $editing ? 'Modifier le produit' : 'Ajouter un produit' ?></h3>
            <form method="POST" action="products.php" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $editing['id'] ?? 0 ?>">

                <label>Nom du produit *</label>
                <input type="text" name="name" required value="<?= htmlspecialchars($editing['name'] ?? '') ?>">

                <label>Prix (ex: 15 000 BIF)</label>
                <input type="text" name="price" value="<?= htmlspecialchars($editing['price'] ?? '') ?>">

                <label>Description</label>
                <textarea name="description"><?= htmlspecialchars($editing['description'] ?? '') ?></textarea>

                <?php if (!empty($editing['image_path'])): ?>
                    <img src="../assets/uploads/<?= htmlspecialchars($editing['image_path']) ?>" style="max-width:150px;border-radius:8px;margin-top:10px;display:block;">
                <?php endif; ?>

                <label>Photo du produit</label>
                <input type="file" name="image_file" accept="image/*">

                <button type="submit" class="btn"><?= $editing ? 'Enregistrer les modifications' : 'Ajouter le produit' ?></button>
                <?php if ($editing): ?> <a href="products.php" class="btn" style="background:#888;">Annuler</a><?php endif; ?>
            </form>
        </div>

        <h2 style="margin-top:30px;">Produits publiés</h2>
        <div class="admin-toolbar">
            <form method="GET" action="products.php" class="search-form">
                <input type="text" name="q" placeholder="Rechercher un produit..." value="<?= htmlspecialchars($q) ?>">
                <button type="submit" class="btn">Rechercher</button>
                <?php if ($q !== ''): ?><a href="products.php" class="btn" style="background:#888;">Réinitialiser</a><?php endif; ?>
            </form>
        </div>
        <?php if (empty($products)): ?>
            <p>Aucun produit trouvé.</p>
        <?php else: ?>
        <table class="messages-table">
            <tr><th>Photo</th><th>Nom</th><th>Prix</th><th>Description</th><th>Actions</th></tr>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><?php if ($p['image_path']): ?><img src="../assets/uploads/<?= htmlspecialchars($p['image_path']) ?>" style="width:60px;height:60px;object-fit:cover;border-radius:6px;"><?php endif; ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['price']) ?></td>
                <td><?= htmlspecialchars(mb_strimwidth($p['description'], 0, 80, '...')) ?></td>
                <td>
                    <a href="products.php?edit=<?= $p['id'] ?>">Modifier</a> |
                    <form method="POST" action="products.php" class="inline-action-form" onsubmit="return confirm('Supprimer ce produit ?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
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
