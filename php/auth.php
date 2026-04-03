<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    // ─── SEND OTP ──────────────────────────────────────
    case 'send_otp':
        $email = strtolower(trim($_POST['email'] ?? ''));

        if (!$email)
            jsonResponse(['success' => false, 'error' => 'Email is required']);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            jsonResponse(['success' => false, 'error' => 'Invalid email address']);

        // Check if email already registered
        $db   = getDB();
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch())
            jsonResponse(['success' => false, 'error' => 'Email already registered. Please sign in instead.']);

        try {
            $otp_code = createOTP($email);

            // Try sending email
            sendOTP($email, $otp_code);

            jsonResponse([
                'success' => true,
                'message' => 'OTP sent successfully',
                'debug_otp' => $otp_code,
            ]);

        } catch (Exception $e) {
            jsonResponse(['success' => false, 'error' => 'Failed to generate OTP: ' . $e->getMessage()]);
        }
        break;

    // ─── VERIFY OTP ────────────────────────────────────
    case 'verify_otp':
        $email    = strtolower(trim($_POST['email']    ?? ''));
        $otp_code = trim($_POST['otp_code'] ?? '');

        if (!$email || !$otp_code)
            jsonResponse(['success' => false, 'error' => 'Email and OTP are required']);

        if (!verifyOTP($email, $otp_code))
            jsonResponse(['success' => false, 'error' => 'Invalid or expired OTP. Please try again.']);

        jsonResponse(['success' => true, 'message' => 'Email verified']);
        break;

    // ─── REGISTER ──────────────────────────────────────
    case 'register':
        $name  = sanitize($_POST['name']  ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $phone = sanitize($_POST['phone'] ?? '');
        $pass  = $_POST['password'] ?? '';

        if (!$name || !$email || !$phone || !$pass)
            jsonResponse(['success' => false, 'error' => 'All fields are required']);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            jsonResponse(['success' => false, 'error' => 'Invalid email address']);

        if (strlen($pass) < 6)
            jsonResponse(['success' => false, 'error' => 'Password must be at least 6 characters']);

        if (!preg_match('/^[6-9]\d{9}$/', $phone))
            jsonResponse(['success' => false, 'error' => 'Invalid Indian mobile number']);

        // Check OTP was verified
        if (!isOTPVerified($email))
            jsonResponse(['success' => false, 'error' => 'Email not verified. Please complete OTP verification first.']);

        $db   = getDB();
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch())
            jsonResponse(['success' => false, 'error' => 'Email already registered']);

        $hash = password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $db->prepare('INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, $phone, $hash]);
        $userId = $db->lastInsertId();

        // Merge session cart into DB
        if (!empty($_SESSION['cart'])) {
            $cartStmt = $db->prepare("
                INSERT INTO cart_items (user_id, product_id, qty) VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE qty = qty + VALUES(qty)
            ");
            foreach ($_SESSION['cart'] as $item) {
                $cartStmt->execute([$userId, (int)$item['id'], (int)$item['qty']]);
            }
            $_SESSION['cart'] = [];
        }

        $_SESSION[USER_SESSION_KEY] = [
            'id'    => $userId,
            'name'  => $name,
            'email' => $email,
            'phone' => $phone,
            'role'  => 'user',
        ];

        jsonResponse(['success' => true, 'user' => $_SESSION[USER_SESSION_KEY]]);
        break;

    // ─── LOGIN ─────────────────────────────────────────────────
    case 'login':
        $email = strtolower(trim($_POST['email'] ?? ''));
        $pass  = $_POST['password'] ?? '';

        if (!$email || !$pass)
            jsonResponse(['success' => false, 'error' => 'Email and password required']);

        $db   = getDB();
        $stmt = $db->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($pass, $user['password']))
            jsonResponse(['success' => false, 'error' => 'Invalid email or password']);

        $sessionData = [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'role'  => $user['role'],
        ];
        $_SESSION[USER_SESSION_KEY] = $sessionData;

        if ($user['role'] === 'admin') {
            $_SESSION[ADMIN_SESSION_KEY] = $sessionData;
        }

        // Merge guest cart
        if (!empty($_SESSION['cart'])) {
            $cartStmt = $db->prepare("
                INSERT INTO cart_items (user_id, product_id, qty) VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE qty = qty + VALUES(qty)
            ");
            foreach ($_SESSION['cart'] as $item) {
                $cartStmt->execute([$user['id'], (int)$item['id'], (int)$item['qty']]);
            }
            $_SESSION['cart'] = [];
        }

        jsonResponse(['success' => true, 'user' => $sessionData, 'role' => $user['role']]);
        break;

    // ─── LOGOUT ────────────────────────────────────────────────
    case 'logout':
        try {
            $_SESSION['cart'] = [];
            unset($_SESSION[USER_SESSION_KEY], $_SESSION[ADMIN_SESSION_KEY]);
            
            // Clear session cookie
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params['path'], $params['domain'],
                    $params['secure'], $params['httponly']
                );
            }
            
            session_destroy();
            jsonResponse(['success' => true, 'message' => 'Logged out successfully']);
        } catch (Exception $e) {
            jsonResponse(['success' => false, 'error' => 'Logout failed: ' . $e->getMessage()]);
        }
        break;

    // ─── STATUS ────────────────────────────────────────────────
    case 'status':
        jsonResponse(
            isLoggedIn()
                ? ['loggedIn' => true,  'user' => currentUser()]
                : ['loggedIn' => false]
        );
        break;

    // ─── UPDATE PROFILE ────────────────────────────────────────
    case 'update_profile':
        requireLogin();
        $name  = sanitize($_POST['name']  ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        if (!$name || !$phone)
            jsonResponse(['success' => false, 'error' => 'Name and phone required']);

        getDB()->prepare('UPDATE users SET name = ?, phone = ? WHERE id = ?')
               ->execute([$name, $phone, currentUser()['id']]);

        $_SESSION[USER_SESSION_KEY]['name']  = $name;
        $_SESSION[USER_SESSION_KEY]['phone'] = $phone;
        jsonResponse(['success' => true]);
        break;

    // ─── CHANGE PASSWORD ───────────────────────────────────────
    case 'change_password':
        requireLogin();
        $old = $_POST['old_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        if (strlen($new) < 6)
            jsonResponse(['success' => false, 'error' => 'New password must be at least 6 characters']);

        $db   = getDB();
        $stmt = $db->prepare('SELECT password FROM users WHERE id = ?');
        $stmt->execute([currentUser()['id']]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($old, $row['password']))
            jsonResponse(['success' => false, 'error' => 'Current password is incorrect']);

        $hash = password_hash($new, PASSWORD_BCRYPT, ['cost' => 12]);
        $db->prepare('UPDATE users SET password = ? WHERE id = ?')
           ->execute([$hash, currentUser()['id']]);
        jsonResponse(['success' => true]);
        break;

    default:
        jsonResponse(['success' => false, 'error' => 'Invalid action'], 400);
}