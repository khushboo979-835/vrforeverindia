<?php
$adminTitle = 'Leadership Member';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$m = ['name'=>'','designation_en'=>'','designation_hi'=>'','designation_bn'=>'','designation_or'=>'','bio_en'=>'','bio_hi'=>'','bio_bn'=>'','bio_or'=>'','photo'=>'','sort_order'=>0,'status'=>1];
if ($id > 0) {
    $s = $db->prepare("SELECT * FROM leadership WHERE id=?");
    $s->execute([$id]);
    $m = $s->fetch() ?: $m;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $photo = $m['photo'];
    if (!empty($_FILES['photo']['name'])) {
        $up = upload_image($_FILES['photo'], 'leadership');
        if ($up['success']) $photo = $up['path'];
    }
    $params = [trim($_POST['name']), $_POST['designation_en'], $_POST['designation_hi'], $_POST['designation_bn'], $_POST['designation_or'], $_POST['bio_en'], $_POST['bio_hi'], $_POST['bio_bn'], $_POST['bio_or'], $photo, (int)$_POST['sort_order'], isset($_POST['status'])?1:0];
    if ($id > 0) {
        $params[] = $id;
        $db->prepare("UPDATE leadership SET name=?, designation_en=?, designation_hi=?, designation_bn=?, designation_or=?, bio_en=?, bio_hi=?, bio_bn=?, bio_or=?, photo=?, sort_order=?, status=? WHERE id=?")->execute($params);
    } else {
        $db->prepare("INSERT INTO leadership (name, designation_en, designation_hi, designation_bn, designation_or, bio_en, bio_hi, bio_bn, bio_or, photo, sort_order, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")->execute($params);
    }
    set_flash('success', 'Leadership member saved.');
    header('Location: leadership.php');
    exit;
}
?>
<form method="POST" enctype="multipart/form-data" class="panel lang-group">
  <?= csrf_field() ?>
  <div class="form-group"><label class="form-label">Full Name *</label><input type="text" name="name" value="<?= e($m['name']) ?>" class="form-control" required></div>
  <div class="lang-tabs">
    <button type="button" class="lang-tab-btn active" data-lang="en">EN</button>
    <button type="button" class="lang-tab-btn" data-lang="hi">हिं</button>
    <button type="button" class="lang-tab-btn" data-lang="bn">বাং</button>
    <button type="button" class="lang-tab-btn" data-lang="or">ଓଡ଼ି</button>
  </div>
  <?php foreach (['en','hi','bn','or'] as $i => $l): ?>
    <div class="lang-pane <?= $i===0?'active':'' ?>" data-lang="<?= $l ?>">
      <div class="form-group"><label class="form-label">Designation (<?= strtoupper($l) ?>)</label><input type="text" name="designation_<?= $l ?>" value="<?= e($m['designation_'.$l]) ?>" class="form-control"></div>
      <div class="form-group"><label class="form-label">Bio (<?= strtoupper($l) ?>)</label><textarea name="bio_<?= $l ?>" rows="4" class="form-control"><?= e($m['bio_'.$l]) ?></textarea></div>
    </div>
  <?php endforeach; ?>
  <div class="form-group"><label class="form-label">Photo</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
  <div class="form-group"><label class="form-label">Sort Order</label><input type="number" name="sort_order" value="<?= (int)$m['sort_order'] ?>" class="form-control"></div>
  <div class="form-group"><label><input type="checkbox" name="status" <?= $m['status']?'checked':'' ?>> Active</label></div>
  <button type="submit" class="btn btn-primary">Save Member</button>
</form>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
