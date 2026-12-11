<?php
$pageTitle = 'Leadership';
require_once __DIR__ . '/includes/header.php';
$leaders = getDB()->query("SELECT * FROM leadership WHERE status = 1 ORDER BY sort_order ASC")->fetchAll();
?>
<section class="section-cream" style="padding:130px 0 60px;">
  <div class="container">
    <h1><?= e(t('nav_leadership')) ?></h1>
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(t('nav_home')) ?></a> / <span><?= e(t('nav_leadership')) ?></span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid-4">
      <?php foreach ($leaders as $l): ?>
        <div class="card" style="text-align:center;">
          <div style="height:220px;background:var(--bg-soft);display:flex;align-items:center;justify-content:center;overflow:hidden;">
            <?php if (!empty($l['photo'])): ?>
              <img src="<?= e(url($l['photo'])) ?>" alt="<?= e($l['name']) ?>" style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
              <span style="font-size:3.5rem;">👤</span>
            <?php endif; ?>
          </div>
          <div class="card-body">
            <h3 style="font-size:1.1rem;margin-bottom:4px;"><?= e($l['name']) ?></h3>
            <p style="color:var(--primary-purple);font-weight:600;font-size:0.85rem;margin-bottom:10px;"><?= e(tField($l, 'designation')) ?></p>
            <p style="color:var(--muted);font-size:0.88rem;margin-bottom:14px;"><?= e(mb_strimwidth(tField($l, 'bio'), 0, 95, '...')) ?></p>
            <button class="btn btn-outline btn-sm" onclick="openLeaderModal('<?= e(addslashes($l['name'])) ?>', '<?= e(addslashes(tField($l, 'designation'))) ?>', '<?= e(addslashes(tField($l, 'bio'))) ?>')"><?= e(t('btn_read_more')) ?></button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div id="leaderModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:2000;align-items:center;justify-content:center;padding:20px;">
  <div class="card card-body" style="max-width:520px;width:100%;position:relative;">
    <button onclick="document.getElementById('leaderModal').style.display='none'" style="position:absolute;top:14px;right:16px;background:none;border:none;font-size:1.4rem;cursor:pointer;">✕</button>
    <h3 id="lmName" style="margin-bottom:4px;"></h3>
    <p id="lmDesig" style="color:var(--primary-purple);font-weight:600;margin-bottom:14px;"></p>
    <p id="lmBio" style="color:var(--text);line-height:1.7;"></p>
  </div>
</div>
<script>
function openLeaderModal(name, desig, bio) {
  document.getElementById('lmName').textContent = name;
  document.getElementById('lmDesig').textContent = desig;
  document.getElementById('lmBio').textContent = bio;
  document.getElementById('leaderModal').style.display = 'flex';
}
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
