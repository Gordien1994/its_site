<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$active = 'change_password';
$saved = false;
$error = '';

$stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $current = $_POST['current_password'] ?? '';
    $new_username = trim($_POST['username'] ?? '');
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$admin || !password_verify($current, $admin['password_hash'])) {
        $error = "Le mot de passe actuel est incorrect.";
    } elseif ($new_username === '' || mb_strlen($new_username) < 2 || mb_strlen($new_username) > 50) {
        $error = "Le nom d'utilisateur doit contenir entre 2 et 50 caracteres.";
    } elseif ($new !== '' && strlen($new) < 4) {
        $error = "Le nouveau mot de passe doit contenir au moins 4 caracteres.";
    } elseif ($new !== $confirm) {
        $error = "Le nouveau mot de passe et sa confirmation ne correspondent pas.";
    } else {
        $chk = $pdo->prepare("SELECT id FROM admins WHERE username = ? AND id <> ?");
        $chk->execute([$new_username, $admin['id']]);
        if ($chk->fetch()) {
            $error = "Ce nom d'utilisateur est deja utilise.";
        } else {
            if ($new !== '') {
                $pdo->prepare("UPDATE admins SET username = ?, password_hash = ? WHERE id = ?")
                    ->execute([$new_username, password_hash($new, PASSWORD_DEFAULT), $admin['id']]);
            } else {
                $pdo->prepare("UPDATE admins SET username = ? WHERE id = ?")
                    ->execute([$new_username, $admin['id']]);
            }
            $_SESSION['admin_username'] = $new_username;
            $admin['username'] = $new_username;
            $saved = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mon compte | Admin ITS</title>
<link rel="stylesheet" href="../assets/css/style.css?v=15">
<link rel="icon" type="image/png" href="../assets/favicon.png?v=1">
<link rel="shortcut icon" href="../favicon.ico?v=1">
<style>
/* Correctif garanti (indépendant du fichier CSS externe et de son cache) */
.password-field-wrap { position: relative !important; }
.password-field-wrap input { width: 100% !important; padding-right: 44px !important; box-sizing: border-box !important; }
.password-field-wrap button.toggle-password {
    position: absolute !important;
    top: 50% !important;
    right: 8px !important;
    left: auto !important;
    width: 32px !important;
    height: 32px !important;
    min-width: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    transform: translateY(-50%) !important;
    background: none !important;
    border: none !important;
    color: #0d47a1 !important;
    font-size: 1.1rem !important;
    line-height: 1 !important;
    cursor: pointer !important;
}
</style>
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
        <h1>Mon compte (identifiants)</h1>

        <?php if ($saved): ?><div class="alert alert-success">Identifiants modifiés avec succès.</div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <div class="admin-card" style="max-width:450px;">
            <form method="POST" action="change_password.php">
                <?= csrf_field() ?>
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required maxlength="50" value="<?= htmlspecialchars($_POST['username'] ?? ($admin['username'] ?? '')) ?>">

                <label for="current_password">Mot de passe actuel (obligatoire pour confirmer)</label>
                <div class="password-field-wrap">
                    <input type="password" id="current_password" name="current_password" required>
                    <button type="button" class="toggle-password" onclick="toggle('current_password')">👁</button>
                </div>

                <label for="new_password">Nouveau mot de passe (laisser vide pour ne pas le changer)</label>
                <div class="password-field-wrap">
                    <input type="password" id="new_password" name="new_password" minlength="4">
                    <button type="button" class="toggle-password" onclick="toggle('new_password')">👁</button>
                </div>

                <label for="confirm_password">Confirmer le nouveau mot de passe</label>
                <div class="password-field-wrap">
                    <input type="password" id="confirm_password" name="confirm_password" minlength="4">
                    <button type="button" class="toggle-password" onclick="toggle('confirm_password')">👁</button>
                </div>

                <button type="submit" class="btn">Enregistrer</button>
            </form>
        </div>
    </div>
</div>

<script src="../assets/js/app.js" defer></script>
<script>
function toggle(id) {
    var input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>
