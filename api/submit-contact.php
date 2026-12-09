<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/mailer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

if (!empty($_POST['website'])) {
    echo json_encode(['success' => true, 'message' => 'Thank you for your inquiry.']);
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Security token expired. Please refresh the page.']);
    exit;
}

$ip = get_client_ip();
if (!check_rate_limit('contact_inquiries', $ip)) {
    echo json_encode(['success' => false, 'message' => 'Too many submissions. Please try again later.']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? 'General Inquiry');
$product = trim($_POST['product_interest'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[6-9]\d{9}$/', $phone) || $message === '') {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields with valid details.']);
    exit;
}

$stmt = getDB()->prepare("INSERT INTO contact_inquiries (name, email, phone, subject, product_interest, message, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$name, $email, $phone, $subject, $product, $message, $ip]);

send_admin_notification(
    "New Contact Inquiry from {$name}",
    "<p><strong>Name:</strong> " . e($name) . "</p><p><strong>Phone:</strong> " . e($phone) . "</p><p><strong>Email:</strong> " . e($email) . "</p><p><strong>Product:</strong> " . e($product) . "</p><p><strong>Message:</strong> " . nl2br(e($message)) . "</p>"
);

echo json_encode(['success' => true, 'message' => 'Thank you! Your inquiry has been received. Our team will contact you shortly.']);
