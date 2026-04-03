<?php require_once '_header.php'; ?>
<?php
$db = getDB();

// Stats
$totalOrders   = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$todayOrders   = $db->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$totalRevenue  = $db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE payment_status='paid' OR payment_method='cod'")->fetchColumn();
$totalProducts = $db->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn();
$totalUsers    = $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$pendingOrders = $db->query("SELECT COUNT(*) FROM orders WHERE status='placed'")->fetchColumn();

// Recent orders
$recentOrders = $db->query("SELECT order_number, customer_name, total, status, payment_method, created_at FROM orders ORDER BY created_at DESC LIMIT 10")->fetchAll();

// Revenue chart data (last 7 days)
$chart = $db->query("
    SELECT DATE(created_at) as day, SUM(total) as rev, COUNT(*) as cnt
    FROM orders
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY day ASC
")->fetchAll();
?>

<div class="stat-grid">
  <div class="stat-card">
    <div class="ico">📦</div>
    <div class="val"><?= number_format($totalOrders) ?></div>
    <div class="lbl">Total Orders</div>
  </div>
  <div class="stat-card">
    <div class="ico">📅</div>
    <div class="val"><?= number_format($todayOrders) ?></div>
    <div class="lbl">Today's Orders</div>
  </div>
  <div class="stat-card">
    <div class="ico">💰</div>
    <div class="val">₹<?= number_format($totalRevenue, 0) ?></div>
    <div class="lbl">Total Revenue</div>
  </div>
  <div class="stat-card">
    <div class="ico">⏳</div>
    <div class="val"><?= $pendingOrders ?></div>
    <div class="lbl">Pending Orders</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:24px;">
  <div class="stat-card" style="grid-column:span 1;">
    <div class="ico">🍬</div>
    <div class="val"><?= $totalProducts ?></div>
    <div class="lbl">Active Products</div>
  </div>
  <div class="stat-card">
    <div class="ico">👥</div>
    <div class="val"><?= $totalUsers ?></div>
    <div class="lbl">Registered Customers</div>
  </div>
</div>

<!-- Revenue Chart -->
<div class="card" style="margin-bottom:24px;">
  <div class="card-header"><h3>📈 Revenue – Last 7 Days</h3></div>
  <div style="padding:20px;">
    <canvas id="revenueChart" height="80"></canvas>
  </div>
</div>

<!-- Recent Orders -->
<div class="card">
  <div class="card-header">
    <h3>📦 Recent Orders</h3>
    <a href="orders.php" style="font-size:0.82rem;color:#E8751A;">View All →</a>
  </div>
  <table>
    <thead>
      <tr><th>Order #</th><th>Customer</th><th>Amount</th><th>Payment</th><th>Status</th><th>Date</th></tr>
    </thead>
    <tbody>
      <?php foreach ($recentOrders as $o): ?>
      <tr>
        <td><strong><?= htmlspecialchars($o['order_number']) ?></strong></td>
        <td><?= htmlspecialchars($o['customer_name']) ?></td>
        <td>₹<?= number_format($o['total'], 2) ?></td>
        <td><?= strtoupper($o['payment_method']) ?></td>
        <td><span class="badge badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
        <td><?= date('d M, g:i A', strtotime($o['created_at'])) ?></td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($recentOrders)): ?>
        <tr><td colspan="6" style="text-align:center;padding:32px;color:#999;">No orders yet</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const chartData = <?= json_encode($chart) ?>;
const labels = chartData.map(d => d.day);
const revenue = chartData.map(d => parseFloat(d.rev));

new Chart(document.getElementById('revenueChart'), {
  type: 'bar',
  data: {
    labels,
    datasets: [{
      label: 'Revenue (₹)',
      data: revenue,
      backgroundColor: 'rgba(107,18,38,0.15)',
      borderColor: '#6B1226',
      borderWidth: 2,
      borderRadius: 6,
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true, grid: { color: '#f0e8e0' } }, x: { grid: { display: false } } }
  }
});
</script>

<?php require_once '_footer.php'; ?>