/**
 * Comic Theme — Scroll Effects
 *
 * Optional, performance-conscious scroll/reveal behavior using a
 * single IntersectionObserver. Content-first: elements remain
 * fully visible/usable if JS is unavailable.
 *
 * Visual-reveal classes are gated by `prefers-reduced-motion` in CSS.
 * Expanded with the tiered reveal system in Phase 09.
 */
const SCROLL_FEATURE = 'comic-theme-scroll-effects';

export function initScrollEffects(doc = document) {
  if (!doc.body || doc.body.dataset[SCROLL_FEATURE] !== undefined) {
    return;
  }
  doc.body.dataset[SCROLL_FEATURE] = 'initialized';

  if (!('IntersectionObserver' in window)) {
    return;
  }

  const targets = doc.querySelectorAll('[data-ct-reveal]');
  if (targets.length === 0) {
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
  );

  targets.forEach((el) => observer.observe(el));
}

export default initScrollEffects;