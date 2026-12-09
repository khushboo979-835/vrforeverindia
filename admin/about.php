<?php
$adminTitle = 'About & Static Pages';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();

$slug = $_GET['slug'] ?? 'about';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $sl = $_POST['slug'];
    $db->prepare("UPDATE pages SET title_en=?, title_hi=?, title_bn=?, title_or=?, content_en=?, content_hi=?, content_bn=?, content_or=? WHERE slug=?")
       ->execute([$_POST['title_en'], $_POST['title_hi'], $_POST['title_bn'], $_POST['title_or'], $_POST['content_en'], $_POST['content_hi'], $_POST['content_bn'], $_POST['content_or'], $sl]);
    log_activity('Update', 'Pages', "Updated page {$sl}");
    set_flash('success', 'Page updated.');
    header('Location: about.php?slug=' . urlencode($sl));
    exit;
}

$stmt = $db->prepare("SELECT * FROM pages WHERE slug = ? LIMIT 1");
$stmt->execute([$slug]);
$page = $stmt->fetch();
?>
<div class="panel" style="display:flex;gap:10px;">
  <a href="?slug=about" class="btn btn-sm <?= $slug==='about'?'btn-primary':'btn-orange' ?>">About Us</a>
  <a href="?slug=privacy-policy" class="btn btn-sm <?= $slug==='privacy-policy'?'btn-primary':'btn-orange' ?>">Privacy Policy</a>
  <a href="?slug=terms-and-conditions" class="btn btn-sm <?= $slug==='terms-and-conditions'?'btn-primary':'btn-orange' ?>">Terms & Conditions</a>
</div>

<?php if ($page): ?>
<form method="POST" class="panel lang-group">
  <?= csrf_field() ?>
  <input type="hidden" name="slug" value="<?= e($page['slug']) ?>">
  <div class="lang-tabs">
    <button type="button" class="lang-tab-btn active" data-lang="en">EN</button>
    <button type="button" class="lang-tab-btn" data-lang="hi">हिं</button>
    <button type="button" class="lang-tab-btn" data-lang="bn">বাং</button>
    <button type="button" class="lang-tab-btn" data-lang="or">ଓଡ଼ି</button>
  </div>
  <?php foreach (['en','hi','bn','or'] as $i => $l): ?>
    <div class="lang-pane <?= $i===0?'active':'' ?>" data-lang="<?= $l ?>">
      <div class="form-group"><label class="form-label">Title (<?= strtoupper($l) ?>)</label><input type="text" name="title_<?= $l ?>" value="<?= e($page['title_'.$l]) ?>" class="form-control"></div>
      <div class="form-group"><label class="form-label">Content (HTML allowed, <?= strtoupper($l) ?>)</label><textarea name="content_<?= $l ?>" rows="8" class="form-control"><?= e($page['content_'.$l]) ?></textarea></div>
    </div>
  <?php endforeach; ?>
  <button type="submit" class="btn btn-primary">Save Page</button>
</form>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
