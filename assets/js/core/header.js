// Glass Pill Header, Scroll Progress & Back to Top
document.addEventListener('DOMContentLoaded', () => {
  const header = document.getElementById('siteHeader');
  const progress = document.getElementById('scrollProgress');
  const backToTop = document.getElementById('backToTop');
  const navToggle = document.getElementById('navToggle');
  const navMenu = document.getElementById('navMenu');

  if (navToggle && navMenu) {
    navToggle.addEventListener('click', () => navMenu.classList.toggle('open'));
  }

  window.addEventListener('scroll', () => {
    const sc = window.scrollY;
    if (header) header.classList.toggle('scrolled', sc > 30);
    if (backToTop) backToTop.classList.toggle('show', sc > 400);
    if (progress) {
      const h = document.documentElement.scrollHeight - window.innerHeight;
      progress.style.width = h > 0 ? ((sc / h) * 100) + '%' : '0%';
    }
  });

  if (backToTop) {
    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }
});
