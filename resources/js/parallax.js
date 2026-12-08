// resources/js/parallax.js
(function () {
  'use strict';
  const PARALLAX_SPEED = 0.1; // 10% of screen width per scroll unit

  let ticking = false;

  function update() {
    if (ticking) return;
    ticking = true;
    const scrollX = window.scrollX;
    document.querySelectorAll('.parallax-wrapper').forEach(el => {
      const rect = el.getBoundingClientRect();
      const x = rect.left + rect.width / 2; // center image within wrapper
      el.style.transform = `translate3d(${x * PARALLAX_SPEED}px, 0, 0)`;
    });
    requestAnimationFrame(update);
  }

  update();

  window.addEventListener('scroll', update, { passive: true });

  // Respect reduced motion preference
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('.parallax-wrapper').forEach(el => {
      el.style.transition = 'none';
      el.style.transform = 'none';
    });
  }
})();
