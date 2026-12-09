<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/functions.php';

$q = trim($_GET['q'] ?? '');
if ($q === '') {
    echo json_encode([]);
    exit;
}

$like = '%' . $q . '%';
$stmt = getDB()->prepare("SELECT slug, name_en, name_hi, name_bn, name_or, main_image FROM products WHERE status = 1 AND (name_en LIKE ? OR name_hi LIKE ? OR short_desc_en LIKE ?) LIMIT 8");
$stmt->execute([$like, $like, $like]);
$rows = $stmt->fetchAll();

$out = [];
foreach ($rows as $r) {
    $out[] = [
        'slug' => $r['slug'],
        'name' => tField($r, 'name'),
        'image' => url($r['main_image'] ?: 'assets/images/logo.png'),
    ];
}
echo json_encode($out);
