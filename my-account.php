<?php
require_once __DIR__ . '/php/config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user   = currentUser();
$userId = $user['id'];
$tab    = $_GET['tab'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
    
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Account – Lalla Halwai</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="css/file.css">
<script src="script/script.js" defer></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600&family=Noto+Serif+Devanagari:wght@400;600&display=swap" rel="stylesheet">

<style>

/* ── PAGE SHELL ────────────────────────────────────────────── */
.account-page-bg {
  min-height: 100vh;
  background:
    radial-gradient(ellipse at 0% 0%,   rgba(232,117,26,.07) 0%, transparent 55%),
    radial-gradient(ellipse at 100% 100%, rgba(107,18,38,.06)  0%, transparent 55%),
    var(--cream);
}

.account-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 44px 24px 60px;
}

/* ── USER DROPDOWN ─────────────────────────────────────────── */
.user-dropdown-btn {
  position: relative;
  background: linear-gradient(135deg, var(--maroon), #8B1A2F);
  color: var(--white);
  padding: 10px 18px;
  border: none;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
  font-size: 14px;
  display: flex;
  align-items: center;
  gap: 10px;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(107, 18, 38, 0.2);
}

.user-dropdown-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(107, 18, 38, 0.35);
  background: linear-gradient(135deg, #8B1A2F, #6B1226);
}

.user-dropdown-menu {
  position: absolute;
  top: 100%;
  right: 0;
  background: var(--white);
  border: 1.5px solid var(--gold-light);
  border-radius: 12px;
  box-shadow: 0 12px 32px rgba(107, 18, 38, 0.18);
  min-width: 240px;
  margin-top: 10px;
  padding: 0;
  display: none;
  z-index: 1000;
  overflow: hidden;
}

.user-dropdown-menu.show {
  display: block;
  animation: slideDown 0.25s ease;
}

@keyframes slideDown {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}

.dropdown-header {
  padding: 16px;
  background: linear-gradient(135deg, rgba(232, 117, 26, 0.08), rgba(201, 146, 10, 0.06));
  border-bottom: 1px solid var(--cream-dark);
}

.dropdown-user-name {
  font-weight: 700;
  color: var(--maroon);
  display: block;
  font-size: 15px;
  margin-bottom: 4px;
}

.dropdown-user-email {
  font-size: 12px;
  color: var(--text-light);
}

.dropdown-item {
  display: flex;
  align-items: center;
  padding: 12px 16px;
  color: var(--text-dark);
  text-decoration: none;
  font-size: 14px;
  transition: all 0.2s ease;
  gap: 10px;
}

.dropdown-item:hover {
  background: linear-gradient(90deg, rgba(232, 117, 26, 0.12), transparent);
  color: var(--maroon);
  padding-left: 20px;
}

.dropdown-item.danger {
  color: #d32f2f;
  border-top: 1px solid var(--cream-dark);
  margin-top: 4px;
  padding-top: 12px;
}

.dropdown-item.danger:hover {
  background: rgba(211, 47, 47, 0.12);
  padding-left: 20px;
}

.dropdown-item span {
  font-size: 16px;
}

/* ── HERO HEADER ───────────────────────────────────────────── */
.account-header {
  text-align: center;
  margin-bottom: 40px;
  position: relative;
}

.account-header-inner {
  display: inline-block;
  background: linear-gradient(135deg, var(--maroon), #8B1A2F);
  border-radius: 20px;
  padding: 28px 48px;
  box-shadow: 0 8px 32px rgba(107,18,38,.28);
  position: relative;
  overflow: hidden;
}

.account-header-inner::before {
  content: '';
  position: absolute; inset: 0;
  background: repeating-conic-gradient(from 0deg, rgba(240,192,64,.06) 0deg 10deg, transparent 10deg 20deg);
  border-radius: 20px;
}

.account-header h1 {
  font-family: var(--font-display);
  color: var(--gold-light);
  font-size: 32px;
  font-weight: 700;
  margin: 0 0 8px 0;
  position: relative;
  z-index: 1;
  letter-spacing: 0.5px;
}

.account-header p {
  color: rgba(255,255,255,.8);
  font-size: 15px;
  margin: 0;
  position: relative;
  z-index: 1;
  font-weight: 500;
}

/* ── LAYOUT ────────────────────────────────────────────────── */
.account-wrapper {
  display: grid;
  grid-template-columns: 260px 1fr;
  gap: 24px;
  align-items: start;
}

/* ── SIDEBAR ───────────────────────────────────────────────── */
.account-sidebar {
  background: var(--white);
  border-radius: 18px;
  border: 1.5px solid var(--gold-light);
  overflow: hidden;
  box-shadow: 0 4px 24px rgba(107,18,38,.12);
  position: sticky;
  top: 90px;
}

.sidebar-top-bar {
  height: 4px;
  background: linear-gradient(90deg, var(--maroon), var(--saffron), var(--gold-light), var(--saffron), var(--maroon));
}

.sidebar-user-card {
  text-align: center;
  padding: 28px 20px 20px;
  background: linear-gradient(160deg, rgba(107,18,38,.04) 0%, rgba(232,117,26,.04) 100%);
  border-bottom: 1px solid var(--cream-dark);
}

.sidebar-avatar {
  width: 72px;
  height: 72px;
  background: linear-gradient(135deg, var(--maroon), var(--saffron));
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: var(--font-display);
  font-size: 26px;
  font-weight: 700;
  color: var(--white);
  margin: 0 auto 12px;
  box-shadow: 0 4px 16px rgba(107,18,38,.3);
  border: 3px solid var(--gold-light);
  letter-spacing: 1px;
}

.sidebar-name {
  font-weight: 700;
  color: var(--text-dark);
  font-size: 15px;
  margin-bottom: 3px;
}

.sidebar-email {
  font-size: 12px;
  color: var(--text-light);
  word-break: break-all;
}

.sidebar-badge {
  display: inline-block;
  margin-top: 8px;
  background: linear-gradient(135deg, rgba(201,146,10,.15), rgba(232,117,26,.15));
  border: 1px solid rgba(201,146,10,.3);
  color: var(--gold);
  font-size: 11px;
  font-weight: 600;
  padding: 3px 12px;
  border-radius: 30px;
  letter-spacing: .04em;
}

.sidebar-menu {
  list-style: none;
  padding: 14px 12px;
}

.sidebar-menu li { margin-bottom: 4px; }

.sidebar-menu a {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 14px;
  border-radius: 10px;
  color: var(--text-dark);
  text-decoration: none;
  font-size: 13.5px;
  font-weight: 500;
  transition: all .2s;
}

.sidebar-menu a .menu-icon { font-size: 16px; flex-shrink: 0; }

.sidebar-menu a:hover {
  background: var(--cream);
  color: var(--maroon);
  transform: translateX(3px);
}

.sidebar-menu a.active {
  background: linear-gradient(135deg, var(--maroon), var(--maroon-light));
  color: var(--white);
  font-weight: 600;
  box-shadow: 0 4px 12px rgba(107,18,38,.25);
}

.sidebar-logout {
  padding: 12px 12px 16px;
  border-top: 1px solid var(--cream-dark);
}

.sidebar-logout a {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 14px;
  border-radius: 10px;
  color: #c62828;
  font-size: 13.5px;
  font-weight: 500;
  text-decoration: none;
  transition: all .2s;
}

.sidebar-logout a:hover { background: rgba(198,40,40,.08); }

/* ── CONTENT PANEL ─────────────────────────────────────────── */
.account-content {
  background: var(--white);
  border-radius: 18px;
  border: 1.5px solid var(--gold-light);
  padding: 0;
  overflow: hidden;
  box-shadow: 0 4px 24px rgba(107,18,38,.10);
}

.tab-content { display: none; }
.tab-content.active { display: block; }

.content-top-bar {
  height: 4px;
  background: linear-gradient(90deg, var(--saffron), var(--gold-light), var(--gold));
}

.content-inner { padding: 32px 32px 36px; }

/* ── SECTION TITLE ─────────────────────────────────────────── */
.section-title {
  font-family: var(--font-display);
  font-size: 20px;
  font-weight: 700;
  color: var(--maroon);
  margin-bottom: 24px;
  padding-bottom: 14px;
  display: flex;
  align-items: center;
  gap: 10px;
  border-bottom: none;
  position: relative;
}

.section-title::after {
  content: '';
  position: absolute;
  bottom: 0; left: 0;
  width: 60px; height: 3px;
  background: linear-gradient(90deg, var(--saffron), var(--gold-light));
  border-radius: 2px;
}

/* ── STAT CARDS ────────────────────────────────────────────── */
.dashboard-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  margin-bottom: 36px;
}

.stat-card {
  border-radius: 16px;
  padding: 24px 20px;
  text-align: center;
  position: relative;
  overflow: hidden;
  transition: transform .25s, box-shadow .25s;
}

.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 32px rgba(107,18,38,.15);
}

