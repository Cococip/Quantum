<?php
/**
 * Konfigurasi Email
 * 
 * Untuk menggunakan SMTP Gmail:
 * 1. Buat App Password di Gmail: https://myaccount.google.com/apppasswords
 * 2. Isi konfigurasi di bawah ini
 * 3. Set USE_SMTP = true
 */

// Email tujuan (penerima)
define('EMAIL_TO', 'riskadesti123@gmail.com');

// Gunakan SMTP? (true/false)
// Set false untuk menggunakan mail() PHP biasa
define('USE_SMTP', false);

// Konfigurasi SMTP Gmail
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls'); // 'tls' atau 'ssl'
define('SMTP_USER', 'your-email@gmail.com'); // Ganti dengan email Gmail Anda
define('SMTP_PASS', 'your-app-password'); // Ganti dengan App Password Gmail Anda
define('SMTP_FROM_EMAIL', 'your-email@gmail.com'); // Email pengirim
define('SMTP_FROM_NAME', 'Quantum Luminous Contact Form');

// Fallback: Simpan ke file jika email gagal terkirim
define('SAVE_TO_FILE', true);
define('LOG_FILE', 'contact-submissions.log');
?>


