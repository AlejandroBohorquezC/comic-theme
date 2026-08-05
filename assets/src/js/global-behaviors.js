/**
 * Comic Theme — Global behaviors
 *
 * Small, dependency-free runtime behaviors:
 * - Header search panel toggle (aria-expanded + .is-open).
 * - Dynamic copyright year.
 */
const GLOBAL_FEATURE = 'comic-theme-global-behaviors';

export function initGlobalBehaviors(doc = document) {
  if (!doc.body || doc.body.dataset[GLOBAL_FEATURE] !== undefined) {
    return;
  }
  doc.body.dataset[GLOBAL_FEATURE] = 'initialized';

  // Copyright year.
  doc.querySelectorAll('[data-ct-year]').forEach((el) => {
    el.textContent = String(new Date().getFullYear());
  });

  // Search panel toggle.
  const toggle = doc.querySelector('[data-ct-search-toggle]');
  const panel = doc.querySelector('[data-ct-search-panel]');
  if (toggle && panel) {
    toggle.addEventListener('click', () => {
      const open = panel.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
      const field = panel.querySelector('input[type="search"]');
      if (open && field) {
        field.focus();
      }
    });

    // Close on Escape.
    doc.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && panel.classList.contains('is-open')) {
        panel.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });
  }
}

export default initGlobalBehaviors;