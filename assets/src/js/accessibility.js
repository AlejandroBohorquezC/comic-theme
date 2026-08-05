/**
 * Comic Theme — Accessibility
 *
 * Progressive accessibility enhancements:
 * - Adds skip-link reveal handling if present.
 * - Guards against duplicate initialization.
 * - Removes noise for keyboard/screen-reader interactions.
 *
 * Core a11y (semantics, labels, focus states) is handled in markup/CSS;
 * this module only layers optional runtime behavior.
 */
const ACCESSIBILITY_FEATURE = 'comic-theme-accessibility';

export function initAccessibility(doc = document) {
  if (doc.body && doc.body.dataset[ACCESSIBILITY_FEATURE] !== undefined) {
    return;
  }
  if (doc.body) {
    doc.body.dataset[ACCESSIBILITY_FEATURE] = 'initialized';
  }

  const skipLink = doc.querySelector('.ct-skip-link');
  if (skipLink && skipLink.hash) {
    const target = doc.querySelector(skipLink.hash);
    if (target) {
      skipLink.addEventListener('click', () => {
        target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: false });
      });
    }
  }
}

export default initAccessibility;