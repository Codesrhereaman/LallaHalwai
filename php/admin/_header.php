<?php
// Include at top of every admin page
require_once __DIR__ . '/../config.php';
requireAdmin();

$admin = currentAdmin();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

function adminNav(string $page, string $label, string $icon, string $current): string {
    $active = $page === $current ? 'style="background:#fff1e6;color:#E8751A;font-weight:700;"' : '';
    return "<a href='{$page}.php' class='nav-item' {$active}>{$icon} {$label}</a>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin – Lalla Halwai</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Segoe UI', sans-serif; background: #f5f0ea; display: flex; min-height: 100vh; }
a { text-decoration: none; color: inherit; }

/* SIDEBAR */
.sidebar {
  width: 230px; min-height: 100vh; background: #1a0a05;
  display: flex; flex-direction: column; flex-shrink: 0; position: sticky; top: 0; height: 100vh;
}
.sidebar-logo { padding: 24px 20px; border-bottom: 1px solid #3a1a10; }
.sidebar-logo h1 { color: #F0C040; font-size: 1.1rem; }
.sidebar-logo p { color: #a06040; font-size: 0.72rem; letter-spacing: 0.1em; margin-top: 2px; }
.sidebar-nav { flex: 1; padding: 16px 12px; }
.nav-item {
  display: flex; align-items: center; gap: 10px;
  padding: 10px 14px; border-radius: 8px; color: #d0b09a;
  font-size: 0.88rem; margin-bottom: 4px; transition: all 0.2s;
}
.nav-item:hover { background: #2a1208; color: #F0C040; }
.sidebar-footer { padding: 16px 12px; border-top: 1px solid #3a1a10; }
.sidebar-footer .admin-name { color: #d0b09a; font-size: 0.8rem; margin-bottom: 10px; }
.logout-btn { display: block; padding: 9px 14px; background: #6B1226; color: #fff; border-radius: 8px; font-size: 0.82rem; text-align: center; }
.logout-btn:hover { background: #8B1A2F; }

/* MAIN */
.main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
.topbar { background: #fff; padding: 0 28px; height: 60px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e8e0d8; box-shadow: 0 1px 8px rgba(0,0,0,0.06); }
.topbar h2 { font-size: 1.1rem; color: #2A1A0E; }
.topbar .store-link { font-size: 0.8rem; color: #E8751A; }
.content { padding: 28px; flex: 1; overflow-y: auto; }

/* CARDS */
.stat-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 18px; margin-bottom: 28px; }
.stat-card { background: #fff; border-radius: 12px; padding: 22px 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); }
.stat-card .val { font-size: 2rem; font-weight: 700; color: #6B1226; }
.stat-card .lbl { font-size: 0.78rem; color: #888; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.06em; }
.stat-card .ico { font-size: 2rem; float: right; opacity: 0.15; margin-top: -8px; }

/* TABLE */
.card { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); padding: 0; overflow: hidden; margin-bottom: 24px; }
.card-header { padding: 18px 22px; border-bottom: 1px solid #f0e8e0; display: flex; align-items: center; justify-content: space-between; }
.card-header h3 { font-size: 0.95rem; color: #2A1A0E; }
table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
th { background: #faf6f0; padding: 11px 16px; text-align: left; font-size: 0.78rem; font-weight: 700; color: #888; text-transform: uppercase; letter-spacing: 0.06em; border-bottom: 1px solid #f0e8e0; }
td { padding: 12px 16px; border-bottom: 1px solid #faf6f0; color: #333; vertical-align: middle; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: #fdfaf7; }

/* BADGES */
.badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 700; }
.badge-placed    { background: #e8f4fd; color: #1a7abf; }
.badge-confirmed { background: #e8f9f0; color: #1a8f4f; }
.badge-shipped   { background: #fff3e0; color: #d97706; }
.badge-delivered { background: #d1fae5; color: #065f46; }
.badge-cancelled { background: #fee2e2; color: #991b1b; }
.badge-paid      { background: #d1fae5; color: #065f46; }
.badge-pending   { background: #fef3c7; color: #92400e; }

/* FORMS */
.form-group { margin-bottom: 18px; }
.form-group label { display: block; font-size: 0.82rem; font-weight: 600; color: #555; margin-bottom: 6px; }
.form-group input, .form-group select, .form-group textarea {
  width: 100%; padding: 10px 14px; border: 1.5px solid #e0d0c0;
  border-radius: 8px; font-size: 0.88rem; outline: none; transition: border-color 0.2s;
}
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #C9920A; }
.btn-primary { background: linear-gradient(135deg,#6B1226,#E8751A); color:#fff; border:none; padding:10px 22px; border-radius:8px; font-weight:600; cursor:pointer; font-size:0.88rem; }
.btn-danger  { background: #dc2626; color:#fff; border:none; padding:7px 14px; border-radius:6px; font-weight:600; cursor:pointer; font-size:0.8rem; }
.btn-sm      { padding: 6px 12px; font-size: 0.78rem; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; }
.btn-edit    { background: #fff3e0; color: #d97706; }
.btn-view    { background: #e8f4fd; color: #1a7abf; }
</style>
</head>
<body>

<div class="sidebar">
  <div class="sidebar-logo">
    <h1>🪔 Lalla Halwai</h1>
    <p>ADMIN PANEL</p>
  </div>
  <div class="sidebar-nav">
    <?= adminNav('index',    'Dashboard',  '📊', $currentPage) ?>
    <?= adminNav('orders',   'Orders',     '📦', $currentPage) ?>
    <?= adminNav('products', 'Products',   '🍬', $currentPage) ?>
    <?= adminNav('users',    'Customers',  '👥', $currentPage) ?>
    <?= adminNav('coupons',  'Coupons',    '🏷️', $currentPage) ?>
    <?= adminNav('newsletter','Newsletter','📧', $currentPage) ?>
  </div>
  <div class="sidebar-footer">
    <div class="admin-name">👤 <?= htmlspecialchars($admin['name']) ?></div>
    <a href="logout.php" class="logout-btn">Logout →</a>
  </div>
</div>

<div class="main">
  <div class="topbar">
    <h2><?= ucfirst($currentPage) === 'Index' ? 'Dashboard' : ucfirst($currentPage) ?></h2>
    <a href="../../lalla-halwai.php" class="store-link" target="_blank">← View Store ↗</a>
  </div>
  <div class="content">