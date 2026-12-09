<?php
$adminTitle = 'Site Settings';
require_once __DIR__ . '/includes/admin-header.php';
require_super_admin();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    foreach ($_POST['settings'] ?? [] as $k => $v) {
        $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        $stmt->execute([$k, trim($v)]);
    }
    log_activity('Update', 'Settings', 'Updated site settings');
    set_flash('success', 'Settings saved.');
    header('Location: settings.php');
    exit;
}

$rows = $db->query("SELECT setting_key, setting_value FROM settings")->fetchAll();
$settings = [];
foreach ($rows as $r) $settings[$r['setting_key']] = $r['setting_value'];
?>
<form method="POST" class="panel">
  <?= csrf_field() ?>
  <h3 style="margin-bottom:16px;">General & Contact Settings</h3>
  <?php foreach (['company_name','tagline','email','notification_email','phone','phone_alt','whatsapp','address','facebook_url','instagram_url','linkedin_url','map_embed','footer_text','meta_title','meta_description'] as $key): ?>
    <div class="form-group">
      <label class="form-label"><?= e(ucwords(str_replace('_', ' ', $key))) ?></label>
      <input type="text" name="settings[<?= e($key) ?>]" value="<?= e($settings[$key] ?? '') ?>" class="form-control">
    </div>
  <?php endforeach; ?>
  <button type="submit" class="btn btn-primary">Save Settings</button>
</form>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
