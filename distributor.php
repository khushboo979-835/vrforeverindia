<?php
$pageTitle = 'Become a Distributor';
require_once __DIR__ . '/includes/header.php';
$db = getDB();
$items = $db->query("SELECT * FROM distributor_content WHERE status = 1 ORDER BY sort_order ASC")->fetchAll();
$grouped = ['benefit' => [], 'eligibility' => [], 'step' => [], 'faq' => []];
foreach ($items as $it) {
    $grouped[$it['content_type']][] = $it;
}
?>
<section class="section-cream" style="padding:130px 0 60px;">
  <div class="container">
    <h1><?= e(t('nav_distributor')) ?></h1>
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(t('nav_home')) ?></a> / <span><?= e(t('nav_distributor')) ?></span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header"><h2>Partnership Benefits</h2></div>
    <div class="grid grid-3" style="margin-bottom:50px;">
      <?php foreach ($grouped['benefit'] as $b): ?>
        <div class="card card-body">
          <h4 style="color:var(--primary-purple);margin-bottom:8px;"><?= e(tField($b, 'title')) ?></h4>
          <p style="color:var(--muted);"><?= e(tField($b, 'description')) ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="grid grid-2" style="margin-bottom:50px;">
      <div class="card card-body">
        <h3 style="margin-bottom:16px;">Eligibility Criteria</h3>
        <?php foreach ($grouped['eligibility'] as $el): ?>
          <div style="margin-bottom:14px;">
            <strong>✓ <?= e(tField($el, 'title')) ?></strong>
            <p style="color:var(--muted);font-size:0.92rem;"><?= e(tField($el, 'description')) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="card card-body">
        <h3 style="margin-bottom:16px;">How It Works</h3>
        <?php foreach ($grouped['step'] as $st): ?>
          <div style="margin-bottom:14px;">
            <strong style="color:var(--primary-purple);"><?= e(tField($st, 'title')) ?></strong>
            <p style="color:var(--muted);font-size:0.92rem;"><?= e(tField($st, 'description')) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if (!empty($grouped['faq'])): ?>
      <div style="margin-bottom:50px;">
        <h3 style="margin-bottom:16px;text-align:center;">Frequently Asked Questions</h3>
        <div class="grid grid-2">
          <?php foreach ($grouped['faq'] as $f): ?>
            <div class="card card-body">
              <h4 style="margin-bottom:6px;"><?= e(tField($f, 'title')) ?></h4>
              <p style="color:var(--muted);font-size:0.92rem;"><?= e(tField($f, 'description')) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <div id="distributor-form" class="card card-body" style="max-width:860px;margin:0 auto;">
      <h2 style="margin-bottom:8px;">Distributor Registration Form</h2>
      <p style="color:var(--muted);margin-bottom:24px;">Fill in your details below and our regional team will contact you within 48 hours.</p>
      <form action="<?= e(url('api/submit-distributor.php')) ?>" method="POST" data-ajax-form>
        <?= csrf_field() ?>
        <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">
        <div class="form-alert"></div>
        <div class="grid grid-2">
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_name')) ?> *</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_firm_name')) ?> *</label>
            <input type="text" name="firm_name" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_phone')) ?> *</label>
            <input type="tel" name="phone" class="form-control" pattern="[6-9][0-9]{9}" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_email')) ?> *</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_state')) ?> *</label>
            <input type="text" name="state" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_district')) ?> *</label>
            <input type="text" name="district" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_city')) ?> *</label>
            <input type="text" name="city" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_gst')) ?></label>
            <input type="text" name="gst_no" class="form-control">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label"><?= e(t('lbl_address')) ?> *</label>
          <textarea name="address" rows="2" class="form-control" required></textarea>
        </div>
        <div class="form-group">
          <label class="form-label"><?= e(t('lbl_existing_business')) ?></label>
          <input type="text" name="existing_business" class="form-control">
        </div>
        <div class="form-group">
          <label class="form-label"><?= e(t('lbl_message')) ?></label>
          <textarea name="message" rows="3" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-primary"><?= e(t('btn_submit')) ?></button>
      </form>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
