<?php
$footerCats = [];
try {
    $footerCats = getDB()->query("SELECT slug, name_en, name_hi, name_bn, name_or FROM categories WHERE status = 1 ORDER BY sort_order ASC LIMIT 6")->fetchAll();
} catch (Throwable $e) {}
$wa = preg_replace('/\D+/', '', getSetting('whatsapp', '919876543210'));
?>
  </main>
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <img src="<?= e(url(getSetting('logo', 'assets/images/logo.png'))) ?>" alt="<?= e(getSetting('company_name')) ?>" style="height:54px;background:#fff;padding:6px;border-radius:12px;margin-bottom:14px;">
          <p style="font-size:0.92rem;opacity:0.85;"><?= e(getSetting('footer_text')) ?></p>
        </div>
        <div>
          <h4><?= e(t('footer_quick_links')) ?></h4>
          <ul>
            <li><a href="<?= e(url('about.php')) ?>"><?= e(t('nav_about')) ?></a></li>
            <li><a href="<?= e(url('leadership.php')) ?>"><?= e(t('nav_leadership')) ?></a></li>
            <li><a href="<?= e(url('distributor.php')) ?>"><?= e(t('nav_distributor')) ?></a></li>
            <li><a href="<?= e(url('careers.php')) ?>"><?= e(t('nav_careers')) ?></a></li>
            <li><a href="<?= e(url('contact.php')) ?>"><?= e(t('nav_contact')) ?></a></li>
          </ul>
        </div>
        <div>
          <h4><?= e(t('footer_categories')) ?></h4>
          <ul>
            <?php foreach ($footerCats as $fc): ?>
              <li><a href="<?= e(url('category.php?slug=' . urlencode($fc['slug']))) ?>"><?= e(tField($fc, 'name')) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div>
          <h4><?= e(t('footer_contact_info')) ?></h4>
          <ul>
            <li>📍 <?= e(getSetting('address')) ?></li>
            <li>📞 <?= e(getSetting('phone')) ?></li>
            <li>✉️ <?= e(getSetting('email')) ?></li>
          </ul>
        </div>
      </div>

      <div class="footer-wordmark">VR FOREVER</div>

      <div style="border-top:1px solid rgba(255,255,255,0.12);padding-top:20px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;font-size:0.85rem;opacity:0.8;">
        <span>&copy; <?= date('Y') ?> <?= e(getSetting('company_name')) ?>. <?= e(t('footer_rights')) ?></span>
        <span><a href="<?= e(url('page.php?slug=privacy-policy')) ?>"><?= e(t('privacy_policy')) ?></a> &nbsp;|&nbsp; <a href="<?= e(url('page.php?slug=terms-and-conditions')) ?>"><?= e(t('terms_conditions')) ?></a></span>
      </div>
    </div>
  </footer>

  <!-- Enquiry Side Drawer -->
  <div class="drawer-backdrop" id="drawerBackdrop" onclick="closeEnquiryDrawer()"></div>
  <aside class="enquiry-drawer" id="enquiryDrawer">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
      <h3><?= e(t('btn_enquire_now')) ?></h3>
      <button onclick="closeEnquiryDrawer()" style="background:none;border:none;font-size:1.4rem;cursor:pointer;">✕</button>
    </div>
    <form action="<?= e(url('api/submit-contact.php')) ?>" method="POST" data-ajax-form>
      <?= csrf_field() ?>
      <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">
      <div class="form-alert"></div>
      <div class="form-group"><label class="form-label"><?= e(t('lbl_name')) ?> *</label><input type="text" name="name" class="form-control" required></div>
      <div class="form-group"><label class="form-label"><?= e(t('lbl_phone')) ?> *</label><input type="tel" name="phone" class="form-control" pattern="[6-9][0-9]{9}" required></div>
      <div class="form-group"><label class="form-label"><?= e(t('lbl_email')) ?> *</label><input type="email" name="email" class="form-control" required></div>
      <div class="form-group"><label class="form-label"><?= e(t('lbl_product_interest')) ?></label><input type="text" name="product_interest" id="drawerProductInput" class="form-control"></div>
      <div class="form-group"><label class="form-label"><?= e(t('lbl_message')) ?> *</label><textarea name="message" rows="3" class="form-control" required></textarea></div>
      <button type="submit" class="btn btn-primary" style="width:100%;"><?= e(t('btn_submit')) ?></button>
    </form>
  </aside>

  <a href="https://wa.me/<?= e($wa) ?>" class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">💬</a>
  <button class="back-to-top" id="backToTop" aria-label="Back to top">↑</button>

  <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.8.1/dist/vanilla-tilt.min.js"></script>
  <script defer src="<?= e(url('assets/js/core/preloader.js')) ?>"></script>
  <script defer src="<?= e(url('assets/js/core/lenis-init.js')) ?>"></script>
  <script defer src="<?= e(url('assets/js/core/cursor.js')) ?>"></script>
  <script defer src="<?= e(url('assets/js/core/header.js')) ?>"></script>
  <script defer src="<?= e(url('assets/js/animations/scroll-reveal.js')) ?>"></script>
  <script defer src="<?= e(url('assets/js/components/drawer.js')) ?>"></script>
  <script defer src="<?= e(url('assets/js/forms.js')) ?>"></script>
</body>
</html>
