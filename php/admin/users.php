<?php require_once '_header.php'; ?>
<?php
$db     = getDB();
$search = trim($_GET['search'] ?? '');
$where  = "WHERE role='user'";
$params = [];
if ($search) {
    $where  .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $params  = ["%$search%", "%$search%", "%$search%"];
}

$stmt = $db->prepare("SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id=u.id) AS order_count FROM users u $where ORDER BY u.created_at DESC");
$stmt->execute($params);
$users = $stmt->fetchAll();
?>

<div class="card" style="padding:18px 22px;margin-bottom:20px;">
  <form method="GET" style="display:flex;gap:12px;align-items:center;">
    <input name="search" placeholder="Search by name, email, phone..." value="<?= htmlspecialchars($search) ?>"
           style="padding:9px 14px;border:1.5px solid #e0d0c0;border-radius:8px;font-size:0.85rem;width:320px;outline:none;">
    <button type="submit" class="btn-primary">Search</button>
    <?php if ($search): ?><a href="users.php" style="font-size:0.82rem;color:#E8751A;">Clear</a><?php endif; ?>
  </form>
</div>

<div class="card">
  <div class="card-header"><h3>👥 Customers (<?= count($users) ?>)</h3></div>
  <table>
    <thead>
      <tr><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Joined</th><th>Status</th></tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
      <tr>
        <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['phone']) ?></td>
        <td><?= $u['order_count'] ?></td>
        <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
        <td><span class="badge <?= $u['is_active'] ? 'badge-confirmed' : 'badge-cancelled' ?>"><?= $u['is_active'] ? 'Active' : 'Blocked' ?></span></td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($users)): ?>
        <tr><td colspan="6" style="text-align:center;padding:32px;color:#999;">No customers found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once '_footer.php'; ?>