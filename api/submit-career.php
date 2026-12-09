<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/mailer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

if (!empty($_POST['website'])) {
    echo json_encode(['success' => true, 'message' => 'Application received.']);
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Security token expired. Please refresh the page.']);
    exit;
}

$ip = get_client_ip();
if (!check_rate_limit('job_applications', $ip)) {
    echo json_encode(['success' => false, 'message' => 'Too many submissions. Please try again later.']);
    exit;
}

$jobId = (int)($_POST['job_id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$qual = trim($_POST['qualification'] ?? '');
$exp = trim($_POST['experience'] ?? '');
$loc = trim($_POST['current_location'] ?? '');
$note = trim($_POST['cover_note'] ?? '');

if ($jobId <= 0 || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[6-9]\d{9}$/', $phone) || $qual === '' || $exp === '' || $loc === '') {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields with valid details.']);
    exit;
}

if (empty($_FILES['resume'])) {
    echo json_encode(['success' => false, 'message' => 'Please upload your resume (PDF/DOC/DOCX).']);
    exit;
}

$upload = upload_resume($_FILES['resume']);
if (!$upload['success']) {
    echo json_encode(['success' => false, 'message' => $upload['error']]);
    exit;
}

$stmt = getDB()->prepare("INSERT INTO job_applications (job_id, name, email, phone, qualification, experience, current_location, cover_note, resume_path, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$jobId, $name, $email, $phone, $qual, $exp, $loc, $note, $upload['path'], $ip]);

send_admin_notification(
    "New Job Application from {$name}",
    "<p><strong>Applicant:</strong> " . e($name) . "</p><p><strong>Email:</strong> " . e($email) . "</p><p><strong>Phone:</strong> " . e($phone) . "</p><p><strong>Experience:</strong> " . e($exp) . "</p>"
);

echo json_encode(['success' => true, 'message' => 'Your job application has been submitted successfully!']);
