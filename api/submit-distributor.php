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
if (!check_rate_limit('distributor_inquiries', $ip)) {
    echo json_encode(['success' => false, 'message' => 'Too many submissions. Please try again later.']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$firm = trim($_POST['firm_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$state = trim($_POST['state'] ?? '');
$district = trim($_POST['district'] ?? '');
$city = trim($_POST['city'] ?? '');
$address = trim($_POST['address'] ?? '');
$gst = trim($_POST['gst_no'] ?? '');
$existing = trim($_POST['existing_business'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $firm === '' || !preg_match('/^[6-9]\d{9}$/', $phone) || !filter_var($email, FILTER_VALIDATE_EMAIL) || $state === '' || $district === '' || $city === '' || $address === '') {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields with valid details.']);
    exit;
}

$stmt = getDB()->prepare("INSERT INTO distributor_inquiries (name, firm_name, phone, email, state, district, city, address, gst_no, existing_business, message, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$name, $firm, $phone, $email, $state, $district, $city, $address, $gst, $existing, $message, $ip]);

send_admin_notification(
    "New Distributor Inquiry: {$firm} ({$state})",
    "<p><strong>Name:</strong> " . e($name) . "</p><p><strong>Firm:</strong> " . e($firm) . "</p><p><strong>Phone:</strong> " . e($phone) . "</p><p><strong>Location:</strong> " . e("{$city}, {$district}, {$state}") . "</p>"
);

echo json_encode(['success' => true, 'message' => 'Thank you! Your distributor application has been submitted successfully.']);
