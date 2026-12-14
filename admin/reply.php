<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../includes/functions.php';

$type = $_GET['type'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if (!in_array($type, ['message', 'registration'], true) || $id <= 0) {
    header('Location: dashboard.php');
    exit;
}

$table = $type === 'message' ? 'messages' : 'registrations';
$active = $type === 'message' ? 'messages' : 'registrations';

$stmt = $pdo->prepare("SELECT * FROM $table WHERE id = ?");
$stmt->execute([$id]);
$record = $stmt->fetch();

if (!$record) {
    header('Location: ' . ($type === 'message' ? 'messages.php' : 'registrations.php'));
    exit;
}

$recipient_email = $record['email'];
$recipient_name  = $type === 'message' ? $record['name'] : $record['full_name'];
$company_email   = get_setting($pdo, 'company_email', '');

$saved = false;
$mailto_link = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $from_email = trim($_POST['from_email'] ?? '');
    $subject    = trim($_POST['subject'] ?? '');
    $reply_body = trim($_POST['reply_body'] ?? '');
    $validate   = isset($_POST['validate']);

    if ($from_email !== '') {
        set_setting($pdo, 'company_email', $from_email);
    }

    $new_status = $type === 'message' ? 'repondu' : ($validate ? 'validee' : 'repondu');

    $update = $pdo->prepare("UPDATE $table SET status = ?, admin_reply = ?, replied_at = NOW() WHERE id = ?");
    $update->execute([$new_status, $reply_body, $id]);

    if ($type === 'message') {
        $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?")->execute([$id]);
    }

    $saved = true;
    $mailto_link = 'mailto:' . rawurlencode($recipient_email) . '?subject=' . rawurlencode($subject) . '&body=' . rawurlencode($reply_body);

    $record['status'] = $new_status;
    $record['admin_reply'] = $reply_body;
}

$default_subject = $type === 'message' ? 'Réponse à votre message — ITS' : 'Concernant votre candidature — ITS';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Répondre | Admin ITS</title>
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
        <h1>Répondre <?= $type === 'message' ? 'au message' : 'à la candidature' ?></h1>
        <p><a href="<?= $type === 'message' ? 'messages.php' : 'registrations.php' ?>">← Retour à la liste</a></p>

        <div class="reply-meta">
            <p><strong>De :</strong> <?= htmlspecialchars($recipient_name) ?> (<?= htmlspecialchars($recipient_email) ?>)</p>
            <?php if ($type === 'message'): ?>
                <p><strong>Sujet original :</strong> <?= htmlspecialchars($record['subject'] ?: '(aucun)') ?></p>
                <p><strong>Message :</strong><br><?= nl2br(htmlspecialchars($record['message'])) ?></p>
            <?php else: ?>
                <p><strong>Formation demandée :</strong> <?= htmlspecialchars(str_replace(',', ', ', $record['domains'])) ?></p>
                <p><strong>Statut actuel :</strong> <span class="status-badge status-<?= htmlspecialchars($record['status']) ?>"><?= htmlspecialchars($record['status']) ?></span></p>
            <?php endif; ?>
        </div>

        <?php if ($saved): ?>
            <div class="alert alert-success">
                Réponse enregistrée<?= $type === 'registration' ? ' et statut mis à jour' : '' ?>.
                <br><br>
                <a href="<?= htmlspecialchars($mailto_link) ?>" class="btn">✉ Ouvrir dans ma messagerie pour envoyer</a>
                <p class="hint" style="margin-top:10px;">Ce bouton ouvre ton logiciel de messagerie avec le destinataire, le sujet et le message déjà pré-remplis.</p>
            </div>
        <?php endif; ?>

        <div class="admin-card">
            <form method="POST" action="reply.php?type=<?= urlencode($type) ?>&id=<?= $id ?>">
                <?= csrf_field() ?>
                <label for="from_email">E-mail de l'entreprise (expéditeur)</label>
                <input type="email" id="from_email" name="from_email" required value="<?= htmlspecialchars($company_email) ?>">

                <label for="to_email">Destinataire</label>
                <input type="email" id="to_email" value="<?= htmlspecialchars($recipient_email) ?>" readonly style="background:#eee;">

                <label for="subject">Sujet</label>
                <input type="text" id="subject" name="subject" value="<?= htmlspecialchars($default_subject) ?>">

                <label for="reply_body">Message de réponse</label>
                <textarea id="reply_body" name="reply_body" rows="8"><?= htmlspecialchars($record['admin_reply'] ?? '') ?></textarea>

                <?php if ($type === 'registration'): ?>
                    <label style="font-weight:400;margin-top:16px;">
                        <input type="checkbox" name="validate" value="1" style="width:auto;" <?= ($record['status'] === 'validee') ? 'checked' : '' ?>>
                        Valider cette candidature
                    </label>
                <?php endif; ?>

                <button type="submit" class="btn">Enregistrer la réponse</button>
            </form>
        </div>
    </div>
</div>

<script src="../assets/js/app.js" defer></script>
</body>
</html>
