<?php
$adminTitle = 'Product Form';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
$cats = $db->query("SELECT id, name_en FROM categories ORDER BY sort_order ASC")->fetchAll();
$prod = ['category_id'=>1,'slug'=>'','name_en'=>'','name_hi'=>'','name_bn'=>'','name_or'=>'','short_desc_en'=>'','short_desc_hi'=>'','short_desc_bn'=>'','short_desc_or'=>'','description_en'=>'','description_hi'=>'','description_bn'=>'','description_or'=>'','benefits_en'=>'','benefits_hi'=>'','benefits_bn'=>'','benefits_or'=>'','usage_en'=>'','usage_hi'=>'','usage_bn'=>'','usage_or'=>'','main_image'=>'','is_featured'=>0,'status'=>1,'meta_title'=>'','meta_description'=>''];

if ($id > 0) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $prod = $stmt->fetch() ?: $prod;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $nameEn = trim($_POST['name_en'] ?? '');
    $sl = trim($_POST['slug'] ?? '') ?: slug($nameEn);
    $imgPath = $prod['main_image'];

    if (!empty($_FILES['main_image']['name'])) {
        $up = upload_image($_FILES['main_image'], 'products');
        if ($up['success']) $imgPath = $up['path'];
    }

    $params = [
        (int)$_POST['category_id'], $sl,
        $nameEn, trim($_POST['name_hi'] ?? ''), trim($_POST['name_bn'] ?? ''), trim($_POST['name_or'] ?? ''),
        trim($_POST['short_desc_en'] ?? ''), trim($_POST['short_desc_hi'] ?? ''), trim($_POST['short_desc_bn'] ?? ''), trim($_POST['short_desc_or'] ?? ''),
        trim($_POST['description_en'] ?? ''), trim($_POST['description_hi'] ?? ''), trim($_POST['description_bn'] ?? ''), trim($_POST['description_or'] ?? ''),
        trim($_POST['benefits_en'] ?? ''), trim($_POST['benefits_hi'] ?? ''), trim($_POST['benefits_bn'] ?? ''), trim($_POST['benefits_or'] ?? ''),
        trim($_POST['usage_en'] ?? ''), trim($_POST['usage_hi'] ?? ''), trim($_POST['usage_bn'] ?? ''), trim($_POST['usage_or'] ?? ''),
        $imgPath, isset($_POST['is_featured']) ? 1 : 0, isset($_POST['status']) ? 1 : 0,
        trim($_POST['meta_title'] ?? ''), trim($_POST['meta_description'] ?? '')
    ];

    if ($id > 0) {
        $params[] = $id;
        $db->prepare("UPDATE products SET category_id=?, slug=?, name_en=?, name_hi=?, name_bn=?, name_or=?, short_desc_en=?, short_desc_hi=?, short_desc_bn=?, short_desc_or=?, description_en=?, description_hi=?, description_bn=?, description_or=?, benefits_en=?, benefits_hi=?, benefits_bn=?, benefits_or=?, usage_en=?, usage_hi=?, usage_bn=?, usage_or=?, main_image=?, is_featured=?, status=?, meta_title=?, meta_description=? WHERE id=?")->execute($params);
        log_activity('Update', 'Products', "Updated product {$nameEn}");
    } else {
        $db->prepare("INSERT INTO products (category_id, slug, name_en, name_hi, name_bn, name_or, short_desc_en, short_desc_hi, short_desc_bn, short_desc_or, description_en, description_hi, description_bn, description_or, benefits_en, benefits_hi, benefits_bn, benefits_or, usage_en, usage_hi, usage_bn, usage_or, main_image, is_featured, status, meta_title, meta_description) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute($params);
        $id = (int)$db->lastInsertId();
        log_activity('Create', 'Products', "Created product {$nameEn}");
    }

    set_flash('success', 'Product saved successfully.');
    header('Location: products.php');
    exit;
}
?>
<form method="POST" enctype="multipart/form-data" class="panel lang-group">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label">Category *</label>
    <select name="category_id" class="form-control" required>
      <?php foreach ($cats as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= (int)$prod['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name_en']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="lang-tabs">
    <button type="button" class="lang-tab-btn active" data-lang="en">EN</button>
    <button type="button" class="lang-tab-btn" data-lang="hi">हिं</button>
    <button type="button" class="lang-tab-btn" data-lang="bn">বাং</button>
    <button type="button" class="lang-tab-btn" data-lang="or">ଓଡ଼ି</button>
  </div>

  <?php foreach (['en', 'hi', 'bn', 'or'] as $i => $l): ?>
    <div class="lang-pane <?= $i === 0 ? 'active' : '' ?>" data-lang="<?= $l ?>">
      <div class="form-group"><label class="form-label">Product Name (<?= strtoupper($l) ?>)</label><input type="text" name="name_<?= $l ?>" value="<?= e($prod['name_' . $l]) ?>" class="form-control" <?= $l === 'en' ? 'required' : '' ?>></div>
      <div class="form-group"><label class="form-label">Short Description (<?= strtoupper($l) ?>)</label><textarea name="short_desc_<?= $l ?>" rows="2" class="form-control"><?= e($prod['short_desc_' . $l]) ?></textarea></div>
      <div class="form-group"><label class="form-label">Full Description (<?= strtoupper($l) ?>)</label><textarea name="description_<?= $l ?>" rows="4" class="form-control"><?= e($prod['description_' . $l]) ?></textarea></div>
      <div class="form-group"><label class="form-label">Benefits (one per line, <?= strtoupper($l) ?>)</label><textarea name="benefits_<?= $l ?>" rows="3" class="form-control"><?= e($prod['benefits_' . $l]) ?></textarea></div>
      <div class="form-group"><label class="form-label">Usage (<?= strtoupper($l) ?>)</label><textarea name="usage_<?= $l ?>" rows="2" class="form-control"><?= e($prod['usage_' . $l]) ?></textarea></div>
    </div>
  <?php endforeach; ?>

  <div class="form-group"><label class="form-label">Slug</label><input type="text" name="slug" value="<?= e($prod['slug']) ?>" class="form-control"></div>
  <div class="form-group"><label class="form-label">Main Image</label><input type="file" name="main_image" class="form-control" accept="image/*"></div>
  <div class="form-group"><label class="form-label">SEO Meta Title</label><input type="text" name="meta_title" value="<?= e($prod['meta_title']) ?>" class="form-control"></div>
  <div class="form-group"><label class="form-label">SEO Meta Description</label><textarea name="meta_description" rows="2" class="form-control"><?= e($prod['meta_description']) ?></textarea></div>
  <div class="form-group"><label><input type="checkbox" name="is_featured" <?= $prod['is_featured'] ? 'checked' : '' ?>> Featured Product</label></div>
  <div class="form-group"><label><input type="checkbox" name="status" <?= $prod['status'] ? 'checked' : '' ?>> Active</label></div>
  <button type="submit" class="btn btn-primary">Save Product</button>
</form>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
