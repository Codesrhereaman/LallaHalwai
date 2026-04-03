<?php
// ─── TIMEZONE FIX ───────────────────────────────────────────────────────────
// Must be set FIRST before any date() or DB calls
date_default_timezone_set('Asia/Kolkata');  // IST = UTC+5:30

// ─── DATABASE CONFIG ────────────────────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_NAME',    'lalla_halwai');
define('DB_USER',    'aman');
define('DB_PASS',    'Amanoh@9368');
define('DB_CHARSET', 'utf8mb4');

// ─── SITE CONFIG ────────────────────────────────────────────────────────────
define('SITE_NAME',  'Lalla Halwai');
define('SITE_URL',   'http://localhost:8080/LallaHalwai');
define('ADMIN_EMAIL','admin@lallahalwai.com');
define('CURRENCY',   '₹');

// ─── RAZORPAY CONFIG ────────────────────────────────────────────────────────
define('RAZORPAY_KEY_ID',     'rzp_test_SYR0snpO7IXXsx');
define('RAZORPAY_KEY_SECRET', 'PobDDsGVIZf4l9azil1OqMr7');

// ─── SESSION CONFIG ──────────────────────────────────────────────────────────
define('SESSION_LIFETIME',  86400);
define('ADMIN_SESSION_KEY', 'lh_admin');
define('USER_SESSION_KEY',  'lh_user');

// ─── MISC ───────────────────────────────────────────────────────────────────
define('FREE_DELIVERY_ABOVE', 599);

// ─── PDO CONNECTION ──────────────────────────────────────────────────────────
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            // FIX: force all values back as strings, prevents int columns
            // stripping leading zeros on fetch
            PDO::ATTR_STRINGIFY_FETCHES  => true,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            // Sync MySQL session timezone to IST so NOW() matches PHP date()
            $pdo->exec("SET time_zone = '+05:30'");
        } catch (PDOException $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Database connection failed']);
            exit;
        }
    }
    return $pdo;
}

// ─── HELPER FUNCTIONS ────────────────────────────────────────────────────────
function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function sanitize(string $val): string {
    return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
}

function isLoggedIn(): bool {
    return !empty($_SESSION[USER_SESSION_KEY]);
}

function isAdminLoggedIn(): bool {
    return !empty($_SESSION[ADMIN_SESSION_KEY]) &&
           ($_SESSION[ADMIN_SESSION_KEY]['role'] ?? '') === 'admin';
}

function requireAdmin(): void {
    if (!isAdminLoggedIn()) {
        header('Location: ' . SITE_URL . '/php/admin/login.php');
        exit;
    }
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        jsonResponse(['success' => false, 'error' => 'Not authenticated'], 401);
    }
}

function currentUser(): ?array {
    return $_SESSION[USER_SESSION_KEY] ?? null;
}

function currentAdmin(): ?array {
    return $_SESSION[ADMIN_SESSION_KEY] ?? null;
}

// ─── CSRF ────────────────────────────────────────────────────────────────────
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        jsonResponse(['success' => false, 'error' => 'Invalid CSRF token'], 403);
    }
}

// ─── OTP FUNCTIONS ───────────────────────────────────────────────────────────

function generateOTP(int $length = 6): string {
    // FIX: always returns a zero-padded STRING like "034521", never an int
    return str_pad((string)random_int(0, (int)(pow(10, $length) - 1)), $length, '0', STR_PAD_LEFT);
}

function createOTP(string $email): string {
    $db       = getDB();
    $otp_code = generateOTP(6);   // e.g. "034521" — always 6 chars
    $expires  = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    // Delete any old OTPs for this email first
    $db->prepare('DELETE FROM otp_verification WHERE email = ?')->execute([$email]);

    // FIX: cast otp_code explicitly to string in the INSERT
    // Make sure your DB column is VARCHAR(6) not INT — see note below
    $stmt = $db->prepare(
        'INSERT INTO otp_verification (email, otp_code, expires_at, verified, attempt)
         VALUES (?, ?, ?, 0, 0)'
    );
    $stmt->execute([$email, (string)$otp_code, $expires]);

    return $otp_code;
}

function verifyOTP(string $email, string $otp_code): bool {
    $db = getDB();

    // FIX: trim both sides to eliminate any whitespace/newline sneaking in
    $email    = trim($email);
    $otp_code = trim($otp_code);

    // FIX: use CAST in SQL so even if column is INT it compares as string
    $stmt = $db->prepare('
        SELECT id FROM otp_verification
        WHERE email = ?
          AND CAST(otp_code AS CHAR) = ?
          AND expires_at > NOW()
          AND verified = 0
          AND attempt < 5
        LIMIT 1
    ');
    $stmt->execute([$email, $otp_code]);
    $row = $stmt->fetch();

    if ($row) {
        // Mark verified
        $db->prepare(
            'UPDATE otp_verification SET verified = 1, attempt = attempt + 1
             WHERE id = ?'
        )->execute([$row['id']]);
        return true;
    }

    // Wrong OTP — increment attempt counter so brute force is blocked after 5 tries
    $db->prepare(
        'UPDATE otp_verification SET attempt = attempt + 1
         WHERE email = ? AND expires_at > NOW() AND verified = 0'
    )->execute([$email]);

    return false;
}

function isOTPVerified(string $email): bool {
    $db   = getDB();
    $stmt = $db->prepare('
        SELECT id FROM otp_verification
        WHERE email = ? AND verified = 1 AND expires_at > NOW()
        LIMIT 1
    ');
    $stmt->execute([trim($email)]);
    $row = $stmt->fetch();

    if ($row) {
        // Consume it — single use only
        $db->prepare('DELETE FROM otp_verification WHERE id = ?')->execute([$row['id']]);
        return true;
    }
    return false;
}

// ─── EMAIL (basic mail() — swap for PHPMailer in production) ─────────────────
function sendOTP(string $email, string $otp_code): bool {
    $subject = 'Lalla Halwai – Email Verification OTP';
    $message = "
    <html><head>
    <style>
      body{font-family:Arial,sans-serif;}
      .wrap{max-width:560px;margin:0 auto;padding:20px;}
      .hdr{background:linear-gradient(135deg,#6B1226,#E8751A);color:#fff;padding:20px;text-align:center;border-radius:8px 8px 0 0;}
      .body{background:#f9f9f9;padding:28px;border-radius:0 0 8px 8px;}
      .box{background:#fff;border:2px solid #C9920A;padding:20px;text-align:center;margin:20px 0;border-radius:8px;}
      .code{font-size:34px;font-weight:700;color:#6B1226;letter-spacing:8px;}
      .note{color:#999;font-size:13px;margin-top:6px;}
      .footer{color:#aaa;font-size:11px;text-align:center;margin-top:18px;}
    </style>
    </head><body>
    <div class='wrap'>
      <div class='hdr'><h2>🪔 Lalla Halwai</h2><p>Email Verification</p></div>
      <div class='body'>
        <p>Hello,</p>
        <p>Use the OTP below to verify your email address. It is valid for <strong>10 minutes</strong>.</p>
        <div class='box'>
          <div class='code'>$otp_code</div>
          <div class='note'>Valid for 10 minutes · Do not share this code</div>
        </div>
        <p>If you didn't request this, please ignore this email.</p>
        <p>— Lalla Halwai Team</p>
        <div class='footer'>© 2026 Lalla Halwai. All rights reserved.</div>
      </div>
    </div>
    </body></html>";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . ADMIN_EMAIL . "\r\n";

    return mail($email, $subject, $message, $headers);
}

// ─── SESSION START ───────────────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}