<?php
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

$name = sanitizeInput($_POST['name'] ?? '');
$email = sanitizeInput($_POST['email'] ?? '');
$phone = sanitizeInput($_POST['phone'] ?? '');
$service = sanitizeInput($_POST['service'] ?? '');
$preferred_date = sanitizeInput($_POST['preferred_date'] ?? '');
$message = sanitizeInput($_POST['message'] ?? '');

if (empty($name) || empty($email)) {
    echo json_encode(['success' => false, 'error' => 'Name and email are required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Invalid email address']);
    exit;
}

// Save to database if available
if ($pdo) {
    try {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, service, preferred_date, message, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$name, $email, $phone, $service, $preferred_date, $message]);
    } catch (Exception $e) {
        // Continue even if DB fails
    }
}

// Send notification
sendNotification($_POST);

echo json_encode(['success' => true, 'message' => 'Thank you for your request. We will contact you shortly.']);
