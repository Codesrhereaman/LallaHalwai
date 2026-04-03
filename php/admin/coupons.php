<?php require_once '_header.php'; ?>
<?php
$db  = getDB();
$msg = '';

if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM coupons WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: coupons.php?msg=deleted'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code      = strtoupper(sanitize($_POST['code'] ?? ''));
    $type      = in_array($_POST['type']??'', ['percent','flat']) ? $_POST['type'] : 'percent';
    $value     = (float)($_POST['value'] ?? 0);
    $minOrder  = (float)($_POST['min_order'] ?? 0);
    $maxDisc   = $_POST['max_discount'] ? (float)$_POST['max_discount'] : null;
    $usesLimit = $_POST['uses_limit'] ? (int)$_POST['uses_limit'] : null;
    $validFrom = $_POST['valid_from'] ?: null;
    $validTill = $_POST['valid_till'] ?: null;

    if (!$code || !$value) { $msg = 'error:Code and value are required'; }
    else {
        try {
            $db->prepare("INSERT INTO coupons (code,type,value,min_order,max_discount,uses_limit,valid_from,valid_till) VALUES (?,?,?,?,?,?,?,?)")
               ->execute([$code,$type,$value,$minOrder,$maxDisc,$usesLimit,$validFrom,$validTill]);
            header('Location: coupons.php?msg=saved'); exit;
        } catch (PDOException $e) {
            $msg = 'error:Coupon code already exists';
        }
    }
}
if (!empty($_GET['msg'])) $msg = $_GET['msg'];

$coupons = $db->query("SELECT * FROM coupons ORDER BY created_at DESC")->fetchAll();
?>

<?php if ($msg === 'saved'): ?>
  <div style="background:#d1fae5;color:#065f46;padding:12px 18px;border-radius:8px;margin-bottom:16px;">✅ Coupon created</div>
<?php elseif ($msg === 'deleted'): ?>
  <div style="background:#fee2e2;color:#991b1b;padding:12px 18px;border-radius:8px;margin-bottom:16px;">🗑️ Coupon deleted</div>
<?php elseif (str_starts_with($msg, 'error:')): ?>
  <div style="background:#fee2e2;color:#991b1b;padding:12px 18px;border-radius:8px;margin-bottom:16px;">⚠️ <?= htmlspecialchars(substr($msg,6)) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 360px;gap:22px;align-items:start;">
  <div class="card">
    <div class="card-header"><h3>🏷️ Coupons (<?= count($coupons) ?>)</h3></div>
    <table>
      <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Used</th><th>Valid Till</th><th>Status</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($coupons as $c): ?>
        <tr>
          <td><strong><?= htmlspecialchars($c['code']) ?></strong></td>
          <td><?= ucfirst($c['type']) ?></td>
          <td><?= $c['type'] === 'percent' ? $c['value'].'%' : '₹'.$c['value'] ?></td>
          <td>₹<?= $c['min_order'] ?></td>
          <td><?= $c['uses_count'] ?><?= $c['uses_limit'] ? '/'.$c['uses_limit'] : '' ?></td>
          <td><?= $c['valid_till'] ?? '∞' ?></td>
          <td><span class="badge <?= $c['is_active'] ? 'badge-confirmed' : 'badge-cancelled' ?>"><?= $c['is_active'] ? 'Active' : 'Off' ?></span></td>
          <td><a href="?delete=<?= $c['id'] ?>" class="btn-sm btn-danger" onclick="return confirm('Delete this coupon?')">Del</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="card" style="padding:24px;">
    <div class="card-header" style="padding:0 0 16px;border-bottom:1px solid #f0e8e0;margin-bottom:20px;"><h3>➕ New Coupon</h3></div>
    <form method="POST">
      <div class="form-group"><label>Code *</label><input name="code" required placeholder="HOLI25" style="text-transform:uppercase;"></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="form-group"><label>Type</label>
          <select name="type"><option value="percent">Percent (%)</option><option value="flat">Flat (₹)</option></select>
        </div>
        <div class="form-group"><label>Value *</label><input name="value" type="number" step="0.01" required placeholder="25"></div>
        <div class="form-group"><label>Min Order (₹)</label><input name="min_order" type="number" step="0.01" value="0"></div>
        <div class="form-group"><label>Max Discount (₹)</label><input name="max_discount" type="number" step="0.01" placeholder="Optional"></div>
        <div class="form-group"><label>Uses Limit</label><input name="uses_limit" type="number" placeholder="∞"></div>
        <div class="form-group"><label>Valid From</label><input name="valid_from" type="date"></div>
        <div class="form-group" style="grid-column:span 2;"><label>Valid Till</label><input name="valid_till" type="date"></div>
      </div>
      <button type="submit" class="btn-primary" style="width:100%;">Create Coupon</button>
    </form>
  </div>
</div>

<?php require_once '_footer.php'; ?>