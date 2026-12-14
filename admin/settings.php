<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../includes/functions.php';

$active = 'settings';
$saved = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $company_email = trim($_POST['company_email'] ?? '');
    $ticker_text = trim($_POST['ticker_text'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $whatsapp_number = trim($_POST['whatsapp_number'] ?? '');
    $location_1 = trim($_POST['location_1'] ?? '');
    $location_2 = trim($_POST['location_2'] ?? '');
    $opening_hours = trim($_POST['opening_hours'] ?? '');
    $remove_logo = isset($_POST['remove_logo']);

    if ($company_email !== '' && !filter_var($company_email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'adresse e-mail de l'entreprise n'est pas valide.";
    } else {
        $logo_path = get_setting($pdo, 'logo_path', '');

        if ($remove_logo) {
            if ($logo_path) @unlink(__DIR__ . '/../assets/uploads/' . $logo_path);
            $logo_path = '';
        }

        if (!$remove_logo && !empty($_FILES['logo_file']['name'])) {
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
            $ext = strtolower(pathinfo($_FILES['logo_file']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_ext, true)) {
                $error = "Format de logo non autorise.";
            } elseif ($_FILES['logo_file']['size'] > 3 * 1024 * 1024) {
                $error = "Le logo depasse 3 Mo.";
            } else {
                $uploadDir = __DIR__ . '/../assets/uploads';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $newFilename = 'logo_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['logo_file']['tmp_name'], $uploadDir . '/' . $newFilename)) {
                    if ($logo_path) @unlink($uploadDir . '/' . $logo_path);
                    $logo_path = $newFilename;
                } else {
                    $error = "Echec de l'envoi du logo.";
                }
            }
        }

        if ($error === '') {
            set_setting($pdo, 'company_email', $company_email);
            set_setting($pdo, 'logo_path', $logo_path);
            set_setting($pdo, 'ticker_text', $ticker_text);
            set_setting($pdo, 'phone_number', $phone_number);
            set_setting($pdo, 'whatsapp_number', $whatsapp_number);
            set_setting($pdo, 'location_1', $location_1);
            set_setting($pdo, 'location_2', $location_2);
            set_setting($pdo, 'opening_hours', $opening_hours);
            $saved = true;
        }
    }
}

$current_logo = get_setting($pdo, 'logo_path', '');
$current_email = get_setting($pdo, 'company_email', '');
$current_ticker = get_setting($pdo, 'ticker_text', 'Excellence • Innovation • Confiance — ITS (Intelligent Technology Solution) — 📍 Bujumbura, Burundi');
$current_phone = get_setting($pdo, 'phone_number', '+257 69 16 32 66');
$current_whatsapp = get_setting($pdo, 'whatsapp_number', '+257 69 16 32 66');
$current_location_1 = get_setting($pdo, 'location_1', 'Bujumbura, Centre-ville');
$current_location_2 = get_setting($pdo, 'location_2', 'Kamenge, Gare du Nord');
$current_hours = get_setting($pdo, 'opening_hours', "Lundi - Vendredi : 8h - 12h, pause, 13h - 17h\nSamedi : 10h - 14h");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reglages | Admin ITS</title>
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
        <h1>Réglages du site</h1>

        <?php if ($saved): ?><div class="alert alert-success">Réglages enregistrés.</div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="POST" action="settings.php" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="admin-card">
                <h3>Logo du site</h3>
                <p style="color:#666;font-size:.9rem;">Ce logo s'affiche à gauche, en haut de toutes les pages du site public. Si aucun logo n'est mis, le texte "ITS" s'affiche à la place.</p>

                <?php if ($current_logo): ?>
                    <img src="../assets/uploads/<?= htmlspecialchars($current_logo) ?>" style="max-height:60px;display:block;margin:10px 0;">
                    <label style="font-weight:400;">
                        <input type="checkbox" name="remove_logo" value="1" style="width:auto;"> Supprimer le logo actuel (revenir au texte "ITS")
                    </label>
                <?php endif; ?>

                <label>Choisir un nouveau logo (JPG, PNG, GIF, WEBP, SVG — 3 Mo max)</label>
                <input type="file" name="logo_file" accept="image/*">
            </div>

            <div class="admin-card">
                <h3>Bandeau défilant (slogan + localisation)</h3>
                <p style="color:#666;font-size:.9rem;">Ce texte défile en boucle tout en haut de chaque page du site. Laisse vide pour masquer le bandeau.</p>
                <label>Texte du bandeau</label>
                <input type="text" name="ticker_text" value="<?= htmlspecialchars($current_ticker) ?>">
            </div>

            <div class="admin-card">
                <h3>Coordonnées de contact</h3>
                <p style="color:#666;font-size:.9rem;">Affichées sur la page Contact (téléphone cliquable, bouton WhatsApp, cartes des localisations).</p>

                <label>Numéro de téléphone (affiché et cliquable)</label>
                <input type="text" name="phone_number" value="<?= htmlspecialchars($current_phone) ?>" placeholder="+257 69 16 32 66">

                <label>Numéro WhatsApp (peut être le même que le téléphone)</label>
                <input type="text" name="whatsapp_number" value="<?= htmlspecialchars($current_whatsapp) ?>" placeholder="+257 69 16 32 66">

                <label>Localisation 1</label>
                <input type="text" name="location_1" value="<?= htmlspecialchars($current_location_1) ?>" placeholder="Bujumbura, Centre-ville">

                <label>Localisation 2</label>
                <input type="text" name="location_2" value="<?= htmlspecialchars($current_location_2) ?>" placeholder="Kamenge, Gare du Nord">

                <label>Horaires d'ouverture</label>
                <textarea name="opening_hours" rows="3"><?= htmlspecialchars($current_hours) ?></textarea>
            </div>

            <div class="admin-card">
                <h3>E-mail de l'entreprise</h3>
                <p style="color:#666;font-size:.9rem;">Utilisé comme adresse d'expédition par défaut quand tu réponds à un message ou une candidature, et affiché sur la page Contact.</p>
                <label>Adresse e-mail</label>
                <input type="email" name="company_email" value="<?= htmlspecialchars($current_email) ?>">
            </div>

            <button type="submit" class="btn">Enregistrer les réglages</button>
        </form>
    </div>
</div>

<script src="../assets/js/app.js" defer></script>
</body>
</html>
