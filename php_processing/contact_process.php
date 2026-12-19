<?php
require_once '../php_includes/config.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_response(false, "Invalid request method.", [], 405);
}

$name = trim($_POST['contactName'] ?? '');
$email = trim($_POST['contactEmail'] ?? '');
$subject = trim($_POST['contactSubject'] ?? '');
$message_body = trim($_POST['contactMessage'] ?? '');

$errors = [];
if (empty($name)) $errors[] = "Name is required.";
if (empty($email)) {
    $errors[] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format.";
}
if (empty($subject)) $errors[] = "Subject is required.";
if (empty($message_body)) $errors[] = "Message is required.";

if (!empty($errors)) {
    json_response(false, implode(" ", $errors), ['errors' => $errors], 400);
}

try {
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;

    $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, subject, message, ip_address) VALUES (:name, :email, :subject, :message, :ip_address)");
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':subject', $subject, PDO::PARAM_STR);
    $stmt->bindParam(':message', $message_body, PDO::PARAM_STR);
    $stmt->bindParam(':ip_address', $ip_address, PDO::PARAM_STR);

    if ($stmt->execute()) {

        $admin_email = "justinboakye3@gmail.com"; 
        $email_subject_to_admin = "New Contact Form Submission: " . escape_html($subject);
        $email_body_to_admin = "You have received a new message from the FoodFusion contact form:\n\n";
        $email_body_to_admin .= "Name: " . escape_html($name) . "\n";
        $email_body_to_admin .= "Email: " . escape_html($email) . "\n";
        $email_body_to_admin .= "Subject: " . escape_html($subject) . "\n";
        $email_body_to_admin .= "Message:\n" . escape_html($message_body) . "\n";
        $headers = "From: FoodFusion Contact Form <noreply@" . ($_SERVER['HTTP_HOST'] ?? 'foodfusion.com') . ">\r\n";
        $headers .= "Reply-To: " . escape_html($email) . "\r\n";
        @mail($admin_email, $email_subject_to_admin, $email_body_to_admin, $headers);

        json_response(true, "Thank you, " . escape_html($name) . "! Your message has been received. We'll get back to you shortly if a response is needed.");
    } else {
        error_log("Contact form DB Error: " . implode(";", $stmt->errorInfo()));
        json_response(false, "Sorry, there was an error submitting your message. Please try again.", [], 500);
    }
} catch (PDOException $e) {
    error_log("PDOException in contact_process: " . $e->getMessage());
    json_response(false, "A database error occurred. Please try again later.", [], 500);
}
?>