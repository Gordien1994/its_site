<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$allowed_pages = [
    'home'       => 'Page Accueil',
    'about'      => 'Page À propos',
    'services'   => 'Page Services',
    'service_maintenance'  => '↳ Service : Maintenance Informatique',
    'service_reseaux'      => '↳ Service : Réseaux Informatiques',
    'service_electricite'  => '↳ Service : Électricité Bâtiment',
    'service_electronique' => '↳ Service : Électronique',
    'formations' => 'Page Formations',
    'vendre'     => 'Page Vendre',
    'contact'    => 'Page Contact',
];

$public_file_map = [
    'home'                 => 'index.php',
    'service_maintenance'  => 'service-maintenance-informatique.php',
    'service_reseaux'      => 'service-reseaux-informatiques.php',
    'service_electricite'  => 'service-electricite-batiment.php',
    'service_electronique' => 'service-electronique.php',
];

$page = $_GET['page'] ?? 'home';
if (!array_key_exists($page, $allowed_pages)) {
    $page = 'home';
}
$active = $page;
$saved = false;
$image_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_section'])) {
    csrf_verify();
    $stmt = $pdo->prepare("DELETE FROM page_content WHERE page_slug = ? AND section_key = ?");
    $stmt->execute([$page, $_POST['delete_section']]);
    header('Location: edit.php?page=' . urlencode($page));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_section'])) {
    csrf_verify();
    $new_heading = trim($_POST['new_heading'] ?? '');
    $new_content = trim($_POST['new_content'] ?? '');
    if ($new_heading !== '' || $new_content !== '') {
        $new_key = 'bloc_' . substr(md5(uniqid('', true)), 0, 8);
        $stmt = $pdo->prepare("INSERT INTO page_content (page_slug, section_key, heading, content) VALUES (?, ?, ?, ?)");
        $stmt->execute([$page, $new_key, $new_heading, $new_content]);
    }
    header('Location: edit.php?page=' . urlencode($page));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['add_section'])) {
    csrf_verify();
    $sections = $_POST['section'] ?? [];
    $stmt = $pdo->prepare("UPDATE page_content SET heading = ?, content = ? WHERE page_slug = ? AND section_key = ?");
    foreach ($sections as $section_key => $data) {
        $heading = trim($data['heading'] ?? '');
        $content = trim($data['content'] ?? '');
        $stmt->execute([$heading, $content, $page, $section_key]);
    }

    $img_title = trim($_POST['image_title'] ?? '');
    $img_text  = trim($_POST['image_text'] ?? '');
    $remove_image = isset($_POST['remove_image']);

    $existing = $pdo->prepare("SELECT * FROM page_images WHERE page_slug = ?");
    $existing->execute([$page]);
    $existingImage = $existing->fetch();

    $image_path = $existingImage['image_path'] ?? null;

    if ($remove_image) {
        if ($image_path) @unlink(__DIR__ . '/../assets/uploads/' . $image_path);
        $image_path = null;
    }

    if (!$remove_image && !empty($_FILES['image_file']['name'])) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_ext, true)) {
            $image_error = "Format d'image non autorisé. Utilisez JPG, PNG, GIF ou WEBP.";
        } elseif ($_FILES['image_file']['size'] > 5 * 1024 * 1024) {
            $image_error = "L'image dépasse la taille maximale de 5 Mo.";
        } else {
            $uploadDir = __DIR__ . '/../assets/uploads';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $newFilename = $page . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $uploadDir . '/' . $newFilename)) {
                if ($image_path) @unlink($uploadDir . '/' . $image_path);
                $image_path = $newFilename;
            } else {
                $image_error = "Échec de l'envoi de l'image.";
            }
        }
    }

    if ($image_error === '') {
        $upsert = $pdo->prepare("INSERT INTO page_images (page_slug, title, text, image_path)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE title = VALUES(title), text = VALUES(text), image_path = VALUES(image_path)");
        $upsert->execute([$page, $img_title, $img_text, $image_path]);
        $saved = true;
    }
}

$stmt = $pdo->prepare("SELECT * FROM page_content WHERE page_slug = ? ORDER BY id ASC");
$stmt->execute([$page]);
$sections = $stmt->fetchAll();

