<?php
$adminTitle = 'Job Form';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$job = ['slug'=>'','title_en'=>'','title_hi'=>'','title_bn'=>'','title_or'=>'','department'=>'','location'=>'','job_type'=>'Full-Time','experience'=>'','qualification'=>'','description_en'=>'','description_hi'=>'','description_bn'=>'','description_or'=>'','last_date'=>'','status'=>1];
if ($id > 0) {
    $s = $db->prepare("SELECT * FROM jobs WHERE id=?");
    $s->execute([$id]);
    $job = $s->fetch() ?: $job;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $sl = trim($_POST['slug']) ?: slug($_POST['title_en']);
    $params = [$sl, $_POST['title_en'], $_POST['title_hi'], $_POST['title_bn'], $_POST['title_or'], $_POST['department'], $_POST['location'], $_POST['job_type'], $_POST['experience'], $_POST['qualification'], $_POST['description_en'], $_POST['description_hi'], $_POST['description_bn'], $_POST['description_or'], $_POST['last_date'] ?: null, isset($_POST['status'])?1:0];
    if ($id > 0) {
        $params[] = $id;
        $db->prepare("UPDATE jobs SET slug=?, title_en=?, title_hi=?, title_bn=?, title_or=?, department=?, location=?, job_type=?, experience=?, qualification=?, description_en=?, description_hi=?, description_bn=?, description_or=?, last_date=?, status=? WHERE id=?")->execute($params);
    } else {
        $db->prepare("INSERT INTO jobs (slug, title_en, title_hi, title_bn, title_or, department, location, job_type, experience, qualification, description_en, description_hi, description_bn, description_or, last_date, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute($params);
    }
    set_flash('success', 'Job saved.');
    header('Location: jobs.php');
    exit;
}
?>
<form method="POST" class="panel lang-group">
  <?= csrf_field() ?>
  <div class="lang-tabs">
    <button type="button" class="lang-tab-btn active" data-lang="en">EN</button>
    <button type="button" class="lang-tab-btn" data-lang="hi">हिं</button>
    <button type="button" class="lang-tab-btn" data-lang="bn">বাং</button>
    <button type="button" class="lang-tab-btn" data-lang="or">ଓଡ଼ି</button>
  </div>
  <?php foreach (['en','hi','bn','or'] as $i => $l): ?>
    <div class="lang-pane <?= $i===0?'active':'' ?>" data-lang="<?= $l ?>">
      <div class="form-group"><label class="form-label">Job Title (<?= strtoupper($l) ?>)</label><input type="text" name="title_<?= $l ?>" value="<?= e($job['title_'.$l]) ?>" class="form-control" <?= $l==='en'?'required':'' ?>></div>
      <div class="form-group"><label class="form-label">Description (<?= strtoupper($l) ?>)</label><textarea name="description_<?= $l ?>" rows="4" class="form-control"><?= e($job['description_'.$l]) ?></textarea></div>
    </div>
  <?php endforeach; ?>
  <div class="form-group"><label class="form-label">Department *</label><input type="text" name="department" value="<?= e($job['department']) ?>" class="form-control" required></div>
  <div class="form-group"><label class="form-label">Location *</label><input type="text" name="location" value="<?= e($job['location']) ?>" class="form-control" required></div>
  <div class="form-group"><label class="form-label">Job Type</label>
    <select name="job_type" class="form-control">
      <?php foreach (['Full-Time','Part-Time','Contract','Internship'] as $jt): ?>
        <option value="<?= $jt ?>" <?= $job['job_type']===$jt?'selected':'' ?>><?= $jt ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-group"><label class="form-label">Experience *</label><input type="text" name="experience" value="<?= e($job['experience']) ?>" class="form-control" required></div>
  <div class="form-group"><label class="form-label">Qualification *</label><input type="text" name="qualification" value="<?= e($job['qualification']) ?>" class="form-control" required></div>
  <div class="form-group"><label class="form-label">Last Date</label><input type="date" name="last_date" value="<?= e($job['last_date']) ?>" class="form-control"></div>
  <div class="form-group"><label class="form-label">Slug</label><input type="text" name="slug" value="<?= e($job['slug']) ?>" class="form-control"></div>
  <div class="form-group"><label><input type="checkbox" name="status" <?= $job['status']?'checked':'' ?>> Open</label></div>
  <button type="submit" class="btn btn-primary">Save Job</button>
</form>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
