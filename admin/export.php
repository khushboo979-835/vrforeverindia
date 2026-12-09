<?php
require_once __DIR__ . '/includes/auth.php';
$db = getDB();
$type = $_GET['type'] ?? 'contact';

if ($type === 'distributor') {
    $rows = $db->query("SELECT id, name, firm_name, phone, email, state, district, city, gst_no, status, created_at FROM distributor_inquiries ORDER BY id DESC")->fetchAll();
    $filename = 'distributor-leads-' . date('Ymd') . '.csv';
} elseif ($type === 'applications') {
    $rows = $db->query("SELECT a.id, j.title_en AS job, a.name, a.email, a.phone, a.qualification, a.experience, a.current_location, a.status, a.created_at FROM job_applications a JOIN jobs j ON j.id=a.job_id ORDER BY a.id DESC")->fetchAll();
    $filename = 'job-applications-' . date('Ymd') . '.csv';
} else {
    $rows = $db->query("SELECT id, name, email, phone, subject, product_interest, message, status, created_at FROM contact_inquiries ORDER BY id DESC")->fetchAll();
    $filename = 'contact-leads-' . date('Ymd') . '.csv';
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
$out = fopen('php://output', 'w');
if (!empty($rows)) {
    fputcsv($out, array_keys($rows[0]));
    foreach ($rows as $r) {
        fputcsv($out, $r);
    }
}
fclose($out);
exit;