.stat-card-orders {
  background: linear-gradient(135deg, #fff5ee, #ffe8d6);
  border: 1.5px solid rgba(232,117,26,.25);
}

.stat-card-spent {
  background: linear-gradient(135deg, #fff9ee, #fff0cc);
  border: 1.5px solid rgba(201,146,10,.3);
}

.stat-card-member {
  background: linear-gradient(135deg, #fdf0f3, #f9dde3);
  border: 1.5px solid rgba(107,18,38,.18);
}

.stat-card::before {
  content: '';
  position: absolute;
  top: -20px; right: -20px;
  width: 80px; height: 80px;
  border-radius: 50%;
  opacity: .07;
}

.stat-card-orders::before  { background: var(--saffron); }
.stat-card-spent::before   { background: var(--gold); }
.stat-card-member::before  { background: var(--maroon); }

.stat-icon {
  font-size: 28px;
  margin-bottom: 10px;
  display: block;
}

.stat-number {
  font-family: var(--font-display);
  font-size: 32px;
  font-weight: 700;
  color: var(--maroon);
  margin-bottom: 4px;
  line-height: 1;
}

.stat-label {
  font-size: 12px;
  color: var(--text-light);
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: .06em;
}

/* ── ORDER CARDS ───────────────────────────────────────────── */
.orders-list { display: flex; flex-direction: column; gap: 14px; }

.order-card {
  border: 1.5px solid var(--cream-dark);
  border-radius: 14px;
  padding: 18px 20px;
  transition: all .25s;
  background: var(--white);
}

.order-card:hover {
  border-color: var(--gold);
  box-shadow: 0 6px 20px rgba(107,18,38,.1);
  transform: translateY(-2px);
}

.order-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 14px;
  flex-wrap: wrap;
  gap: 8px;
}

.order-number {
  font-weight: 700;
  color: var(--maroon);
  font-family: 'Courier New', monospace;
  font-size: 14px;
}

.order-date {
  font-size: 12px;
  color: var(--text-light);
  margin-top: 2px;
}

.order-status {
  font-size: 11px;
  font-weight: 700;
  padding: 5px 12px;
  border-radius: 30px;
  letter-spacing: .05em;
  text-transform: uppercase;
  background: rgba(107,18,38,.08);
  color: var(--maroon);
}

.order-status.delivered { background: rgba(46,125,50,.12); color: #2e7d32; }
.order-status.pending   { background: rgba(230,81,0,.10);  color: #e65100; }
.order-status.processing{ background: rgba(25,118,210,.10); color: #1976d2; }
.order-status.cancelled { background: rgba(198,40,40,.10);  color: #c62828; }

.order-details {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 12px;
  padding-top: 14px;
  border-top: 1px dashed var(--cream-dark);
}

.detail-label { font-size: 11px; color: var(--text-light); margin-bottom: 2px; text-transform: uppercase; letter-spacing: .05em; }
.detail-value { font-size: 13px; color: var(--text-dark); font-weight: 600; }

/* ── FORMS ─────────────────────────────────────────────────── */
.profile-form { max-width: 480px; }

.form-group { margin-bottom: 18px; }

.form-group label {
  display: block;
  font-weight: 600;
  color: var(--text-dark);
  margin-bottom: 7px;
  font-size: 13px;
  letter-spacing: .01em;
}

.form-group input {
  width: 100%;
  padding: 11px 14px;
  border: 1.5px solid var(--cream-dark);
  border-radius: 10px;
  font-size: 14px;
  font-family: var(--font-body);
  transition: all .25s;
  background: var(--cream);
  color: var(--text-dark);
}

.form-group input:focus {
  outline: none;
  border-color: var(--gold);
  background: var(--white);
  box-shadow: 0 0 0 3px rgba(201,146,10,.12);
}

.form-group input:disabled {
  opacity: .55;
  cursor: not-allowed;
}

.form-actions { display: flex; gap: 12px; margin-top: 24px; }

.btn-save {
  padding: 11px 26px;
  background: linear-gradient(135deg, var(--maroon), var(--maroon-light));
  color: var(--white);
  border: none;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
  font-size: 14px;
  transition: all .25s;
  box-shadow: 0 4px 14px rgba(107,18,38,.22);
}

.btn-save:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(107,18,38,.3);
}

.btn-cancel {
  padding: 11px 22px;
  background: var(--cream);
  color: var(--text-dark);
  border: 1.5px solid var(--cream-dark);
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
  font-size: 14px;
  transition: all .2s;
}

.btn-cancel:hover { background: var(--cream-dark); }

/* ── EMPTY STATE ───────────────────────────────────────────── */
.empty-state {
  text-align: center;
  padding: 52px 20px;
  color: var(--text-light);
}

.empty-icon { font-size: 52px; margin-bottom: 14px; }
.empty-text { font-size: 17px; font-weight: 600; color: var(--text-dark); margin-bottom: 5px; }
.empty-sub  { font-size: 13px; }

.btn-shop {
  margin-top: 18px;
  display: inline-block;
  padding: 11px 26px;
  background: linear-gradient(135deg, var(--maroon), var(--maroon-light));
  color: var(--white);
  text-decoration: none;
  border-radius: 10px;
  font-weight: 600;
  font-size: 14px;
  box-shadow: 0 4px 14px rgba(107,18,38,.22);
  transition: all .2s;
}

.btn-shop:hover { transform: translateY(-2px); }

/* ── RESPONSIVE ────────────────────────────────────────────── */
@media (max-width: 900px) {
  .account-wrapper { grid-template-columns: 1fr; }
  .account-sidebar { position: static; }
  .dashboard-grid  { grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 600px) {
  .account-header-inner { padding: 20px 24px; }
  .account-header h1    { font-size: 22px; }
  .dashboard-grid       { grid-template-columns: 1fr 1fr; }
  .content-inner        { padding: 20px 18px 24px; }
}
</style>
</head>
<body class="account-page-bg">

<!-- OFFER BANNER -->
<div class="offer-banner">
  <span>🎉 Holi Special! Use code <strong>HOLI25</strong> for 25% off</span>
  <span class="tag">LIMITED TIME</span>
</div>

<!-- HEADER -->
<header>
  <div class="header-main">
    <a href="lalla-halwai.php" class="logo">
      <div class="logo-icon">🪔</div>
      <div class="logo-text">
        <div class="brand">Lalla Halwai</div>
        <div class="sub">Since 1947 · Agra</div>
      </div>
    </a>
    <nav style="display:none;"><ul></ul></nav>
    <div class="header-actions">
      <div class="search-bar">
        <span class="icon">🔍</span>
        <input type="text" placeholder="Search sweets, hampers…">
      </div>
      <button class="btn-icon" onclick="openCart()">
        🛒<span class="cart-badge" id="cartBadge">0</span>
      </button>
      <div style="position:relative;">
        <button class="user-dropdown-btn" onclick="toggleUserDropdown(event)">
          👤 <?php echo htmlspecialchars($user['name']); ?>
        </button>
        <div class="user-dropdown-menu" id="userDropdown">
          <div class="dropdown-header">
            <span class="dropdown-user-name"><?php echo htmlspecialchars($user['name']); ?></span>
            <span class="dropdown-user-email"><?php echo htmlspecialchars($user['email']); ?></span>
          </div>
          <a href="my-account.php"  class="dropdown-item"><span>👤</span> My Account</a>
          <a href="my-account.php?tab=orders"   class="dropdown-item"><span>📦</span> My Orders</a>
          <a href="my-account.php?tab=profile"  class="dropdown-item"><span>⚙️</span> Settings</a>
          <a href="#" class="dropdown-item danger" onclick="logoutUser(event)"><span>🚪</span> Logout</a>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- MAIN -->
<div class="account-container">

  <!-- Hero header -->
  <div class="account-header">
    <div class="account-header-inner">
      <h1>Welcome back, <?php echo htmlspecialchars($user['name']); ?>! 🪔</h1>
      <p>Manage your account, orders, and preferences</p>
    </div>
  </div>

  <div class="account-wrapper">

    <!-- ── SIDEBAR ── -->
    <div class="account-sidebar">
      <div class="sidebar-top-bar"></div>

      <div class="sidebar-user-card">
        <?php
          // Generate initials from name
          $parts    = explode(' ', trim($user['name']));
          $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
        ?>
        <div class="sidebar-avatar"><?php echo $initials; ?></div>
        <div class="sidebar-name"><?php echo htmlspecialchars($user['name']); ?></div>
        <div class="sidebar-email"><?php echo htmlspecialchars($user['email']); ?></div>
        <div class="sidebar-badge">✦ Member since <?php echo date('Y', strtotime($user['created_at'] ?? 'now')); ?></div>
      </div>

      <ul class="sidebar-menu">
        <li>
          <a href="my-account.php" class="<?php echo $tab === 'dashboard' ? 'active' : ''; ?>">
            <span class="menu-icon">📊</span> Dashboard
          </a>
        </li>
        <li>
          <a href="my-account.php?tab=orders" class="<?php echo $tab === 'orders' ? 'active' : ''; ?>">
            <span class="menu-icon">📦</span> My Orders
          </a>
        </li>
        <li>
          <a href="my-account.php?tab=profile" class="<?php echo $tab === 'profile' ? 'active' : ''; ?>">
            <span class="menu-icon">⚙️</span> Profile Settings
          </a>
        </li>
        <li>
          <a href="my-account.php?tab=password" class="<?php echo $tab === 'password' ? 'active' : ''; ?>">
            <span class="menu-icon">🔐</span> Change Password
          </a>
        </li>
      </ul>

      <div class="sidebar-logout">
        <a href="#" onclick="logoutUser(event)">
          <span class="menu-icon">🚪</span> Logout
        </a>
      </div>
    </div>

    <!-- ── CONTENT ── -->
    <div class="account-content">
      <div class="content-top-bar"></div>
      <div class="content-inner">

        <!-- Dashboard Tab -->
        <div class="tab-content <?php echo $tab === 'dashboard' ? 'active' : ''; ?>" id="dashboard-tab">
          <h2 class="section-title">📊 Dashboard</h2>

          <div class="dashboard-grid">
            <div class="stat-card stat-card-orders">
              <span class="stat-icon">📦</span>
              <div class="stat-number" id="totalOrders">0</div>
              <div class="stat-label">Total Orders</div>
            </div>
            <div class="stat-card stat-card-spent">
              <span class="stat-icon">💰</span>
              <div class="stat-number" id="totalSpent">₹0</div>
              <div class="stat-label">Total Spent</div>
            </div>
            <div class="stat-card stat-card-member">
              <span class="stat-icon">⭐</span>
              <div class="stat-number" id="memberSince"><?php echo date('Y'); ?></div>
              <div class="stat-label">Member Since</div>
            </div>
          </div>

          <h3 class="section-title" style="margin-top:8px;">🕐 Recent Orders</h3>
          <div id="recentOrders"></div>
        </div>

        <!-- Orders Tab -->
        <div class="tab-content <?php echo $tab === 'orders' ? 'active' : ''; ?>" id="orders-tab">
          <h2 class="section-title">📦 My Orders</h2>
          <div id="allOrders"></div>
        </div>

        <!-- Profile Tab -->
        <div class="tab-content <?php echo $tab === 'profile' ? 'active' : ''; ?>" id="profile-tab">
          <h2 class="section-title">⚙️ Profile Settings</h2>
          <form class="profile-form" onsubmit="updateProfile(event)">
            <div class="form-group">
              <label for="profileName">Full Name</label>
              <input type="text" id="profileName" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>
            <div class="form-group">
              <label for="profileEmail">Email Address (read-only)</label>
              <input type="email" id="profileEmail" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
            </div>
            <div class="form-group">
              <label for="profilePhone">Mobile Number</label>
              <input type="tel" id="profilePhone" value="<?php echo htmlspecialchars($user['phone']); ?>" pattern="[0-9]{10}" required>
            </div>
            <div class="form-actions">
              <button type="submit" class="btn-save">Save Changes</button>
              <button type="button" class="btn-cancel" onclick="location.href='my-account.php'">Cancel</button>
            </div>
          </form>
        </div>

        <!-- Password Tab -->
        <div class="tab-content <?php echo $tab === 'password' ? 'active' : ''; ?>" id="password-tab">
          <h2 class="section-title">🔐 Change Password</h2>
          <form class="profile-form" onsubmit="changePassword(event)">
            <div class="form-group">
              <label for="oldPassword">Current Password</label>
              <input type="password" id="oldPassword" placeholder="••••••••" required>
            </div>
            <div class="form-group">
              <label for="newPassword">New Password</label>
              <input type="password" id="newPassword" placeholder="••••••••" minlength="6" required>
            </div>
            <div class="form-group">
              <label for="confirmNewPassword">Confirm New Password</label>
              <input type="password" id="confirmNewPassword" placeholder="••••••••" minlength="6" required>
            </div>
            <div class="form-actions">
              <button type="submit" class="btn-save">Change Password</button>
              <button type="button" class="btn-cancel" onclick="location.href='my-account.php'">Cancel</button>
            </div>
          </form>
        </div>

      </div><!-- /content-inner -->
    </div><!-- /account-content -->
  </div><!-- /account-wrapper -->
</div><!-- /account-container -->

<script>
async function loadOrders() {
  try {
    const res  = await fetch('php/checkout.php?action=getUserOrders');
    const data = await res.json();
    if (data.success) displayOrders(data.orders);
  } catch(e) { console.error(e); }
}

function displayOrders(orders) {
  const recentEl  = document.getElementById('recentOrders');
  const allEl     = document.getElementById('allOrders');
  const totalOEl  = document.getElementById('totalOrders');
  const totalSEl  = document.getElementById('totalSpent');

  totalOEl.textContent = orders.length;
  const sum = orders.reduce((a, o) => a + (parseFloat(o.total) || 0), 0);
  totalSEl.textContent = '₹' + sum.toFixed(0);

  const emptyHtml = `
    <div class="empty-state">
      <div class="empty-icon">📭</div>
      <div class="empty-text">No orders yet</div>
      <div class="empty-sub">Start shopping to create your first order</div>
      <a href="lalla-halwai.php" class="btn-shop">Continue Shopping</a>
    </div>`;

  if (!orders.length) { recentEl.innerHTML = allEl.innerHTML = emptyHtml; return; }

  const cardHtml = (order) => `
    <div class="order-card">
      <div class="order-header">
        <div>
          <div class="order-number">Order #${order.order_number}</div>
          <div class="order-date">${new Date(order.created_at).toLocaleDateString('en-IN',{day:'numeric',month:'short',year:'numeric'})}</div>
        </div>
        <span class="order-status ${order.status}">${order.status.toUpperCase()}</span>
      </div>
      <div class="order-details">
        <div class="detail-item"><div class="detail-label">Items</div><div class="detail-value">${order.item_count} item${order.item_count!=1?'s':''}</div></div>
        <div class="detail-item"><div class="detail-label">Total</div><div class="detail-value">₹${parseFloat(order.total).toFixed(2)}</div></div>
        <div class="detail-item"><div class="detail-label">Payment</div><div class="detail-value">${order.payment_method.toUpperCase()}</div></div>
        <div class="detail-item"><div class="detail-label">Delivery</div><div class="detail-value">${order.address_short || 'View order'}</div></div>
      </div>
    </div>`;

  allEl.innerHTML    = `<div class="orders-list">${orders.map(cardHtml).join('')}</div>`;
  recentEl.innerHTML = `<div class="orders-list">${orders.slice(0,3).map(cardHtml).join('')}</div>`;
}

async function updateProfile(e) {
  e.preventDefault();
  const name  = document.getElementById('profileName').value.trim();
  const phone = document.getElementById('profilePhone').value.trim();
  if (!name || !phone) { showToast('❌ Please fill in all fields'); return; }
  try {
    const res  = await fetch('php/auth.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: new URLSearchParams({action:'update_profile',name,phone}) });
    const data = await res.json();
    if (data.success) { showToast('✓ Profile updated!'); setTimeout(()=>location.reload(),1000); }
    else showToast('❌ ' + (data.error || 'Update failed'));
  } catch { showToast('❌ Error updating profile'); }
}

async function changePassword(e) {
  e.preventDefault();
  const oldPass  = document.getElementById('oldPassword').value;
  const newPass  = document.getElementById('newPassword').value;
  const confPass = document.getElementById('confirmNewPassword').value;
  if (!oldPass||!newPass||!confPass)    { showToast('❌ Please fill in all fields'); return; }
  if (newPass !== confPass)             { showToast('❌ Passwords do not match');     return; }
  if (newPass.length < 6)              { showToast('❌ Min 6 characters');            return; }
  try {
    const res  = await fetch('php/auth.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: new URLSearchParams({action:'change_password',old_password:oldPass,new_password:newPass}) });
    const data = await res.json();
    if (data.success) { showToast('✓ Password changed!'); e.target.reset(); setTimeout(()=>location.href='my-account.php',1000); }
    else showToast('❌ ' + (data.error || 'Failed'));
  } catch { showToast('❌ Error'); }
}

loadOrders();
loadCart();
</script>

<!-- TOAST NOTIFICATION -->
<div class="toast" id="toast"></div>

</body>
</html>