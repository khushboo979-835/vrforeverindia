<?php
$wa = preg_replace('/\D+/', '', getSetting('whatsapp', '919876543210'));
?>
  </main>
  <footer class="site-footer">
    <div class="container">
      <div class="footer-top-links">
        <a href="<?= e(url('products.php')) ?>"><?= e(t('footer_categories')) ?></a>
        <a href="<?= e(url('about.php')) ?>"><?= e(t('nav_about')) ?></a>
        <a href="<?= e(url('distributor.php')) ?>"><?= e(t('nav_distributor')) ?></a>
        <a href="<?= e(url('careers.php')) ?>"><?= e(t('nav_careers')) ?></a>
        <a href="<?= e(url('contact.php')) ?>"><?= e(t('nav_contact')) ?></a>
      </div>

      <div class="footer-mid">
        <div>
          <h4 style="color:#fff;margin-bottom:8px;">Pan-India Wellness</h4>
          <p style="max-width:340px;font-size:0.9rem;opacity:0.8;"><?= e(getSetting('footer_text')) ?></p>
        </div>
        <div style="text-align:right;">
          <p style="font-size:0.9rem;opacity:0.8;margin-bottom:8px;"><?= e(getSetting('address')) ?></p>
          <p style="font-size:0.9rem;color:#fff;"><?= e(getSetting('phone')) ?> &nbsp;•&nbsp; <?= e(getSetting('email')) ?></p>
        </div>
      </div>

      <div class="footer-wordmark">VR Forever</div>

      <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;font-size:0.82rem;opacity:0.65;margin-top:16px;">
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
  <script defer src="<?= e(url('assets/js/core/lenis-init.js')) ?>"></script>
  <script defer src="<?= e(url('assets/js/core/header.js')) ?>"></script>
  <script defer src="<?= e(url('assets/js/animations/scroll-reveal.js')) ?>"></script>
  <script defer src="<?= e(url('assets/js/components/drawer.js')) ?>"></script>
  <script defer src="<?= e(url('assets/js/forms.js')) ?>"></script>
</body>
</html>
