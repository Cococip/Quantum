<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Hanya izinkan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Ambil data dari form
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : 'No Subject';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validasi input
if (empty($name) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

// Validasi email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email format.']);
    exit;
}

// ============================================
// KONFIGURASI SMTP GMAIL
// ============================================
// Untuk menggunakan ini, Anda perlu:
// 1. Buat App Password di Gmail (https://myaccount.google.com/apppasswords)
// 2. Ganti SMTP_USER dan SMTP_PASS di bawah dengan email dan App Password Gmail Anda

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com'); // GANTI dengan email Gmail Anda
define('SMTP_PASS', 'your-app-password'); // GANTI dengan App Password Gmail Anda
define('SMTP_FROM_EMAIL', 'your-email@gmail.com'); // GANTI dengan email Gmail Anda
define('SMTP_FROM_NAME', 'Quantum Luminous Contact Form');

// Email tujuan
$to = 'riskadesti123@gmail.com';

// Subject email
$emailSubject = !empty($subject) ? $subject : 'Contact Form Submission from ' . $name;

// Body email
$emailBody = "You have received a new message from the contact form.\n\n";
$emailBody .= "Name: " . $name . "\n";
$emailBody .= "Email: " . $email . "\n";
$emailBody .= "Subject: " . $emailSubject . "\n\n";
$emailBody .= "Message:\n" . $message . "\n";

// Fungsi untuk mengirim email via SMTP
function sendSMTP($to, $subject, $message, $fromEmail, $fromName) {
    $smtp = fsockopen(SMTP_HOST, SMTP_PORT, $errno, $errstr, 30);
    
    if (!$smtp) {
        return ['success' => false, 'error' => "Connection failed: $errstr ($errno)"];
    }
    
    $response = fgets($smtp, 515);
    
    // EHLO
    fputs($smtp, "EHLO " . SMTP_HOST . "\r\n");
    $response = fgets($smtp, 515);
    
    // STARTTLS
    fputs($smtp, "STARTTLS\r\n");
    $response = fgets($smtp, 515);
    
    // Enable crypto
    stream_socket_enable_crypto($smtp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
    
    // EHLO lagi setelah TLS
    fputs($smtp, "EHLO " . SMTP_HOST . "\r\n");
    $response = fgets($smtp, 515);
    
    // AUTH LOGIN
    fputs($smtp, "AUTH LOGIN\r\n");
    $response = fgets($smtp, 515);
    
    // Username
    fputs($smtp, base64_encode(SMTP_USER) . "\r\n");
    $response = fgets($smtp, 515);
    
    // Password
    fputs($smtp, base64_encode(SMTP_PASS) . "\r\n");
    $response = fgets($smtp, 515);
    
    // MAIL FROM
    fputs($smtp, "MAIL FROM: <" . SMTP_FROM_EMAIL . ">\r\n");
    $response = fgets($smtp, 515);
    
    // RCPT TO
    fputs($smtp, "RCPT TO: <" . $to . ">\r\n");
    $response = fgets($smtp, 515);
    
    // DATA
    fputs($smtp, "DATA\r\n");
    $response = fgets($smtp, 515);
    
    // Email headers dan body
    $emailData = "From: " . $fromName . " <" . $fromEmail . ">\r\n";
    $emailData .= "To: <" . $to . ">\r\n";
    $emailData .= "Subject: " . $subject . "\r\n";
    $emailData .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $emailData .= "\r\n";
    $emailData .= $message . "\r\n";
    $emailData .= ".\r\n";
    
    fputs($smtp, $emailData);
    $response = fgets($smtp, 515);
    
    // QUIT
    fputs($smtp, "QUIT\r\n");
    fclose($smtp);
    
    if (strpos($response, '250') === 0) {
        return ['success' => true];
    } else {
        return ['success' => false, 'error' => $response];
    }
}

// Cek apakah konfigurasi SMTP sudah diisi
if (SMTP_USER === 'your-email@gmail.com' || SMTP_PASS === 'your-app-password') {
    // Jika belum dikonfigurasi, gunakan mail() biasa
    $headers = "From: " . $name . " <" . $email . ">\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    $mailSent = @mail($to, $emailSubject, $emailBody, $headers);
    
    if ($mailSent) {
        echo json_encode([
            'success' => true, 
            'message' => 'Thank you for your message! We will get back to you soon.'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false, 
            'message' => 'Email service not configured. Please configure SMTP settings in send-email-smtp.php or contact administrator.'
        ]);
    }
} else {
    // Gunakan SMTP
    $result = sendSMTP($to, $emailSubject, $emailBody, SMTP_FROM_EMAIL, SMTP_FROM_NAME);
    
    if ($result['success']) {
        echo json_encode([
            'success' => true, 
            'message' => 'Thank you for your message! We will get back to you soon.'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false, 
            'message' => 'Sorry, there was an error sending your message: ' . (isset($result['error']) ? $result['error'] : 'Unknown error')
        ]);
    }
}
?>


