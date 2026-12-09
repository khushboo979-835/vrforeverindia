<?php
$adminTitle = 'Category Form';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
$cat = ['name_en'=>'','name_hi'=>'','name_bn'=>'','name_or'=>'','description_en'=>'','description_hi'=>'','description_bn'=>'','description_or'=>'','slug'=>'','sort_order'=>0,'status'=>1,'is_adult'=>0,'image'=>''];
if ($id > 0) {
    $stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $cat = $stmt->fetch() ?: $cat;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $nameEn = trim($_POST['name_en'] ?? '');
    $sl = trim($_POST['slug'] ?? '') ?: slug($nameEn);
    $imgPath = $cat['image'];

    if (!empty($_FILES['image']['name'])) {
        $up = upload_image($_FILES['image'], 'categories');
        if ($up['success']) $imgPath = $up['path'];
    }

    $data = [
        $sl, $nameEn, trim($_POST['name_hi'] ?? ''), trim($_POST['name_bn'] ?? ''), trim($_POST['name_or'] ?? ''),
        trim($_POST['description_en'] ?? ''), trim($_POST['description_hi'] ?? ''), trim($_POST['description_bn'] ?? ''), trim($_POST['description_or'] ?? ''),
        $imgPath, isset($_POST['is_adult']) ? 1 : 0, (int)($_POST['sort_order'] ?? 0), isset($_POST['status']) ? 1 : 0
    ];

    if ($id > 0) {
        $data[] = $id;
        $db->prepare("UPDATE categories SET slug=?, name_en=?, name_hi=?, name_bn=?, name_or=?, description_en=?, description_hi=?, description_bn=?, description_or=?, image=?, is_adult=?, sort_order=?, status=? WHERE id=?")->execute($data);
        log_activity('Update', 'Categories', "Updated category {$nameEn}");
    } else {
        $db->prepare("INSERT INTO categories (slug, name_en, name_hi, name_bn, name_or, description_en, description_hi, description_bn, description_or, image, is_adult, sort_order, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute($data);
        log_activity('Create', 'Categories', "Created category {$nameEn}");
    }
    set_flash('success', 'Category saved successfully.');
    header('Location: categories.php');
    exit;
}
?>
<form method="POST" enctype="multipart/form-data" class="panel lang-group">
  <?= csrf_field() ?>
  <div class="lang-tabs">
    <button type="button" class="lang-tab-btn active" data-lang="en">EN</button>
    <button type="button" class="lang-tab-btn" data-lang="hi">हिं</button>
    <button type="button" class="lang-tab-btn" data-lang="bn">বাং</button>
    <button type="button" class="lang-tab-btn" data-lang="or">ଓଡ଼ି</button>
  </div>
  <?php foreach (['en', 'hi', 'bn', 'or'] as $i => $l): ?>
    <div class="lang-pane <?= $i === 0 ? 'active' : '' ?>" data-lang="<?= $l ?>">
      <div class="form-group">
        <label class="form-label">Name (<?= strtoupper($l) ?>) <?= $l === 'en' ? '*' : '' ?></label>
        <input type="text" name="name_<?= $l ?>" value="<?= e($cat['name_' . $l]) ?>" class="form-control" <?= $l === 'en' ? 'required' : '' ?>>
      </div>
      <div class="form-group">
        <label class="form-label">Description (<?= strtoupper($l) ?>)</label>
        <textarea name="description_<?= $l ?>" rows="3" class="form-control"><?= e($cat['description_' . $l]) ?></textarea>
      </div>
    </div>
  <?php endforeach; ?>
  <div class="form-group"><label class="form-label">Slug</label><input type="text" name="slug" value="<?= e($cat['slug']) ?>" class="form-control"></div>
  <div class="form-group"><label class="form-label">Sort Order</label><input type="number" name="sort_order" value="<?= (int)$cat['sort_order'] ?>" class="form-control"></div>
  <div class="form-group"><label class="form-label">Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
  <div class="form-group"><label><input type="checkbox" name="is_adult" <?= $cat['is_adult'] ? 'checked' : '' ?>> 18+ Adult Category Notice</label></div>
  <div class="form-group"><label><input type="checkbox" name="status" <?= $cat['status'] ? 'checked' : '' ?>> Active</label></div>
  <button type="submit" class="btn btn-primary">Save Category</button>
</form>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
