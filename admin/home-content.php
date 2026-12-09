<?php
$adminTitle = 'Home Content';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();

if (isset($_GET['del_slide'], $_GET['csrf']) && verify_csrf($_GET['csrf'])) {
    $db->prepare("DELETE FROM home_slides WHERE id = ?")->execute([(int)$_GET['del_slide']]);
    set_flash('success', 'Slide deleted.');
    header('Location: home-content.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $img = '';
    if (!empty($_FILES['image']['name'])) {
        $up = upload_image($_FILES['image'], 'slides');
        if ($up['success']) $img = $up['path'];
    }
    $db->prepare("INSERT INTO home_slides (title_en, title_hi, subtitle_en, subtitle_hi, cta_text_en, cta_link, image, sort_order, status) VALUES (?,?,?,?,?,?,?,?,1)")
       ->execute([trim($_POST['title_en']), trim($_POST['title_hi']), trim($_POST['subtitle_en']), trim($_POST['subtitle_hi']), trim($_POST['cta_text_en']), trim($_POST['cta_link']), $img, (int)$_POST['sort_order']]);
    log_activity('Create', 'Home Slides', 'Added hero slide');
    set_flash('success', 'Slide added.');
    header('Location: home-content.php');
    exit;
}

$slides = $db->query("SELECT * FROM home_slides ORDER BY sort_order ASC")->fetchAll();
?>
<div class="panel">
  <h3 style="margin-bottom:14px;">Hero Slides</h3>
  <table class="data-table">
    <thead><tr><th>Order</th><th>Title (EN)</th><th>CTA Link</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($slides as $s): ?>
        <tr>
          <td><?= (int)$s['sort_order'] ?></td>
          <td><?= e($s['title_en']) ?></td>
          <td><?= e($s['cta_link']) ?></td>
          <td><a href="?del_slide=<?= (int)$s['id'] ?>&csrf=<?= e(csrf_token()) ?>" onclick="return confirm('Delete slide?')" class="btn btn-danger btn-sm">Delete</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<form method="POST" enctype="multipart/form-data" class="panel">
  <?= csrf_field() ?>
  <h3 style="margin-bottom:14px;">Add New Slide</h3>
  <div class="form-group"><label class="form-label">Title (EN) *</label><input type="text" name="title_en" class="form-control" required></div>
  <div class="form-group"><label class="form-label">Title (HI)</label><input type="text" name="title_hi" class="form-control"></div>
  <div class="form-group"><label class="form-label">Subtitle (EN)</label><textarea name="subtitle_en" class="form-control"></textarea></div>
  <div class="form-group"><label class="form-label">Subtitle (HI)</label><textarea name="subtitle_hi" class="form-control"></textarea></div>
  <div class="form-group"><label class="form-label">CTA Button Text (EN)</label><input type="text" name="cta_text_en" value="Explore Products" class="form-control"></div>
  <div class="form-group"><label class="form-label">CTA Link</label><input type="text" name="cta_link" value="products.php" class="form-control"></div>
  <div class="form-group"><label class="form-label">Sort Order</label><input type="number" name="sort_order" value="1" class="form-control"></div>
  <div class="form-group"><label class="form-label">Background Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
  <button type="submit" class="btn btn-primary">Add Slide</button>
</form>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
