/**
 * Comic Theme — Global behaviors
 *
 * Small, dependency-free runtime behaviors:
 * - Dynamic copyright year.
 * - Offcanvas mobile navigation accessibility attributes.
 */
const GLOBAL_FEATURE = 'comic-theme-global-behaviors';

export function initGlobalBehaviors(doc = document) {
  if (!doc.body || doc.body.dataset[GLOBAL_FEATURE] !== undefined) {
    return;
  }
  doc.body.dataset[GLOBAL_FEATURE] = 'initialized';

  // Copyright year.
  doc.body.querySelectorAll('[data-ct-year]').forEach((el) => {
    el.textContent = String(new Date().getFullYear());
  });

  // Offcanvas accessibility attributes.
  const mobileNav = doc.querySelector('#siteMobileNav');
  if (mobileNav) {
    if (!mobileNav.hasAttribute('tabindex')) mobileNav.setAttribute('tabindex', '-1');
    if (!mobileNav.hasAttribute('aria-labelledby')) mobileNav.setAttribute('aria-labelledby', 'siteMobileNavLabel');
  }
}

export default initGlobalBehaviors;