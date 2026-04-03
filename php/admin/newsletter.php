<?php require_once '_header.php'; ?>
<?php
$db = getDB();
$subscribers = $db->query("SELECT * FROM newsletter ORDER BY created_at DESC")->fetchAll();
?>
<div class="card">
  <div class="card-header">
    <h3>📧 Newsletter Subscribers (<?= count($subscribers) ?>)</h3>
    <a href="?export=1" class="btn-primary" style="font-size:0.8rem;padding:6px 14px;">Export CSV</a>
  </div>
  <?php if (!empty($_GET['export'])):
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=newsletter.csv');
    echo "Email,Subscribed At\n";
    foreach ($subscribers as $s) echo $s['email'] . ',' . $s['created_at'] . "\n";
    exit;
  endif; ?>
  <table>
    <thead><tr><th>#</th><th>Email</th><th>Subscribed</th></tr></thead>
    <tbody>
      <?php foreach ($subscribers as $i => $s): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($s['email']) ?></td>
        <td><?= date('d M Y', strtotime($s['created_at'])) ?></td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($subscribers)): ?>
        <tr><td colspan="3" style="text-align:center;padding:32px;color:#999;">No subscribers yet</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require_once '_footer.php'; ?>