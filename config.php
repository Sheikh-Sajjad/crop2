<?php
/**
 * Agrimo Auth + Community (XAMPP defaults)
 * Put folder in: C:\xampp\htdocs\agrimo-auth
 * Open: http://localhost/agrimo-auth/
 */

declare(strict_types=1);

// ===== Database (XAMPP default) =====
const DB_HOST = 'localhost';
const DB_NAME = 'agrimo';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

// ===== App =====
const APP_NAME = 'Agrimo';
const APP_BASE_URL = 'http://localhost/agrimo-auth';
const SESSION_NAME = 'agrimo_session';

// ===== Admin login (hardcoded) =====
const ADMIN_EMAIL = 'admin@gmail.com';
const ADMIN_PASSWORD = 'admin';

// ===== Security secrets (CHANGE THESE before putting online) =====
// Use long random strings (32+ chars). Do NOT share.
const PASSWORD_PEPPER = 'CHANGE_ME__password_pepper_use_a_long_random_string_32+chars';
const OTP_PEPPER      = 'CHANGE_ME__otp_pepper_use_a_long_random_string_32+chars';
const CSRF_KEY        = 'CHANGE_ME__csrf_key_use_a_long_random_string_32+chars';

// ===== Manual password hashing (PBKDF2) =====
const PBKDF2_ITERATIONS = 200000; // 200k
const PBKDF2_LENGTH     = 64;     // bytes (stored as hex)

// ===== OTP =====
const OTP_LENGTH = 6;
const OTP_TTL_MINUTES = 10;
const OTP_MAX_ATTEMPTS = 5;

// ===== Email rules =====
// true => ONLY allow gmail.com
// false => allow any email, but the domain must be real (DNS MX/A check)
const ONLY_GMAIL = false;

// ===== Email sending =====
// On localhost, PHP mail() usually does not work. Best option is SMTP + PHPMailer.
const SMTP_ENABLED = false; // set true after installing PHPMailer with Composer
const SMTP_HOST = 'smtp.gmail.com';
const SMTP_PORT = 587;
const SMTP_USERNAME = 'your@gmail.com';
const SMTP_PASSWORD = 'your_gmail_app_password';
const SMTP_FROM_EMAIL = 'your@gmail.com';
const SMTP_FROM_NAME  = 'Agrimo Support';

// ===== Dev helper =====
// If SMTP is off or email fails, OTP will be written to storage/otp.log so you can test.
const DEV_LOG_OTP = true;
const OTP_LOG_FILE = __DIR__ . '/storage/otp.log';

// ===== Upload limits =====
const UPLOAD_MAX_FILES = 4;                 // max images per post/comment
const UPLOAD_MAX_BYTES = 2 * 1024 * 1024;   // 2MB each
const UPLOAD_ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp'];

