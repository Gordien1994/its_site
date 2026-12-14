<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$domains_list = [
    'maintenance_info'     => 'Maintenance informatique',
    'maintenance_reseau'   => 'Maintenance réseau',
    'maintenance_electro'  => 'Maintenance électroménager',
    'electricite_generale' => 'Électricité générale',
    'electronique'         => 'Électronique',
    'programmation_base'   => 'Programmation de base',
];

$q = trim($_GET['q'] ?? '');
$status_filter = $_GET['status'] ?? '';
$where = '';
$params = [];
if ($q !== '') {
    $where = "WHERE full_name LIKE ? OR email LIKE ? OR phone_number LIKE ?";
    $params = ["%$q%", "%$q%", "%$q%"];
}
if ($status_filter !== '') {
    $where .= ($where === '' ? 'WHERE ' : ' AND ') . 'status = ?';
    $params[] = $status_filter;
}

$stmt = $pdo->prepare("SELECT * FROM registrations $where ORDER BY created_at DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="inscriptions_' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
fputcsv($out, ['Date', 'Nom', 'Téléphone', 'Email', 'Province', 'Pays/Commune', 'Âge', 'Niveau', 'Établissement', 'Domaines', 'Engagé', 'Motif', 'Statut'], ';');
foreach ($rows as $r) {
    $keys = explode(',', $r['domains']);
    $labels = array_map(function($k) use ($domains_list) { return $domains_list[$k] ?? $k; }, $keys);
    fputcsv($out, [
        $r['created_at'],
        $r['full_name'],
        $r['phone_country'] . ' ' . $r['phone_number'],
        $r['email'],
        $r['province'],
        $r['province'] === 'AUTRES' ? $r['country'] : $r['commune'],
        $r['age'],
        $r['education_level'],
        $r['institution'],
        implode(', ', $labels),
        $r['engaged'],
        $r['reason'],
        $r['status'],
    ], ';');
}
fclose($out);
exit;
