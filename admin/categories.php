<?php
$adminTitle = 'Categories';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();

if (isset($_GET['delete'], $_GET['csrf']) && verify_csrf($_GET['csrf'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    log_activity('Delete', 'Categories', "Deleted category ID {$id}");
    set_flash('success', 'Category deleted.');
    header('Location: categories.php');
    exit;
}

$cats = $db->query("SELECT * FROM categories ORDER BY sort_order ASC, id DESC")->fetchAll();
?>
<div class="panel">
  <div class="panel-header">
    <h3>Product Categories</h3>
    <div style="display:flex;gap:10px;">
      <input type="text" id="tableSearch" placeholder="Search..." class="form-control" style="width:200px;">
      <a href="category-form.php" class="btn btn-primary">+ Add Category</a>
    </div>
  </div>
  <table class="data-table">
    <thead><tr><th>Order</th><th>Name (EN)</th><th>Slug</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($cats as $c): ?>
        <tr>
          <td><?= (int)$c['sort_order'] ?></td>
          <td><?= e($c['name_en']) ?></td>
          <td><?= e($c['slug']) ?></td>
          <td><?= $c['status'] ? 'Active' : 'Inactive' ?></td>
          <td>
            <a href="category-form.php?id=<?= (int)$c['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
            <a href="categories.php?delete=<?= (int)$c['id'] ?>&csrf=<?= e(csrf_token()) ?>" onclick="return confirm('Delete this category?')" class="btn btn-danger btn-sm">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
