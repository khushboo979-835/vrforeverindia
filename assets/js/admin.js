// Admin Panel JS: Language Tabs & Table Search
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.lang-tab-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.lang;
      const container = btn.closest('.lang-group') || document;
      container.querySelectorAll('.lang-tab-btn').forEach((b) => b.classList.remove('active'));
      container.querySelectorAll('.lang-pane').forEach((p) => p.classList.remove('active'));
      btn.classList.add('active');
      const pane = container.querySelector(`.lang-pane[data-lang="${target}"]`);
      if (pane) pane.classList.add('active');
    });
  });

  const searchInput = document.getElementById('tableSearch');
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      const q = searchInput.value.toLowerCase();
      document.querySelectorAll('table.data-table tbody tr').forEach((row) => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  }
});
