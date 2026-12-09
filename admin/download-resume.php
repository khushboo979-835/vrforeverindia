<?php
require_once __DIR__ . '/includes/auth.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = getDB()->prepare("SELECT resume_path FROM job_applications WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row || empty($row['resume_path'])) {
    die('Resume not found.');
}

$file = ROOT_PATH . '/' . $row['resume_path'];
if (!file_exists($file)) {
    die('File missing on server.');
}

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
header('Content-Length: ' . filesize($file));
readfile($file);
exit;
