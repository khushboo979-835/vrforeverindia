<?php
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
$preProduct = trim($_GET['product'] ?? '');
?>
<section class="section-cream" style="padding:130px 0 60px;">
  <div class="container">
    <h1><?= e(t('nav_contact')) ?></h1>
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(t('nav_home')) ?></a> / <span><?= e(t('nav_contact')) ?></span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid-2" style="align-items:start;">
      <div class="card card-body">
        <h3 style="margin-bottom:16px;">Get In Touch</h3>
        <p style="margin-bottom:10px;"><strong>Address:</strong><br><?= e(getSetting('address')) ?></p>
        <p style="margin-bottom:10px;"><strong>Phone:</strong><br><?= e(getSetting('phone')) ?> | <?= e(getSetting('phone_alt')) ?></p>
        <p style="margin-bottom:20px;"><strong>Email:</strong><br><?= e(getSetting('email')) ?></p>
        <?php if ($map = getSetting('map_embed')): ?>
          <iframe src="<?= e($map) ?>" width="100%" height="280" style="border:0;border-radius:8px;" allowfullscreen="" loading="lazy"></iframe>
        <?php endif; ?>
      </div>

      <div class="card card-body">
        <h3 style="margin-bottom:16px;">Send Us an Inquiry</h3>
        <form action="<?= e(url('api/submit-contact.php')) ?>" method="POST" data-ajax-form>
          <?= csrf_field() ?>
          <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">
          <div class="form-alert"></div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_name')) ?> *</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label"><?= e(t('lbl_email')) ?> *</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
              <label class="form-label"><?= e(t('lbl_phone')) ?> *</label>
              <input type="tel" name="phone" class="form-control" pattern="[6-9][0-9]{9}" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_subject')) ?></label>
            <input type="text" name="subject" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_product_interest')) ?></label>
            <input type="text" name="product_interest" value="<?= e($preProduct) ?>" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_message')) ?> *</label>
            <textarea name="message" rows="4" class="form-control" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary"><?= e(t('btn_submit')) ?></button>
        </form>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
