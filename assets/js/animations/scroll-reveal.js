// GSAP ScrollTrigger Reveals & VanillaTilt Init
document.addEventListener('DOMContentLoaded', () => {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  if (typeof VanillaTilt !== 'undefined') {
    VanillaTilt.init(document.querySelectorAll('.prod-card, .bento-tile'), {
      max: 6, speed: 400, glare: true, 'max-glare': 0.12
    });
  }

  if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
    gsap.utils.toArray('.reveal-up').forEach((el) => {
      gsap.from(el, {
        y: 36, opacity: 0, duration: 0.75, ease: 'power3.out',
        scrollTrigger: { trigger: el, start: 'top 86%', once: true }
      });
    });
  }
});