$imgStmt = $pdo->prepare("SELECT * FROM page_images WHERE page_slug = ?");
$imgStmt->execute([$page]);
$pageImage = $imgStmt->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($allowed_pages[$page]) ?> | Admin ITS</title>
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
        <h1><?= htmlspecialchars($allowed_pages[$page]) ?></h1>

        <?php if ($saved): ?>
            <div class="alert alert-success">Contenu publié avec succès sur le site.</div>
        <?php endif; ?>

        <?php if ($image_error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($image_error) ?></div>
        <?php endif; ?>

        <form method="POST" action="edit.php?page=<?= urlencode($page) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php foreach ($sections as $section): ?>
                <div class="admin-card">
                    <h3><?= htmlspecialchars($section['section_key']) ?></h3>

                    <label>Titre</label>
                    <input type="text"
                           name="section[<?= htmlspecialchars($section['section_key']) ?>][heading]"
                           value="<?= htmlspecialchars($section['heading']) ?>">

                    <label>Contenu</label>
                    <textarea name="section[<?= htmlspecialchars($section['section_key']) ?>][content]"><?= htmlspecialchars($section['content']) ?></textarea>

                    <div class="section-actions">
                        <button type="submit" form="deleteSectionForm-<?= htmlspecialchars($section['section_key']) ?>" class="btn-danger-link">🗑 Supprimer ce bloc</button>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="admin-card">
                <h3>Photo de la page (optionnel)</h3>
                <p style="color:#666;font-size:.9rem;">Tu peux publier une photo avec un titre et un texte sur cette page. Ce n'est pas obligatoire.</p>

                <?php if (!empty($pageImage['image_path'])): ?>
                    <div style="margin-top:12px;">
                        <img src="../assets/uploads/<?= htmlspecialchars($pageImage['image_path']) ?>" style="max-width:220px;border-radius:8px;display:block;">
                        <label style="font-weight:400;margin-top:8px;">
                            <input type="checkbox" name="remove_image" value="1" style="width:auto;"> Supprimer cette photo
                        </label>
                    </div>
                <?php endif; ?>

                <label>Choisir une photo (JPG, PNG, GIF, WEBP — 5 Mo max)</label>
                <input type="file" name="image_file" accept="image/*">

                <label>Titre de la photo</label>
                <input type="text" name="image_title" value="<?= htmlspecialchars($pageImage['title'] ?? '') ?>">

                <label>Texte de la photo</label>
                <textarea name="image_text"><?= htmlspecialchars($pageImage['text'] ?? '') ?></textarea>
            </div>

            <?php if (empty($sections)): ?>
                <p>Aucune section trouvée pour cette page.</p>
            <?php endif; ?>
            <button type="submit" class="btn">Publier les modifications</button>
        </form>

        <?php foreach ($sections as $section): ?>
            <form method="POST" action="edit.php?page=<?= urlencode($page) ?>" id="deleteSectionForm-<?= htmlspecialchars($section['section_key']) ?>" onsubmit="return confirm('Supprimer ce bloc de la page ?');" style="display:none;">
                <?= csrf_field() ?>
                <input type="hidden" name="delete_section" value="<?= htmlspecialchars($section['section_key']) ?>">
            </form>
        <?php endforeach; ?>

        <p style="margin-top:20px;">
            <a href="../<?= $public_file_map[$page] ?? $page . '.php' ?>" target="_blank">Voir la page sur le site public →</a>
        </p>

        <div class="admin-card add-section-card">
            <h3>➕ Ajouter un nouveau bloc sur cette page</h3>
            <p style="color:#666;font-size:.9rem;">Ajoute autant de blocs (titre + texte) que tu veux.</p>
            <form method="POST" action="edit.php?page=<?= urlencode($page) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="add_section" value="1">
                <label>Titre du nouveau bloc</label>
                <input type="text" name="new_heading">
                <label>Contenu du nouveau bloc</label>
                <textarea name="new_content"></textarea>
                <button type="submit" class="btn">Ajouter ce bloc</button>
            </form>
        </div>
    </div>
</div>

<script src="../assets/js/app.js" defer></script>
</body>
</html>
