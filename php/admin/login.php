<?php
require_once __DIR__ . '/../config.php';

// Already logged in
if (isAdminLoggedIn()) {
    header('Location: index.php'); exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';

    $db   = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email=? AND role='admin' AND is_active=1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION[ADMIN_SESSION_KEY] = [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => 'admin',
        ];
        header('Location: index.php'); exit;
    } else {
        $error = 'Invalid email or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login – Lalla Halwai</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; background: #1a0a05; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
  .box { background: #fff; border-radius: 16px; padding: 48px 40px; width: 380px; box-shadow: 0 20px 60px rgba(0,0,0,0.5); }
  .logo { text-align: center; margin-bottom: 32px; }
  .logo-icon { font-size: 3rem; }
  .logo h1 { font-size: 1.6rem; color: #6B1226; margin-top: 8px; }
  .logo p { font-size: 0.8rem; color: #999; letter-spacing: 0.1em; }
  label { display: block; font-size: 0.82rem; font-weight: 600; color: #444; margin-bottom: 6px; }
  input { width: 100%; padding: 11px 14px; border: 1.5px solid #e0d0c0; border-radius: 8px; font-size: 0.9rem; outline: none; transition: border-color 0.2s; margin-bottom: 18px; }
  input:focus { border-color: #C9920A; }
  .btn { width: 100%; padding: 13px; background: linear-gradient(135deg, #6B1226, #E8751A); color: #fff; border: none; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; letter-spacing: 0.04em; }
  .btn:hover { opacity: 0.9; }
  .error { background: #fee; border: 1px solid #f99; color: #c00; padding: 10px 14px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 18px; }
  .back { text-align: center; margin-top: 20px; font-size: 0.82rem; color: #999; }
  .back a { color: #6B1226; text-decoration: none; }
</style>
</head>
<body>
<div class="box">
  <div class="logo">
    <div class="logo-icon">🪔</div>
    <h1>Lalla Halwai</h1>
    <p>ADMIN PANEL</p>
  </div>
  <?php if ($error): ?>
    <div class="error">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="POST">
    <label>Email Address</label>
    <input type="email" name="email" required placeholder="admin@lallahalwai.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <label>Password</label>
    <input type="password" name="password" required placeholder="••••••••">
    <button class="btn" type="submit">Login to Admin Panel</button>
  </form>
  <div class="back"><a href="../../lalla-halwai.php">← Back to Store</a></div>
</div>
</body>
</html>