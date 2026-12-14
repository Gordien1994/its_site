<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/includes/csrf.php';

if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$locked = false;

// Protection anti-brute-force : 5 échecs -> pause de 30 secondes
if (empty($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
if (empty($_SESSION['login_last_attempt'])) $_SESSION['login_last_attempt'] = 0;

if ($_SESSION['login_attempts'] >= 5 && (time() - $_SESSION['login_last_attempt']) < 30) {
    $locked = true;
    $error = "Trop de tentatives échouées. Merci de patienter 30 secondes avant de réessayer.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$locked) {
    csrf_verify();

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $pdo->prepare("SELECT id, username, password_hash FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['login_attempts'] = 0;
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: dashboard.php');
        exit;
    } else {
        $_SESSION['login_attempts']++;
        $_SESSION['login_last_attempt'] = time();
        $error = "Identifiant ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion Admin | ITS</title>
<link rel="stylesheet" href="../assets/css/style.css?v=15">
<link rel="icon" type="image/png" href="../assets/favicon.png?v=1">
<link rel="shortcut icon" href="../favicon.ico?v=1">
<style>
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
<div class="admin-login-wrap">
    <div class="admin-login-box">
        <h1>Espace Admin — ITS</h1>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <?= csrf_field() ?>
            <label for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" required autofocus <?= $locked ? 'disabled' : '' ?>>

            <label for="password">Mot de passe</label>
            <div class="password-field-wrap">
                <input type="password" id="password" name="password" required <?= $locked ? 'disabled' : '' ?>>
                <button type="button" class="toggle-password" onclick="togglePassword()" aria-label="Afficher ou masquer le mot de passe">👁</button>
            </div>

            <button type="submit" <?= $locked ? 'disabled' : '' ?>>Se connecter</button>
        </form>
    </div>
</div>

<script src="../assets/js/app.js" defer></script>
<script>
function togglePassword() {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
