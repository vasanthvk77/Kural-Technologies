<?php
/**
 * Contact Form Handler for Kural Technologies
 * Handles Email notification and Database storage
 */

require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $name = strip_tags(trim($_POST["name"]));
    $name = str_replace(array("\r","\n"),array(" "," "),$name);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone = strip_tags(trim($_POST["phone"]));
    $subject_line = strip_tags(trim($_POST["subject"]));
    $message = trim($_POST["message"]);

    // Validate data
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Please complete the form and try again."]);
        exit;
    }

    // 1. Store in Database
    $db = getDbConnection();
    $db_saved = false;
    if ($db) {
        try {
            $stmt = $db->prepare("INSERT INTO ContactSubmissions (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
            $db_saved = $stmt->execute([$name, $email, $phone, $subject_line, $message]);
        } catch (Exception $e) {
            error_log("Database Error: " . $e->getMessage());
            // We continue even if DB fails, as email might still work
        }
    }

    // 2. Send Email
    $recipient = $_ENV['MAIL_RECIPIENT'] ?? "info@kuraltechnologies.com";
    $subject = "New Contact from $name: $subject_line";
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Phone: $phone\n\n";
    $email_content .= "Subject: $subject_line\n\n";
    $email_content .= "Message:\n$message\n";

    // 2. Send Email using SMTP
    require_once 'mailer.php';
    
    $smtp_host = $_ENV['SMTP_HOST'] ?? '';
    $smtp_port = $_ENV['SMTP_PORT'] ?? 587;
    $smtp_user = $_ENV['SMTP_USER'] ?? '';
    $smtp_pass = $_ENV['SMTP_PASS'] ?? '';
    $from_name = $_ENV['MAIL_SENDER_NAME'] ?? 'Kural Tech';

    $mailer = new SimpleSMTP($smtp_host, $smtp_port, $smtp_user, $smtp_pass);
    $email_sent = $mailer->send($recipient, $subject, $email_content, $from_name);

    // 3. Response
    if ($email_sent || $db_saved) {
        $msg = "Thank you! Your message has been sent.";
        if (!$db_saved) {
            $msg .= " (Notification sent, but failed to save to database)";
        }
        if (!$email_sent) {
            $msg = "Message saved to database, but email notification failed. Please check SMTP settings.";
        }
        echo json_encode(["status" => "success", "message" => $msg]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Oops! Something went wrong. We could not save your message or send an email."]);
    }
} else {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
