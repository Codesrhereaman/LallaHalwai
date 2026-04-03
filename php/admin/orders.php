<?php require_once '_header.php'; ?>
<?php
$db = getDB();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $oid    = (int)$_POST['order_id'];
    $status = in_array($_POST['status'], ['placed','confirmed','processing','shipped','delivered','cancelled'])
              ? $_POST['status'] : 'placed';
    $db->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$status, $oid]);
    header('Location: orders.php?updated=1'); exit;
}

// Filters
$where  = [];
$params = [];
$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 20;
$offset = ($page - 1) * $limit;

if ($search) {
    $where[]  = '(order_number LIKE ? OR customer_name LIKE ? OR customer_phone LIKE ?)';
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
if ($status) {
    $where[]  = 'status = ?';
    $params[] = $status;
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$total    = $db->prepare("SELECT COUNT(*) FROM orders $whereSQL");
$total->execute($params);
$totalRows = $total->fetchColumn();
$pages = ceil($totalRows / $limit);

$stmt = $db->prepare("SELECT * FROM orders $whereSQL ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>

<!-- Filters -->
<div class="card" style="padding:18px 22px;margin-bottom:20px;">
  <form method="GET" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
    <input name="search" placeholder="Search by order#, name, phone..." value="<?= htmlspecialchars($search) ?>"
           style="padding:9px 14px;border:1.5px solid #e0d0c0;border-radius:8px;font-size:0.85rem;width:280px;outline:none;">
    <select name="status" style="padding:9px 14px;border:1.5px solid #e0d0c0;border-radius:8px;font-size:0.85rem;outline:none;">
      <option value="">All Statuses</option>
      <?php foreach (['placed','confirmed','processing','shipped','delivered','cancelled'] as $s): ?>
        <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn-primary">Filter</button>
    <?php if ($search || $status): ?>
      <a href="orders.php" style="font-size:0.82rem;color:#E8751A;">Clear</a>
    <?php endif; ?>
  </form>
</div>

<?php if (!empty($_GET['updated'])): ?>
  <div style="background:#d1fae5;color:#065f46;padding:12px 18px;border-radius:8px;margin-bottom:16px;">✅ Order status updated successfully</div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h3>📦 Orders (<?= number_format($totalRows) ?>)</h3>
    <span style="font-size:0.82rem;color:#888;">Page <?= $page ?> of <?= $pages ?: 1 ?></span>
  </div>
  <table>
    <thead>
      <tr><th>Order #</th><th>Customer</th><th>Phone</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php foreach ($orders as $o):
        $items = json_decode($o['items'], true);
        $itemCount = array_sum(array_column($items, 'qty'));
      ?>
      <tr>
        <td><strong><?= htmlspecialchars($o['order_number']) ?></strong></td>
        <td><?= htmlspecialchars($o['customer_name']) ?></td>
        <td><?= htmlspecialchars($o['customer_phone']) ?></td>
        <td><?= $itemCount ?> items</td>
        <td>₹<?= number_format($o['total'], 2) ?></td>
        <td>
          <span class="badge badge-<?= $o['payment_status'] ?>"><?= strtoupper($o['payment_method']) ?></span>
        </td>
        <td>
          <form method="POST" style="display:inline;">
            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
            <select name="status" onchange="this.form.submit()" style="padding:5px 8px;border:1.5px solid #e0d0c0;border-radius:6px;font-size:0.8rem;outline:none;cursor:pointer;">
              <?php foreach (['placed','confirmed','processing','shipped','delivered','cancelled'] as $s): ?>
                <option value="<?= $s ?>" <?= $o['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
            <input type="hidden" name="update_status" value="1">
          </form>
        </td>
        <td><?= date('d M y', strtotime($o['created_at'])) ?></td>
        <td>
          <button class="btn-sm btn-view" onclick="viewOrder(<?= htmlspecialchars(json_encode($o)) ?>)">View</button>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($orders)): ?>
        <tr><td colspan="9" style="text-align:center;padding:32px;color:#999;">No orders found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- Pagination -->
  <?php if ($pages > 1): ?>
  <div style="padding:16px 22px;display:flex;gap:8px;justify-content:center;">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>"
         style="padding:6px 12px;border-radius:6px;font-size:0.82rem;background:<?= $i===$page?'#6B1226':'#f0e8e0' ?>;color:<?= $i===$page?'#fff':'#333' ?>;">
        <?= $i ?>
      </a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>

<!-- Order Detail Modal -->
<div id="orderModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:999;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:16px;padding:32px;width:560px;max-height:80vh;overflow-y:auto;position:relative;">
    <button onclick="document.getElementById('orderModal').style.display='none'" style="position:absolute;top:16px;right:16px;border:none;background:#f0e8e0;border-radius:50%;width:32px;height:32px;cursor:pointer;font-size:1rem;">✕</button>
    <h3 id="modalTitle" style="margin-bottom:20px;color:#2A1A0E;"></h3>
    <div id="modalBody"></div>
  </div>
</div>

<script>
function viewOrder(o) {
  const items = JSON.parse(o.items || '[]');
  document.getElementById('modalTitle').textContent = 'Order #' + o.order_number;
  document.getElementById('modalBody').innerHTML = `
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px;">
      <div><strong>Customer:</strong><br>${o.customer_name}</div>
      <div><strong>Phone:</strong><br>${o.customer_phone}</div>
      <div><strong>Payment:</strong><br>${o.payment_method.toUpperCase()} – ${o.payment_status}</div>
      <div><strong>Status:</strong><br>${o.status}</div>
      <div style="grid-column:span 2"><strong>Address:</strong><br>${o.address}, ${o.city||''} ${o.pincode||''}</div>
    </div>
    <table style="width:100%;border-collapse:collapse;font-size:0.85rem;">
      <thead><tr style="background:#faf6f0;"><th style="padding:8px;text-align:left;">Item</th><th style="padding:8px;">Qty</th><th style="padding:8px;text-align:right;">Price</th></tr></thead>
      <tbody>
        ${items.map(i => `<tr><td style="padding:8px;">${i.emoji} ${i.name}</td><td style="padding:8px;text-align:center;">${i.qty}</td><td style="padding:8px;text-align:right;">₹${(i.price*i.qty).toFixed(2)}</td></tr>`).join('')}
      </tbody>
    </table>
    <div style="margin-top:16px;text-align:right;font-size:0.9rem;">
      <div>Subtotal: ₹${parseFloat(o.subtotal).toFixed(2)}</div>
      ${o.discount>0?`<div style="color:#2D7A2D;">Discount: -₹${parseFloat(o.discount).toFixed(2)}</div>`:''}
      <div>Delivery: ${o.delivery==0?'FREE':'₹'+parseFloat(o.delivery).toFixed(2)}</div>
      <div style="font-size:1.1rem;font-weight:700;color:#6B1226;margin-top:6px;">Total: ₹${parseFloat(o.total).toFixed(2)}</div>
    </div>
  `;
  document.getElementById('orderModal').style.display = 'flex';
}
</script>

<?php require_once '_footer.php'; ?>