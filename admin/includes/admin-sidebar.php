<?php $cur = basename($_SERVER['PHP_SELF']); ?>
<aside class="admin-sidebar">
  <div class="sidebar-brand">
    <img src="<?= e(url('assets/images/logo.png')) ?>" alt="VR Forever">
    <span style="font-weight:700;font-size:0.95rem;">VR Forever</span>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="<?= $cur === 'dashboard.php' ? 'active' : '' ?>">📊 Dashboard</a>
    <a href="categories.php" class="<?= in_array($cur, ['categories.php', 'category-form.php']) ? 'active' : '' ?>">📁 Categories</a>
    <a href="products.php" class="<?= in_array($cur, ['products.php', 'product-form.php']) ? 'active' : '' ?>">📦 Products</a>
    <a href="home-content.php" class="<?= $cur === 'home-content.php' ? 'active' : '' ?>">🏠 Home Content</a>
    <a href="about.php" class="<?= $cur === 'about.php' ? 'active' : '' ?>">ℹ️ About & Pages</a>
    <a href="leadership.php" class="<?= in_array($cur, ['leadership.php', 'leadership-form.php']) ? 'active' : '' ?>">👥 Leadership</a>
    <a href="distributor-content.php" class="<?= $cur === 'distributor-content.php' ? 'active' : '' ?>">🤝 Distributor Page</a>
    <a href="jobs.php" class="<?= in_array($cur, ['jobs.php', 'job-form.php', 'applications.php', 'application-view.php']) ? 'active' : '' ?>">💼 Careers & Jobs</a>
    <a href="leads-distributor.php" class="<?= $cur === 'leads-distributor.php' ? 'active' : '' ?>">📋 Distributor Leads</a>
    <a href="leads-contact.php" class="<?= $cur === 'leads-contact.php' ? 'active' : '' ?>">✉️ Contact Leads</a>
    <?php if (($_SESSION['admin_role'] ?? '') === 'super_admin'): ?>
      <a href="settings.php" class="<?= $cur === 'settings.php' ? 'active' : '' ?>">⚙️ Site Settings</a>
      <a href="users.php" class="<?= $cur === 'users.php' ? 'active' : '' ?>">🔐 Users & Roles</a>
      <a href="activity-log.php" class="<?= $cur === 'activity-log.php' ? 'active' : '' ?>">📜 Activity Log</a>
    <?php endif; ?>
  </nav>
</aside>
