<?php
$adminTitle = 'Products';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();

if (isset($_GET['delete'], $_GET['csrf']) && verify_csrf($_GET['csrf'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    log_activity('Delete', 'Products', "Deleted product ID {$id}");
    set_flash('success', 'Product deleted.');
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_action'], $_POST['ids']) && verify_csrf($_POST['csrf_token'] ?? '')) {
    $ids = array_map('intval', $_POST['ids']);
    $status = $_POST['bulk_action'] === 'activate' ? 1 : 0;
    if (!empty($ids)) {
        $in = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $db->prepare("UPDATE products SET status = ? WHERE id IN ({$in})");
        $stmt->execute(array_merge([$status], $ids));
        set_flash('success', 'Bulk status updated.');
    }
    header('Location: products.php');
    exit;
}

$products = $db->query("SELECT p.*, c.name_en AS cat_name FROM products p JOIN categories c ON c.id = p.category_id ORDER BY p.id DESC")->fetchAll();
?>
<div class="panel">
  <div class="panel-header">
    <h3>All Products</h3>
    <div style="display:flex;gap:10px;">
      <input type="text" id="tableSearch" placeholder="Search products..." class="form-control" style="width:220px;">
      <a href="product-form.php" class="btn btn-primary">+ Add Product</a>
    </div>
  </div>
  <form method="POST">
    <?= csrf_field() ?>
    <div style="margin-bottom:12px;display:flex;gap:8px;">
      <button type="submit" name="bulk_action" value="activate" class="btn btn-primary btn-sm">Bulk Activate</button>
      <button type="submit" name="bulk_action" value="deactivate" class="btn btn-orange btn-sm">Bulk Deactivate</button>
    </div>
    <table class="data-table">
      <thead><tr><th><input type="checkbox" onclick="document.querySelectorAll('.chk').forEach(c=>c.checked=this.checked)"></th><th>Image</th><th>Name</th><th>Category</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><input type="checkbox" name="ids[]" value="<?= (int)$p['id'] ?>" class="chk"></td>
            <td><img src="<?= e(url($p['main_image'] ?: 'assets/images/logo.png')) ?>" style="height:40px;width:40px;object-fit:contain;"></td>
            <td><?= e($p['name_en']) ?></td>
            <td><?= e($p['cat_name']) ?></td>
            <td><?= $p['is_featured'] ? '⭐ Yes' : 'No' ?></td>
            <td><?= $p['status'] ? 'Active' : 'Inactive' ?></td>
            <td>
              <a href="product-form.php?id=<?= (int)$p['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
              <a href="products.php?delete=<?= (int)$p['id'] ?>&csrf=<?= e(csrf_token()) ?>" onclick="return confirm('Delete product?')" class="btn btn-danger btn-sm">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </form>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
