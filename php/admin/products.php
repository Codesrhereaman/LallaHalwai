<?php require_once '_header.php'; ?>
<?php
$db  = getDB();
$msg = '';

// ── DELETE ──────────────────────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $db->prepare("UPDATE products SET is_active=0 WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: products.php?msg=deleted'); exit;
}

// ── ADD / EDIT ───────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = (int)($_POST['id'] ?? 0);
    $name     = sanitize($_POST['name']      ?? '');
    $cat      = sanitize($_POST['cat']       ?? '');
    $emoji    = sanitize($_POST['emoji']     ?? '🍬');
    $price    = (float)($_POST['price']      ?? 0);
    $oldPrice = $_POST['old_price'] ? (float)$_POST['old_price'] : null;
    $rating   = (int)($_POST['rating']       ?? 4);
    $reviews  = (int)($_POST['reviews']      ?? 0);
    $weight   = sanitize($_POST['weight']    ?? '500g');
    $badge    = sanitize($_POST['badge']     ?? '');
    $desc     = sanitize($_POST['description'] ?? '');
    $stock    = (int)($_POST['stock']        ?? 100);

    if (!$name || !$cat || !$price)
        $msg = 'error:Name, category and price are required';
    else {
        if ($id) {
            $db->prepare("UPDATE products SET name=?,cat=?,emoji=?,price=?,old_price=?,rating=?,reviews=?,weight=?,badge=?,description=?,stock=? WHERE id=?")
               ->execute([$name,$cat,$emoji,$price,$oldPrice,$rating,$reviews,$weight,$badge,$desc,$stock,$id]);
        } else {
            $db->prepare("INSERT INTO products (name,cat,emoji,price,old_price,rating,reviews,weight,badge,description,stock) VALUES (?,?,?,?,?,?,?,?,?,?,?)")
               ->execute([$name,$cat,$emoji,$price,$oldPrice,$rating,$reviews,$weight,$badge,$desc,$stock]);
        }
        header('Location: products.php?msg=saved'); exit;
    }
}

if (!empty($_GET['msg'])) {
    $msg = $_GET['msg'];
}

// Edit mode
$edit = null;
if (isset($_GET['edit'])) {
    $edit = $db->prepare("SELECT * FROM products WHERE id=?")->execute([(int)$_GET['edit']]) ? null : null;
    $stmt = $db->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

$products = $db->query("SELECT * FROM products WHERE is_active=1 ORDER BY id DESC")->fetchAll();
?>

<?php if ($msg === 'saved'): ?>
  <div style="background:#d1fae5;color:#065f46;padding:12px 18px;border-radius:8px;margin-bottom:16px;">✅ Product saved successfully</div>
<?php elseif ($msg === 'deleted'): ?>
  <div style="background:#fee2e2;color:#991b1b;padding:12px 18px;border-radius:8px;margin-bottom:16px;">🗑️ Product removed</div>
<?php elseif (str_starts_with($msg, 'error:')): ?>
  <div style="background:#fee2e2;color:#991b1b;padding:12px 18px;border-radius:8px;margin-bottom:16px;">⚠️ <?= htmlspecialchars(substr($msg, 6)) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 380px;gap:22px;align-items:start;">

  <!-- Product List -->
  <div class="card">
    <div class="card-header"><h3>🍬 Products (<?= count($products) ?>)</h3></div>
    <table>
      <thead>
        <tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Badge</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
          <td><?= $p['emoji'] ?> <strong><?= htmlspecialchars($p['name']) ?></strong></td>
          <td><?= htmlspecialchars($p['cat']) ?></td>
          <td>₹<?= number_format($p['price'], 0) ?><?= $p['old_price'] ? ' <del style="color:#aaa;font-size:0.78rem;">₹'.number_format($p['old_price']).'</del>' : '' ?></td>
          <td><?= $p['stock'] ?></td>
          <td><?= $p['badge'] ? '<span class="badge badge-confirmed">'.htmlspecialchars($p['badge']).'</span>' : '-' ?></td>
          <td style="display:flex;gap:6px;">
            <a href="?edit=<?= $p['id'] ?>" class="btn-sm btn-edit">Edit</a>
            <a href="?delete=<?= $p['id'] ?>" class="btn-sm btn-danger" onclick="return confirm('Remove this product?')">Del</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Add/Edit Form -->
  <div class="card" style="padding:24px;">
    <div class="card-header" style="padding:0 0 16px 0;border-bottom:1px solid #f0e8e0;margin-bottom:20px;">
      <h3><?= $edit ? '✏️ Edit Product' : '➕ Add Product' ?></h3>
      <?php if ($edit): ?><a href="products.php" style="font-size:0.8rem;color:#E8751A;">+ New</a><?php endif; ?>
    </div>
    <form method="POST">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
      <div class="form-group">
        <label>Name *</label>
        <input name="name" required value="<?= htmlspecialchars($edit['name'] ?? '') ?>">
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="form-group">
          <label>Category *</label>
          <select name="cat">
            <?php foreach (['kaju','laddu','burfi','mix','namkeen','cookies'] as $c): ?>
              <option value="<?= $c ?>" <?= ($edit['cat'] ?? '') === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Emoji</label>
          <input name="emoji" value="<?= htmlspecialchars($edit['emoji'] ?? '🍬') ?>" maxlength="4">
        </div>
        <div class="form-group">
          <label>Price (₹) *</label>
          <input name="price" type="number" step="0.01" required value="<?= $edit['price'] ?? '' ?>">
        </div>
        <div class="form-group">
          <label>Old Price (₹)</label>
          <input name="old_price" type="number" step="0.01" value="<?= $edit['old_price'] ?? '' ?>">
        </div>
        <div class="form-group">
          <label>Weight</label>
          <input name="weight" value="<?= htmlspecialchars($edit['weight'] ?? '500g') ?>">
        </div>
        <div class="form-group">
          <label>Stock</label>
          <input name="stock" type="number" value="<?= $edit['stock'] ?? 100 ?>">
        </div>
        <div class="form-group">
          <label>Rating (1-5)</label>
          <input name="rating" type="number" min="1" max="5" value="<?= $edit['rating'] ?? 4 ?>">
        </div>
        <div class="form-group">
          <label>Reviews count</label>
          <input name="reviews" type="number" value="<?= $edit['reviews'] ?? 0 ?>">
        </div>
      </div>
      <div class="form-group">
        <label>Badge</label>
        <select name="badge">
          <option value="">None</option>
          <?php foreach (['new','hot','bestseller','premium'] as $b): ?>
            <option value="<?= $b ?>" <?= ($edit['badge'] ?? '') === $b ? 'selected' : '' ?>><?= ucfirst($b) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="3"><?= htmlspecialchars($edit['description'] ?? '') ?></textarea>
      </div>
      <button type="submit" class="btn-primary" style="width:100%;"><?= $edit ? 'Update Product' : 'Add Product' ?></button>
    </form>
  </div>
</div>

<?php require_once '_footer.php'; ?>