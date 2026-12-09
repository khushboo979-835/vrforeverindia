// Preloader (First visit per session, max 2.2s)
document.addEventListener('DOMContentLoaded', () => {
  const preloader = document.getElementById('preloader');
  if (!preloader) return;
  if (sessionStorage.getItem('vr_preloaded')) {
    preloader.style.display = 'none';
    return;
  }
  const pctEl = document.getElementById('preloaderPct');
  let pct = 0;
  const iv = setInterval(() => {
    pct += 8;
    if (pct >= 100) {
      pct = 100;
      clearInterval(iv);
      if (pctEl) pctEl.textContent = '100%';
      setTimeout(() => {
        preloader.style.transition = 'opacity 0.45s ease, transform 0.45s ease';
        preloader.style.opacity = '0';
        preloader.style.transform = 'translateY(-10px)';
        setTimeout(() => { preloader.style.display = 'none'; }, 450);
        sessionStorage.setItem('vr_preloaded', '1');
      }, 200);
    } else if (pctEl) {
      pctEl.textContent = pct + '%';
    }
  }, 55);
});
