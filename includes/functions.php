<?php
// GPLuxe - Helper Functions

function getTestimonials($pdo) {
    if (!$pdo) return [];
    try {
        $stmt = $pdo->query("SELECT * FROM testimonials WHERE active = 1 ORDER BY created_at DESC LIMIT 6");
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

function getPortfolio($pdo) {
    if (!$pdo) return [];
    try {
        $stmt = $pdo->query("SELECT * FROM portfolio WHERE active = 1 ORDER BY year DESC, created_at DESC LIMIT 6");
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function sendNotification($data) {
    // Configure your email here
    $to = "consultation@gpluxe.com";
    $subject = "New Consultation Request - " . sanitizeInput($data['name']);

    $message = "New consultation request received:

";
    $message .= "Name: " . sanitizeInput($data['name']) . "
";
    $message .= "Email: " . sanitizeInput($data['email']) . "
";
    $message .= "Phone: " . sanitizeInput($data['phone'] ?? 'N/A') . "
";
    $message .= "Service: " . sanitizeInput($data['service'] ?? 'Not specified') . "
";
    $message .= "Preferred Date: " . sanitizeInput($data['preferred_date'] ?? 'Not specified') . "
";
    $message .= "Message: " . sanitizeInput($data['message'] ?? 'No message') . "
";
    $message .= "Submitted: " . date('Y-m-d H:i:s') . "
";

    $headers = "From: noreply@gpluxe.com
";
    $headers .= "Reply-To: " . sanitizeInput($data['email']) . "
";

    @mail($to, $subject, $message, $headers);
}
