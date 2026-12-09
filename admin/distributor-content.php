<?php
$adminTitle = 'Distributor Page Content';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();

if (isset($_GET['del'], $_GET['csrf']) && verify_csrf($_GET['csrf'])) {
    $db->prepare("DELETE FROM distributor_content WHERE id = ?")->execute([(int)$_GET['del']]);
    set_flash('success', 'Item deleted.');
    header('Location: distributor-content.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $db->prepare("INSERT INTO distributor_content (content_type, title_en, description_en, sort_order, status) VALUES (?,?,?,?,1)")
       ->execute([$_POST['content_type'], trim($_POST['title_en']), trim($_POST['description_en']), (int)$_POST['sort_order']]);
    set_flash('success', 'Item added.');
    header('Location: distributor-content.php');
    exit;
}

$items = $db->query("SELECT * FROM distributor_content ORDER BY content_type, sort_order")->fetchAll();
?>
<div class="panel">
  <h3 style="margin-bottom:14px;">Distributor Page Sections</h3>
  <table class="data-table">
    <thead><tr><th>Type</th><th>Title</th><th>Description</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><strong><?= e($it['content_type']) ?></strong></td>
          <td><?= e($it['title_en']) ?></td>
          <td><?= e(mb_strimwidth($it['description_en'], 0, 80, '...')) ?></td>
          <td><a href="?del=<?= (int)$it['id'] ?>&csrf=<?= e(csrf_token()) ?>" onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<form method="POST" class="panel">
  <?= csrf_field() ?>
  <h3 style="margin-bottom:12px;">Add Item</h3>
  <div class="form-group">
    <label class="form-label">Section Type</label>
    <select name="content_type" class="form-control">
      <option value="benefit">Benefit</option>
      <option value="eligibility">Eligibility</option>
      <option value="step">How It Works Step</option>
      <option value="faq">FAQ</option>
    </select>
  </div>
  <div class="form-group"><label class="form-label">Title *</label><input type="text" name="title_en" class="form-control" required></div>
  <div class="form-group"><label class="form-label">Description *</label><textarea name="description_en" rows="3" class="form-control" required></textarea></div>
  <div class="form-group"><label class="form-label">Sort Order</label><input type="number" name="sort_order" value="1" class="form-control"></div>
  <button type="submit" class="btn btn-primary">Add Item</button>
</form>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
