<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$q = trim($_GET['q'] ?? '');
$where = '';
$params = [];
if ($q !== '') {
    $where = "WHERE name LIKE ? OR email LIKE ? OR subject LIKE ?";
    $params = ["%$q%", "%$q%", "%$q%"];
}

$stmt = $pdo->prepare("SELECT * FROM messages $where ORDER BY created_at DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="messages_' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM pour Excel (accents)
fputcsv($out, ['Date', 'Nom', 'Email', 'Sujet', 'Message', 'Statut'], ';');
foreach ($rows as $r) {
    fputcsv($out, [
        $r['created_at'],
        $r['name'],
        $r['email'],
        $r['subject'],
        $r['message'],
        $r['status'] ?? 'non_traite',
    ], ';');
}
fclose($out);
exit;
