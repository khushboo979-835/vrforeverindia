<?php
$adminTitle = 'Lead Details';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();
$type = ($_GET['type'] ?? 'contact') === 'distributor' ? 'distributor' : 'contact';
$table = $type === 'distributor' ? 'distributor_inquiries' : 'contact_inquiries';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $db->prepare("UPDATE {$table} SET status = ?, notes = ? WHERE id = ?")->execute([$_POST['status'], $_POST['notes'], $id]);
    set_flash('success', 'Lead updated.');
    header("Location: lead-view.php?type={$type}&id={$id}");
    exit;
}

$stmt = $db->prepare("SELECT * FROM {$table} WHERE id = ?");
$stmt->execute([$id]);
$lead = $stmt->fetch();
if (!$lead) { echo '<div class="alert alert-error">Lead not found.</div>'; require __DIR__ . '/includes/admin-footer.php'; exit; }
?>
<div class="panel">
  <h3 style="margin-bottom:14px;">Lead #<?= (int)$lead['id'] ?> (<?= ucfirst($type) ?>)</h3>
  <?php foreach ($lead as $k => $v): if (in_array($k, ['id','ip_address'])) continue; ?>
    <p style="margin-bottom:6px;"><strong><?= e(ucwords(str_replace('_', ' ', $k))) ?>:</strong> <?= nl2br(e((string)$v)) ?></p>
  <?php endforeach; ?>
  <hr style="margin:18px 0;">
  <form method="POST">
    <?= csrf_field() ?>
    <div class="form-group">
      <label class="form-label">Status</label>
      <select name="status" class="form-control">
        <?php foreach (['New','Read','Contacted','Closed'] as $st): ?>
          <option value="<?= $st ?>" <?= $lead['status']===$st?'selected':'' ?>><?= $st ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group"><label class="form-label">Internal Notes</label><textarea name="notes" rows="3" class="form-control"><?= e($lead['notes']) ?></textarea></div>
    <button type="submit" class="btn btn-primary">Save</button>
  </form>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
