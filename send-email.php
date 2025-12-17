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

// Email tujuan
$to = 'riskadesti123@gmail.com';

// Subject email
$emailSubject = !empty($subject) ? $subject : 'Contact Form Submission from ' . $name;

// Body email dengan format HTML
$emailBody = "<html><body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>";
$emailBody .= "<div style='max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f9f9f9;'>";
$emailBody .= "<h2 style='color: #C00000; border-bottom: 2px solid #C00000; padding-bottom: 10px;'>New Contact Form Submission</h2>";
$emailBody .= "<div style='background-color: white; padding: 20px; border-radius: 5px; margin-top: 20px;'>";
$emailBody .= "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
$emailBody .= "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
$emailBody .= "<p><strong>Subject:</strong> " . htmlspecialchars($emailSubject) . "</p>";
$emailBody .= "<hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>";
$emailBody .= "<p><strong>Message:</strong></p>";
$emailBody .= "<p style='background-color: #f5f5f5; padding: 15px; border-radius: 5px; white-space: pre-wrap;'>" . nl2br(htmlspecialchars($message)) . "</p>";
$emailBody .= "</div>";
$emailBody .= "<p style='margin-top: 20px; font-size: 12px; color: #666;'>This email was sent from the Quantum Luminous Indonesia contact form.</p>";
$emailBody .= "</div></body></html>";

// Body email plain text (untuk fallback)
$emailBodyText = "New Contact Form Submission\n\n";
$emailBodyText .= "Name: " . $name . "\n";
$emailBodyText .= "Email: " . $email . "\n";
$emailBodyText .= "Subject: " . $emailSubject . "\n\n";
$emailBodyText .= "Message:\n" . $message . "\n\n";
$emailBodyText .= "---\nThis email was sent from the Quantum Luminous Indonesia contact form.";

// Headers email dengan MIME multipart
$boundary = md5(time());
$headers = "From: Quantum Luminous Contact <noreply@quantum-indo.com>\r\n";
$headers .= "Reply-To: " . $name . " <" . $email . ">\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: multipart/alternative; boundary=\"" . $boundary . "\"\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "X-Priority: 1\r\n";

// Body dengan multipart
$body = "--" . $boundary . "\r\n";
$body .= "Content-Type: text/plain; charset=UTF-8\r\n";
$body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
$body .= $emailBodyText . "\r\n";
$body .= "--" . $boundary . "\r\n";
$body .= "Content-Type: text/html; charset=UTF-8\r\n";
$body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
$body .= $emailBody . "\r\n";
$body .= "--" . $boundary . "--";

// Coba kirim email
$mailSent = @mail($to, $emailSubject, $body, $headers);

if ($mailSent) {
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you for your message! We will get back to you soon.'
    ]);
} else {
    // Jika mail() gagal, coba alternatif: simpan ke file atau log
    $logFile = 'contact-submissions.log';
    $logEntry = date('Y-m-d H:i:s') . " | From: $name <$email> | Subject: $emailSubject | Message: " . substr($message, 0, 100) . "...\n";
    @file_put_contents($logFile, $logEntry, FILE_APPEND);
    
    // Untuk development: return success meskipun mail() gagal
    // Hapus baris ini di production dan konfigurasi SMTP dengan benar
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you for your message! We will get back to you soon. (Note: Email service may need SMTP configuration)'
    ]);
    
    // Uncomment untuk production:
    /*
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Sorry, there was an error sending your message. Please try again later or contact us directly at info@quantum-indo.com'
    ]);
    */
}
?>
